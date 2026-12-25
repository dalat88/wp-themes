<?php
defined('ABSPATH') || exit;

const TLN_MK_SCREENS = array('inplay', 'compare', 'moves', 'extra', 'scorers', 'trends', 'videos');

add_action('init', function () {
    foreach (TLN_MK_SCREENS as $view) {
        add_rewrite_rule('^' . TLN_PATHS[$view] . '/?$', 'index.php?tln_view=' . $view, 'top');
    }
});

function tln_mk_controller(string $view, array $feeds, bool $ready): array
{
    TLN_API::prefetch($feeds);
    return $ready || !is_wp_error(TLN_API::get($feeds[0])) ? array('title' => TLN_SEO_PAGES[$view]['label'], 'desc' => tln_seo_text($view, 'desc'), 'canonical' => tln_url($view)) : array('unavailable' => true);
}

function tln_mk_feeds(): array
{
    return array('odds/' . tln_today('Ymd') . '.json', 'odds/' . tln_today('Ymd', 1) . '.json');
}

function tln_controller_inplay(): array
{
    return tln_mk_controller('inplay', array('odds/live.json', 'odds/' . tln_today('Ymd') . '.json', 'odds/' . tln_today('Ymd', -1) . '.json'), false);
}

function tln_controller_compare(): array
{
    return tln_mk_controller('compare', tln_mk_feeds(), false);
}

function tln_controller_moves(): array
{
    return tln_mk_controller('moves', tln_mk_feeds(), false);
}

function tln_controller_extra(): array
{
    return tln_mk_controller('extra', tln_mk_feeds(), false);
}

function tln_controller_scorers(): array
{
    return tln_mk_controller('scorers', array('leagues.json'), (bool) tln_mk_season());
}

function tln_controller_trends(): array
{
    return tln_mk_controller('trends', array('leagues.json'), (bool) tln_mk_season());
}

function tln_controller_videos(): array
{
    return tln_mk_controller('videos', array('video/playlists.json', 'video/live.json', 'video/news.json'), false);
}

function tln_mk_cells(array $m, string $mk, string $against = 'open'): array
{
    $v = array_values((array) ($m['odds'][$mk] ?? array()));
    $o = array_values((array) ($m[$against][$mk] ?? array()));
    if (count(array_filter($v, 'is_numeric')) < 2) {
        return array();
    }
    if (!TLN_MK_MARKETS[$mk][2]) {
        return array_map(fn ($p, $i) => tln_odd($p, $o[$i] ?? null), $v, array_keys($v));
    }
    $moved = is_numeric($o[0] ?? null) && (float) $o[0] !== (float) $v[0];
    return array(
        tln_odd($v[0], $o[0] ?? null, 'tln-so-line'),
        tln_odd($v[1], $moved ? null : ($o[1] ?? null)),
        tln_odd($v[2], $moved ? null : ($o[2] ?? null)),
    );
}

function tln_mk_margin(array $prices): float
{
    return (array_sum(array_map(fn ($p) => 1 / (float) $p, $prices)) - 1) * 100;
}

function tln_mk_chance(array $m): string
{
    $mw = array_values((array) ($m['odds']['mw'] ?? array()));
    if (count(array_filter($mw, fn ($p) => is_numeric($p) && $p > 1)) !== 3) {
        return '';
    }
    $pct = array_map(fn ($p) => (int) round($p * 100), tln_fair($mw));
    return '<span class="tln-prospect" style="--tln-h:' . $pct[0] . '%;--tln-d:' . $pct[1] . '%" title="Khả năng theo giá 1X2: chủ ' . $pct[0] . '%, hòa ' . $pct[1] . '%, khách ' . $pct[2] . '%">'
        . '<i></i><i></i><i></i><b>' . $pct[0] . '%</b><b>' . $pct[1] . '%</b><b>' . $pct[2] . '%</b></span>';
}

function tln_mk_teams(array $m, int $size = 18): string
{
    $team = fn (array $t) => '<span>' . tln_img('teams', $t['logo'], 'Logo ' . $t['name'], $size) . '<b>' . esc_html($t['name']) . '</b></span>';
    return '<a class="tln-showdown" href="' . esc_url(tln_match_url($m)) . '">' . $team($m['home']) . $team($m['away']) . '</a>';
}

function tln_mk_when(array $m): string
{
    $day = tln_time($m['ts'], 'Ymd') === tln_today('Ymd') ? '' : '<small>' . esc_html(tln_time($m['ts'], 'd/m')) . '</small>';
    return '<time datetime="' . esc_attr(wp_date(DATE_ATOM, $m['ts'])) . '">' . esc_html(tln_time($m['ts'])) . $day . '</time>';
}

function tln_mk_table(array $rows, string $head, callable $row, string $class = '', int $cols = 0): string
{
    $html = '';
    $league = 0;
    foreach ($rows as $m) {
        if ($m['league'] !== $league) {
            $league = $m['league'];
            $html .= '<tr class="tln-rates-league"><th colspan="' . ($cols ?: 20) . '">' . tln_img('leagues', $m['league_rec']['logo'], 'Logo ' . $m['league_rec']['name'], 18) . '<a href="' . esc_url(tln_league_url($m['league_rec'])) . '">' . esc_html($m['league_rec']['name']) . '</a></th></tr>';
        }
        $html .= $row($m);
    }
    return '<div class="tln-rates-wrap"><table class="tln-rates' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($cols ? '<colgroup><col class="tln-rates-c1"><col class="tln-rates-c2"><col span="' . ($cols - 2) . '"></colgroup>' : '')
        . ($head !== '' ? '<thead>' . $head . '</thead>' : '') . '<tbody>' . $html . '</tbody></table></div>';
}

function tln_mk_tds(array $m, string $mk, string $against = 'open'): string
{
    $cells = tln_mk_cells($m, $mk, $against);
    $n = count(TLN_MK_MARKETS[$mk][1]) + (int) TLN_MK_MARKETS[$mk][2];
    if (!$cells) {
        return '<td class="tln-rates-none tln-rates-first" colspan="' . $n . '">—</td>';
    }
    return implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="tln-rates-first"') . '>' . $c . '</td>', $cells, array_keys($cells)));
}

function tln_mk_head(array $lead, array $markets): string
{
    $top = $sub = '';
    foreach ($lead as $label) {
        $top .= '<th rowspan="2">' . esc_html($label) . '</th>';
    }
    foreach ($markets as $mk) {
        [$label, $sides, $line] = TLN_MK_MARKETS[$mk];
        $cols = $line ? array_merge(array('Kèo'), $sides) : $sides;
        $top .= '<th class="tln-rates-first" colspan="' . count($cols) . '">' . esc_html($label) . '</th>';
        foreach ($cols as $i => $c) {
            $sub .= '<th' . ($i ? '' : ' class="tln-rates-first"') . '>' . esc_html($c) . '</th>';
        }
    }
    return '<tr>' . $top . '</tr><tr>' . $sub . '</tr>';
}

function tln_mk_board(string $date, bool $rest, callable $group, string $head = '', ?callable $regroup = null): string
{
    $odds = tln_odds(str_replace('-', '', $date));
    $note = is_wp_error($odds) ? $odds->get_error_message() : ($odds['groups'] ? '' : 'Chưa có tỷ lệ cho ngày này.');
    $open = '<section class="tln-tray tln-panelboard" data-day-card="' . esc_attr($date) . '">';
    if ($note !== '') {
        return $rest ? '' : $open . tln_empty($note) . '</section>';
    }
    $html = '';
    $rows = $more = $leagues = 0;
    foreach ($regroup ? $regroup($odds['groups']) : $odds['groups'] as $g) {
        $first = $rows < TLN_FIRST_ROWS * 2;
        $rows += count($g['matches']);
        if ($first !== $rest) {
            $html .= $group($g);
        } else {
            $more += count($g['matches']);
            $leagues++;
        }
    }
    if ($rest) {
        return $html;
    }
    $url = add_query_arg(array('v' => 'odds', 'd' => $date, 'p' => 'rest'), rest_url('tln/v1/day'));
    return $open . $head . '<div class="tln-panelboard-stack">' . $html
        . ($more ? '<div class="tln-showall"><button type="button" class="tln-showall-button" data-more-btn data-more-url="' . esc_url($url) . '">Xem thêm <b>' . $more . '</b> trận' . ($regroup ? '' : ' · ' . $leagues . ' giải') . '</button></div>' : '')
        . '</div></section>';
}

function tln_mk_inplay_html(int $limit = 0): string
{
    $rows = $limit ? array_slice(tln_mk_inplay(), 0, $limit) : tln_mk_inplay();
    if (!$rows) {
        return '<div class="tln-inplay">' . tln_empty('Lúc này chưa có trận nào đang đá có tỷ lệ.') . '</div>';
    }
    $past = (bool) array_filter($rows, fn ($m) => $m['open']);
    $before = function (array $m) use ($past): string {
        if (!$past) {
            return '';
        }
        $line = fn (string $mk) => is_numeric($m['open'][$mk][0] ?? null) ? (string) (float) $m['open'][$mk][0] : '—';
        return '<td class="tln-rates-first tln-rates-was">' . esc_html($line('ah')) . '</td><td class="tln-rates-was">' . esc_html($line('ou')) . '</td>';
    };
    $row = fn (array $m) => '<tr' . ($m['locked'] ? ' class="tln-so-locked"' : '') . '><td class="tln-rates-min"><b>' . esc_html(tln_status_label($m)) . '</b>' . ($m['locked'] ? '<small>Tạm khóa</small>' : '') . '</td>'
        . '<td class="tln-rates-match">' . tln_mk_teams($m) . '</td><td class="tln-rates-score"><b>' . (int) $m['gh'] . '</b><b>' . (int) $m['ga'] . '</b></td>'
        . tln_mk_tds($m, 'ah', 'prev') . tln_mk_tds($m, 'ou', 'prev') . tln_mk_tds($m, 'mw', 'prev') . $before($m) . '</tr>';
    $head = tln_mk_head(array('Phút', 'Trận đấu', 'Tỷ số'), array('ah', 'ou', 'mw'));
    if ($past) {
        $head = str_replace('</tr><tr>', '<th class="tln-rates-first" colspan="2">Trước trận</th></tr><tr>', $head);
        $head = substr($head, 0, -5) . '<th class="tln-rates-first">Chấp</th><th>T/X</th></tr>';
    }
    return '<div class="tln-inplay">' . tln_mk_table($rows, $head, $row) . '</div>';
}

add_action('rest_api_init', function () {
    register_rest_route('tln/v1', '/inplay', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array('n' => array('type' => 'integer', 'minimum' => 0, 'maximum' => 50, 'default' => 0)),
        'callback' => function (WP_REST_Request $request) {
            $response = rest_ensure_response(array('n' => count(tln_mk_inplay()), 'html' => tln_mk_inplay_html((int) $request['n'])));
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

add_action('rest_api_init', function () {
    register_rest_route('tln/v1', '/prices', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $rows = array();
            foreach (tln_mk_inplay() as $m) {
                $rows[$m['id']] = tln_fx_markets(array('odds' => $m['odds'], 'open' => $m['prev'], 'since' => 'Trước đó'));
            }
            $response = rest_ensure_response((object) $rows);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

function tln_mk_sources(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $mw = array_filter(array_map(fn ($s) => $s['mw'][0] ?? array(), $m['src']));
        foreach ($mw as $book => $p) {
            $out[$book] ??= array('n' => 0, 'margin' => 0.0, 'best' => 0);
            $out[$book]['n']++;
            $out[$book]['margin'] += tln_mk_margin($p);
        }
        if (count($mw) < 2) {
            continue;
        }
        foreach ($mw as $book => $p) {
            $out[$book]['of'] = ($out[$book]['of'] ?? 0) + 3;
            $out[$book]['best'] += count(array_filter(array(0, 1, 2), fn ($i) => (float) $p[$i] === max(array_map(fn ($x) => (float) $x[$i], $mw))));
        }
    }
    $out = tln_source_sort($out);
    return array_map(fn ($s) => array('n' => $s['n'], 'margin' => $s['margin'] / $s['n'], 'best' => $s['best'] * 100 / max(1, $s['of'] ?? 0)), $out);
}

function tln_mk_compare_table(array $m): string
{
    $best = array();
    foreach (array('mw', 'btts') as $mk) {
        foreach ($m['src'] as $s) {
            foreach ($s[$mk][0] ?? array() as $i => $p) {
                $best[$mk][$i] = max($best[$mk][$i] ?? 0, (float) $p);
            }
        }
    }
    $html = '';
    foreach ($m['src'] as $book => $s) {
        $html .= '<tr><th scope="row">' . esc_html((string) $book) . '</th>';
        foreach (array('mw' => 3, 'ou' => 3, 'btts' => 2) as $mk => $n) {
            if (empty($s[$mk])) {
                $html .= '<td class="tln-rates-none tln-rates-first" colspan="' . ($n + 1) . '">—</td>';
                continue;
            }
            [$v, $o] = $s[$mk];
            foreach ($v as $i => $p) {
                $line = $mk === 'ou' && $i === 0;
                $same = $mk !== 'ou' || (string) $v[0] === (string) ($o[0] ?? '');
                $html .= '<td' . ($i ? '' : ' class="tln-rates-first"') . '>' . tln_odd($p, $same && !$line ? ($o[$i] ?? null) : null, $line ? 'tln-so-line' : ((float) $p === ($best[$mk][$i] ?? 0.0) ? 'tln-so-best' : '')) . '</td>';
            }
            $html .= '<td class="tln-rates-margin">' . esc_html(number_format(tln_mk_margin($mk === 'ou' ? array($v[1], $v[2]) : $v), 1, ',', '')) . '%</td>';
        }
        $html .= '</tr>';
    }
    return '<div class="tln-rates-wrap"><table class="tln-rates"><thead><tr><th rowspan="2">Nguồn giá</th><th class="tln-rates-first" colspan="4">1X2</th><th class="tln-rates-first" colspan="4">Tài xỉu</th><th class="tln-rates-first" colspan="3">Hai đội ghi bàn</th></tr>'
        . '<tr><th class="tln-rates-first">1</th><th>X</th><th>2</th><th>Biên</th><th class="tln-rates-first">Kèo</th><th>Tài</th><th>Xỉu</th><th>Biên</th><th class="tln-rates-first">Có</th><th>Không</th><th>Biên</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function tln_mk_compare_card(array $m): string
{
    return '<article class="tln-versusbox"><header class="tln-versusbox-heading">' . tln_mk_when($m) . tln_mk_teams($m, 20) . '<span class="tln-versusbox-contest">' . esc_html($m['league_rec']['short']) . '</span>' . tln_mk_chance($m) . '</header>' . tln_mk_compare_table($m) . '</article>';
}

function tln_mk_moves(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $top = null;
        foreach (array('mw', 'ah', 'ou') as $mk) {
            [$v, $o] = array(array_values((array) $m['odds'][$mk]), array_values((array) $m['open'][$mk]));
            $off = (int) TLN_MK_MARKETS[$mk][2];
            if (count($v) !== 3 || count($o) !== 3 || ($off && (float) $v[0] !== (float) $o[0])) {
                continue;
            }
            foreach (TLN_MK_MARKETS[$mk][1] as $i => $side) {
                [$now, $was] = array($v[$i + $off], $o[$i + $off]);
                $pct = is_numeric($now) && is_numeric($was) && $was > 1 ? ((float) $now / (float) $was - 1) * 100 : 0;
                if ($pct != 0 && ($top === null || abs($pct) > abs($top[5]))) {
                    $top = array($m, $mk, $side, (string) $was, (string) $now, $pct);
                }
            }
        }
        if ($top) {
            $out[] = $top;
        }
    }
    usort($out, fn ($a, $b) => abs($b[5]) <=> abs($a[5]));
    return $out;
}

function tln_mk_line_moves(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        foreach (array('ah', 'ou') as $mk) {
            [$now, $was] = array($m['odds'][$mk][0] ?? null, $m['open'][$mk][0] ?? null);
            if (is_numeric($now) && is_numeric($was) && (float) $now !== (float) $was) {
                $out[] = array($m, $mk, (string) (float) $was, (string) (float) $now);
            }
        }
    }
    usort($out, fn ($a, $b) => abs($b[3] - $b[2]) <=> abs($a[3] - $a[2]));
    return $out;
}

function tln_mk_moves_list(array $moves): string
{
    $html = '';
    foreach ($moves as [$m, $mk, $side, $was, $now, $pct]) {
        $dir = $pct > 0 ? 'up' : 'down';
        $line = TLN_MK_MARKETS[$mk][2] ? ' ' . (float) $m['odds'][$mk][0] : '';
        $html .= '<li><a class="tln-movement" href="' . esc_url(tln_match_url($m)) . '">' . tln_mk_when($m)
            . '<span class="tln-movement-fixture"><b>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</b><small>' . esc_html($m['league_rec']['short'] . ' · ' . TLN_MK_MARKETS[$mk][0] . $line . ' · ' . $side) . '</small></span>'
            . '<span class="tln-movement-quote"><s>' . esc_html($was) . '</s><b class="tln-so-' . $dir . '">' . esc_html($now) . '</b></span>'
            . '<span class="tln-movement-ratio tln-so-' . $dir . '">' . ($pct > 0 ? '▲' : '▼') . ' ' . esc_html(number_format(abs($pct), 1, ',', '')) . '%</span></a></li>';
    }
    return $html === '' ? tln_empty('Chưa có giá nào thay đổi so với lúc mở.') : '<ol class="tln-deltas">' . $html . '</ol>';
}

function tln_mk_extra_tabs(array $rows): string
{
    $groups = array('hiep-1' => array('Hiệp 1', array('h1_ah', 'h1_ou', 'h1_mw')), 'ghi-ban' => array('Hai đội ghi bàn, lẻ chẵn', array('btts', 'oe')));
    $tabs = $panels = '';
    foreach ($groups as $id => [$label, $markets]) {
        $list = array_filter($rows, fn ($m) => array_filter($markets, fn ($mk) => (bool) tln_mk_cells($m, $mk)));
        $on = $tabs === '';
        $tabs .= '<button type="button" role="tab" id="tln-rates-' . $id . '-tab" aria-controls="tln-rates-' . $id . '" aria-selected="' . ($on ? 'true' : 'false') . '"' . ($on ? '' : ' tabindex="-1"') . '>' . esc_html($label) . '</button>';
        $panels .= '<div role="tabpanel" id="tln-rates-' . $id . '" aria-labelledby="tln-rates-' . $id . '-tab"' . ($on ? '' : ' hidden') . '>'
            . ($list ? tln_mk_table($list, tln_mk_head(array('Giờ', 'Trận đấu'), $markets), fn ($m) => '<tr><td class="tln-rates-time">' . tln_mk_when($m) . '</td><td class="tln-rates-match">' . tln_mk_teams($m) . '</td>' . implode('', array_map(fn ($mk) => tln_mk_tds($m, $mk), $markets)) . '</tr>') : tln_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    }
    $scores = array_filter($rows, fn ($m) => !empty($m['odds']['cs']));
    $tabs .= '<button type="button" role="tab" id="tln-rates-ty-so-tab" aria-controls="tln-rates-ty-so" aria-selected="false" tabindex="-1">Tỷ số chính xác</button>';
    $panels .= '<div role="tabpanel" id="tln-rates-ty-so" aria-labelledby="tln-rates-ty-so-tab" hidden>'
        . ($scores ? tln_mk_table($scores, '<tr><th>Giờ</th><th>Trận đấu</th><th class="tln-rates-first" colspan="8">Tám tỷ số có giá thấp nhất</th></tr>', fn ($m) => '<tr><td class="tln-rates-time">' . tln_mk_when($m) . '</td><td class="tln-rates-match">' . tln_mk_teams($m) . '</td>'
            . implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="tln-rates-first"') . '><small>' . esc_html(str_replace(':', '-', (string) $c[0])) . '</small>' . esc_html((string) $c[1]) . '</td>', $m['odds']['cs'], array_keys($m['odds']['cs']))) . '</tr>') : tln_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    return '<section class="tln-tray" data-tabs><div class="tln-tabkit" role="tablist" aria-label="Thị trường">' . $tabs . '</div>' . $panels . '</section>';
}

add_filter('tln_match_sections', function (array $panels, array $d): array {
    $m = $d['match'];
    if (tln_state($m) !== 'ns') {
        return $panels;
    }
    foreach (tln_mk_day(tln_time($m['ts'], 'Ymd')) as $row) {
        if ($row['id'] === $m['id'] && $row['src']) {
            $note = '<p class="tln-rates-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp, ô tô nền là giá cao nhất. Chỉ để tham khảo, 18+.</p>';
            return $panels + array('so-gia' => array('So giá', tln_mk_compare_table($row) . $note));
        }
    }
    return $panels;
}, 5, 2);

add_filter('tln_match_sections', function (array $panels, array $d): array {
    $x = $d['extra'] ?? array();
    $say = array('Home' => 'Chủ', 'Draw' => 'Hòa', 'Away' => 'Khách', 'Yes' => 'Có', 'No' => 'Không', 'Odd' => 'Lẻ', 'Even' => 'Chẵn');
    $name = fn (string $v) => implode(' / ', array_map(fn ($p) => $say[$p] ?? str_replace(':', '-', $p), explode('/', $v)));
    $rows = '';
    foreach (array('h1_ah' => 'Chấp hiệp 1', 'h1_ou' => 'Tài xỉu hiệp 1', 'corner' => 'Tổng phạt góc', 'home' => 'Bàn của ' . $d['match']['home']['name'], 'away' => 'Bàn của ' . $d['match']['away']['name']) as $mk => $label) {
        if (!empty($x[$mk])) {
            [$line, $a, $b, $oa, $ob] = $x[$mk];
            $sides = $mk === 'h1_ah' ? array('Chủ', 'Khách') : array('Trên', 'Dưới');
            $rows .= '<tr><th scope="row">' . esc_html($label) . '</th><td><small>Mức</small>' . tln_odd($line, null, 'tln-so-line') . '</td><td><small>' . $sides[0] . '</small>' . tln_odd($a, $oa) . '</td><td><small>' . $sides[1] . '</small>' . tln_odd($b, $ob) . '</td></tr>';
        }
    }
    $html = $rows === '' ? '' : '<div class="tln-tableau-outer"><table class="tln-huge"><tbody>' . $rows . '</tbody></table></div>';
    foreach (array('h1_mw' => 'Kết quả hiệp 1', 'dc' => 'Cơ hội kép', 'btts' => 'Hai đội ghi bàn', 'oe' => 'Tổng bàn lẻ / chẵn', 'htft' => 'Hiệp 1 / cả trận', 'cs' => 'Tỷ số chính xác') as $mk => $label) {
        if (!empty($x[$mk])) {
            $html .= '<h3 class="tln-changerow-caption">' . esc_html($label) . '</h3><ul class="tln-tipsbox">' . implode('', array_map(fn ($v, $p) => '<li><span>' . esc_html($name((string) $v)) . '</span>' . tln_odd($p[0], $p[1]) . '</li>', array_keys($x[$mk]), $x[$mk])) . '</ul>';
        }
    }
    return $html === '' ? $panels : $panels + array('keo-phu' => array('Kèo phụ', '<div class="tln-changerow">' . $html . '<p class="tln-rates-note">Giá giữa của các nguồn, trước giờ bóng lăn. Chỉ để tham khảo, 18+.</p></div>'));
}, 10, 2);

function tln_mk_scorers_table(array $rows, bool $league = false): string
{
    $html = '';
    foreach (array_values($rows) as $i => $p) {
        $goals = (int) $p['goals'];
        $html .= '<tr><td><span class="tln-placing">' . ($i + 1) . '</span></td><td class="tln-so-team">' . tln_img('players', $p['photo'] ?: $p['id'], (string) $p['name'], 30)
            . '<span><b>' . esc_html((string) $p['name']) . '</b><small>' . tln_img('teams', $p['team_logo'] ?: $p['team_id'], 'Logo ' . $p['team_name'], 14) . esc_html((string) $p['team_name']) . ($league ? ' · ' . esc_html($p['league']['short']) : '') . '</small></span></td>'
            . '<td><b>' . $goals . '</b></td><td>' . (int) $p['assists'] . '</td><td>' . (int) $p['apps'] . '</td><td class="tln-so-wide">' . ($goals ? (int) round((int) $p['mins'] / $goals) . "'" : '–') . '</td></tr>';
    }
    return '<div class="tln-tableau-outer"><table class="tln-tableau"><thead><tr><th>#</th><th class="tln-so-team">Cầu thủ</th><th>Bàn</th><th>KT</th><th>Trận</th><th class="tln-so-wide">Phút/bàn</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function tln_mk_trends_table(int $limit = 0): string
{
    $html = '';
    $rows = array_filter(tln_mk_season(), fn ($s) => $s['sum']['played'] >= 10);
    uasort($rows, fn ($a, $b) => $b['sum']['goals'] / $b['sum']['played'] <=> $a['sum']['goals'] / $a['sum']['played']);
    foreach ($limit ? array_slice($rows, 0, $limit) : $rows as $s) {
        $n = $s['sum']['played'];
        $pct = fn (string $k) => (int) round($s['sum'][$k] * 100 / $n);
        $bar = fn (int $v) => '<td class="tln-rates-bar" style="--tln-v:' . $v . '%">' . $v . '%</td>';
        $html .= '<tr><td class="tln-so-team">' . tln_img('leagues', $s['league']['logo'], 'Logo ' . $s['league']['name'], 22) . '<span><a href="' . esc_url(tln_league_url($s['league'])) . '"><b>' . esc_html($s['league']['short']) . '</b></a><small>' . esc_html($s['season'] . ' · ' . $n . '/' . $s['sum']['total'] . ' trận') . '</small></span></td>'
            . '<td><b>' . esc_html(number_format($s['sum']['goals'] / $n, 2, ',', '')) . '</b></td>' . $bar($pct('over')) . $bar($pct('btts')) . $bar($pct('home')) . $bar($pct('draw')) . $bar($pct('away')) . '</tr>';
    }
    return $html === '' ? tln_empty('Chưa đủ trận đã đá để thống kê.')
        : '<div class="tln-tableau-outer"><table class="tln-tableau tln-so-trends"><thead><tr><th class="tln-so-team">Giải</th><th>Bàn/trận</th><th>Trên 2,5</th><th>Hai đội ghi</th><th>Chủ thắng</th><th>Hòa</th><th>Khách thắng</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function tln_mk_duration(string $iso): string
{
    if (!preg_match('~^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$~', $iso, $t)) {
        return '';
    }
    [$h, $m, $s] = array((int) ($t[1] ?? 0), (int) ($t[2] ?? 0), (int) ($t[3] ?? 0));
    return $h ? sprintf('%d:%02d:%02d', $h, $m, $s) : sprintf('%d:%02d', $m, $s);
}

function tln_mk_video_grid(array $items): string
{
    $html = '';
    foreach ($items as $v) {
        $id = rawurlencode((string) ($v['id'] ?? $v['video_id']));
        $at = strtotime((string) $v['published_at']);
        $html .= '<li><a class="tln-footage" href="https://www.youtube.com/watch?v=' . $id . '" data-video="' . $id . '" rel="noopener" target="_blank">'
            . '<span class="tln-footage-image"><img src="https://i.ytimg.com/vi/' . $id . '/mqdefault.jpg" alt="' . esc_attr((string) $v['title']) . '" width="320" height="180" loading="lazy" decoding="async"><em>' . esc_html(tln_mk_duration((string) $v['duration'])) . '</em></span>'
            . '<b>' . esc_html((string) $v['title']) . '</b><small>' . esc_html($at ? tln_time($at, 'd/m/Y') : '') . '</small></a></li>';
    }
    return '<ul class="tln-movies">' . $html . '</ul>';
}

function tln_mk_followed(array $rows): array
{
    $main = array_filter($rows, fn ($m) => tln_mk_rank($m) < 99);
    return count($main) < 20 ? $rows : $main;
}

function tln_mk_posts(string $title, int $limit = 6): string
{
    $news = new WP_Query(array('posts_per_page' => $limit, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
    update_post_thumbnail_cache($news);
    ob_start();
    while ($news->have_posts()) {
        $news->the_post();
        get_template_part('parts/post-card');
    }
    wp_reset_postdata();
    $html = (string) ob_get_clean();
    return $html === '' ? '' : tln_card($title, '<div class="tln-newsitems">' . $html . '</div>', tln_url('news'));
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('tln-market', tln_asset_url('css/market.css'), array('tln-app'), null);
    wp_enqueue_script('tln-market', tln_asset_url('js/market.js'), array('tln-app'), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 20);
