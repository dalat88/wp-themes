<?php
defined('ABSPATH') || exit;

const KBH_MK_SCREENS = array('inplay', 'compare', 'moves', 'extra', 'scorers', 'trends', 'videos');

add_action('init', function () {
    foreach (KBH_MK_SCREENS as $view) {
        add_rewrite_rule('^' . KBH_PATHS[$view] . '/?$', 'index.php?kbh_view=' . $view, 'top');
    }
});

function kbh_mk_controller(string $view, array $feeds, bool $ready): array
{
    KBH_API::prefetch($feeds);
    return $ready || !is_wp_error(KBH_API::get($feeds[0])) ? array('title' => KBH_SEO_PAGES[$view]['label'], 'desc' => kbh_seo_text($view, 'desc'), 'canonical' => kbh_url($view)) : array('unavailable' => true);
}

function kbh_mk_feeds(): array
{
    return array('odds/' . kbh_today('Ymd') . '.json', 'odds/' . kbh_today('Ymd', 1) . '.json');
}

function kbh_controller_inplay(): array
{
    return kbh_mk_controller('inplay', array('odds/live.json', 'odds/' . kbh_today('Ymd') . '.json', 'odds/' . kbh_today('Ymd', -1) . '.json'), false);
}

function kbh_controller_compare(): array
{
    return kbh_mk_controller('compare', kbh_mk_feeds(), false);
}

function kbh_controller_moves(): array
{
    return kbh_mk_controller('moves', kbh_mk_feeds(), false);
}

function kbh_controller_extra(): array
{
    return kbh_mk_controller('extra', kbh_mk_feeds(), false);
}

function kbh_controller_scorers(): array
{
    return kbh_mk_controller('scorers', array('leagues.json'), (bool) kbh_mk_season());
}

function kbh_controller_trends(): array
{
    return kbh_mk_controller('trends', array('leagues.json'), (bool) kbh_mk_season());
}

function kbh_controller_videos(): array
{
    return kbh_mk_controller('videos', array('video/playlists.json', 'video/live.json', 'video/news.json'), false);
}

function kbh_mk_cells(array $m, string $mk, string $against = 'open'): array
{
    $v = array_values((array) ($m['odds'][$mk] ?? array()));
    $o = array_values((array) ($m[$against][$mk] ?? array()));
    if (count(array_filter($v, 'is_numeric')) < 2) {
        return array();
    }
    if (!KBH_MK_MARKETS[$mk][2]) {
        return array_map(fn ($p, $i) => kbh_odd($p, $o[$i] ?? null), $v, array_keys($v));
    }
    $moved = is_numeric($o[0] ?? null) && (float) $o[0] !== (float) $v[0];
    return array(
        kbh_odd($v[0], $o[0] ?? null, 'kbh-by-line'),
        kbh_odd($v[1], $moved ? null : ($o[1] ?? null)),
        kbh_odd($v[2], $moved ? null : ($o[2] ?? null)),
    );
}

function kbh_mk_margin(array $prices): float
{
    return (array_sum(array_map(fn ($p) => 1 / (float) $p, $prices)) - 1) * 100;
}

function kbh_mk_chance(array $m): string
{
    $mw = array_values((array) ($m['odds']['mw'] ?? array()));
    if (count(array_filter($mw, fn ($p) => is_numeric($p) && $p > 1)) !== 3) {
        return '';
    }
    $pct = array_map(fn ($p) => (int) round($p * 100), kbh_fair($mw));
    return '<span class="kbh-prospect" style="--kbh-h:' . $pct[0] . '%;--kbh-d:' . $pct[1] . '%" title="Khả năng theo giá 1X2: chủ ' . $pct[0] . '%, hòa ' . $pct[1] . '%, khách ' . $pct[2] . '%">'
        . '<i></i><i></i><i></i><b>' . $pct[0] . '%</b><b>' . $pct[1] . '%</b><b>' . $pct[2] . '%</b></span>';
}

function kbh_mk_teams(array $m, int $size = 18): string
{
    $team = fn (array $t) => '<span>' . kbh_img('teams', $t['logo'], 'Logo ' . $t['name'], $size) . '<b>' . esc_html($t['name']) . '</b></span>';
    return '<a class="kbh-headtohead" href="' . esc_url(kbh_match_url($m)) . '">' . $team($m['home']) . $team($m['away']) . '</a>';
}

function kbh_mk_when(array $m): string
{
    $day = kbh_time($m['ts'], 'Ymd') === kbh_today('Ymd') ? '' : '<small>' . esc_html(kbh_time($m['ts'], 'd/m')) . '</small>';
    return '<time datetime="' . esc_attr(wp_date(DATE_ATOM, $m['ts'])) . '">' . esc_html(kbh_time($m['ts'])) . $day . '</time>';
}

function kbh_mk_table(array $rows, string $head, callable $row, string $class = '', int $cols = 0): string
{
    $html = '';
    $league = 0;
    foreach ($rows as $m) {
        if ($m['league'] !== $league) {
            $league = $m['league'];
            $html .= '<tr class="kbh-valuations-league"><th colspan="' . ($cols ?: 20) . '">' . kbh_img('leagues', $m['league_rec']['logo'], 'Logo ' . $m['league_rec']['name'], 18) . '<a href="' . esc_url(kbh_league_url($m['league_rec'])) . '">' . esc_html($m['league_rec']['name']) . '</a></th></tr>';
        }
        $html .= $row($m);
    }
    return '<div class="kbh-valuations-wrap"><table class="kbh-valuations' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($cols ? '<colgroup><col class="kbh-valuations-c1"><col class="kbh-valuations-c2"><col span="' . ($cols - 2) . '"></colgroup>' : '')
        . ($head !== '' ? '<thead>' . $head . '</thead>' : '') . '<tbody>' . $html . '</tbody></table></div>';
}

function kbh_mk_tds(array $m, string $mk, string $against = 'open'): string
{
    $cells = kbh_mk_cells($m, $mk, $against);
    $n = count(KBH_MK_MARKETS[$mk][1]) + (int) KBH_MK_MARKETS[$mk][2];
    if (!$cells) {
        return '<td class="kbh-valuations-none kbh-valuations-first" colspan="' . $n . '">—</td>';
    }
    return implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="kbh-valuations-first"') . '>' . $c . '</td>', $cells, array_keys($cells)));
}

function kbh_mk_head(array $lead, array $markets): string
{
    $top = $sub = '';
    foreach ($lead as $label) {
        $top .= '<th rowspan="2">' . esc_html($label) . '</th>';
    }
    foreach ($markets as $mk) {
        [$label, $sides, $line] = KBH_MK_MARKETS[$mk];
        $cols = $line ? array_merge(array('Kèo'), $sides) : $sides;
        $top .= '<th class="kbh-valuations-first" colspan="' . count($cols) . '">' . esc_html($label) . '</th>';
        foreach ($cols as $i => $c) {
            $sub .= '<th' . ($i ? '' : ' class="kbh-valuations-first"') . '>' . esc_html($c) . '</th>';
        }
    }
    return '<tr>' . $top . '</tr><tr>' . $sub . '</tr>';
}

function kbh_mk_board(string $date, bool $rest, callable $group, string $head = '', ?callable $regroup = null): string
{
    $odds = kbh_odds(str_replace('-', '', $date));
    $note = is_wp_error($odds) ? $odds->get_error_message() : ($odds['groups'] ? '' : 'Chưa có tỷ lệ cho ngày này.');
    $open = '<section class="kbh-module kbh-scoreboard" data-day-card="' . esc_attr($date) . '">';
    if ($note !== '') {
        return $rest ? '' : $open . kbh_empty($note) . '</section>';
    }
    $html = '';
    $rows = $more = $leagues = 0;
    foreach ($regroup ? $regroup($odds['groups']) : $odds['groups'] as $g) {
        $first = $rows < KBH_FIRST_ROWS * 2;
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
    $url = add_query_arg(array('v' => 'odds', 'd' => $date, 'p' => 'rest'), rest_url('kbh/v1/day'));
    return $open . $head . '<div class="kbh-scoreboard-roster">' . $html
        . ($more ? '<div class="kbh-rest"><button type="button" class="kbh-rest-action" data-more-btn data-more-url="' . esc_url($url) . '">Xem thêm <b>' . $more . '</b> trận' . ($regroup ? '' : ' · ' . $leagues . ' giải') . '</button></div>' : '')
        . '</div></section>';
}

function kbh_mk_inplay_html(int $limit = 0): string
{
    $rows = $limit ? array_slice(kbh_mk_inplay(), 0, $limit) : kbh_mk_inplay();
    if (!$rows) {
        return '<div class="kbh-inplay">' . kbh_empty('Lúc này chưa có trận nào đang đá có tỷ lệ.') . '</div>';
    }
    $past = (bool) array_filter($rows, fn ($m) => $m['open']);
    $before = function (array $m) use ($past): string {
        if (!$past) {
            return '';
        }
        $line = fn (string $mk) => is_numeric($m['open'][$mk][0] ?? null) ? (string) (float) $m['open'][$mk][0] : '—';
        return '<td class="kbh-valuations-first kbh-valuations-was">' . esc_html($line('ah')) . '</td><td class="kbh-valuations-was">' . esc_html($line('ou')) . '</td>';
    };
    $row = fn (array $m) => '<tr' . ($m['locked'] ? ' class="kbh-by-locked"' : '') . '><td class="kbh-valuations-min"><b>' . esc_html(kbh_status_label($m)) . '</b>' . ($m['locked'] ? '<small>Tạm khóa</small>' : '') . '</td>'
        . '<td class="kbh-valuations-match">' . kbh_mk_teams($m) . '</td><td class="kbh-valuations-score"><b>' . (int) $m['gh'] . '</b><b>' . (int) $m['ga'] . '</b></td>'
        . kbh_mk_tds($m, 'ah', 'prev') . kbh_mk_tds($m, 'ou', 'prev') . kbh_mk_tds($m, 'mw', 'prev') . $before($m) . '</tr>';
    $head = kbh_mk_head(array('Phút', 'Trận đấu', 'Tỷ số'), array('ah', 'ou', 'mw'));
    if ($past) {
        $head = str_replace('</tr><tr>', '<th class="kbh-valuations-first" colspan="2">Trước trận</th></tr><tr>', $head);
        $head = substr($head, 0, -5) . '<th class="kbh-valuations-first">Chấp</th><th>T/X</th></tr>';
    }
    return '<div class="kbh-inplay">' . kbh_mk_table($rows, $head, $row) . '</div>';
}

add_action('rest_api_init', function () {
    register_rest_route('kbh/v1', '/inplay', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array('n' => array('type' => 'integer', 'minimum' => 0, 'maximum' => 50, 'default' => 0)),
        'callback' => function (WP_REST_Request $request) {
            $response = rest_ensure_response(array('n' => count(kbh_mk_inplay()), 'html' => kbh_mk_inplay_html((int) $request['n'])));
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

add_action('rest_api_init', function () {
    register_rest_route('kbh/v1', '/prices', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $rows = array();
            foreach (kbh_mk_inplay() as $m) {
                $rows[$m['id']] = kbh_fx_markets(array('odds' => $m['odds'], 'open' => $m['prev'], 'since' => 'Trước đó'));
            }
            $response = rest_ensure_response((object) $rows);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

function kbh_mk_sources(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $mw = array_filter(array_map(fn ($s) => $s['mw'][0] ?? array(), $m['src']));
        foreach ($mw as $book => $p) {
            $out[$book] ??= array('n' => 0, 'margin' => 0.0, 'best' => 0);
            $out[$book]['n']++;
            $out[$book]['margin'] += kbh_mk_margin($p);
        }
        if (count($mw) < 2) {
            continue;
        }
        foreach ($mw as $book => $p) {
            $out[$book]['of'] = ($out[$book]['of'] ?? 0) + 3;
            $out[$book]['best'] += count(array_filter(array(0, 1, 2), fn ($i) => (float) $p[$i] === max(array_map(fn ($x) => (float) $x[$i], $mw))));
        }
    }
    $out = kbh_source_sort($out);
    return array_map(fn ($s) => array('n' => $s['n'], 'margin' => $s['margin'] / $s['n'], 'best' => $s['best'] * 100 / max(1, $s['of'] ?? 0)), $out);
}

function kbh_mk_compare_table(array $m): string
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
                $html .= '<td class="kbh-valuations-none kbh-valuations-first" colspan="' . ($n + 1) . '">—</td>';
                continue;
            }
            [$v, $o] = $s[$mk];
            foreach ($v as $i => $p) {
                $line = $mk === 'ou' && $i === 0;
                $same = $mk !== 'ou' || (string) $v[0] === (string) ($o[0] ?? '');
                $html .= '<td' . ($i ? '' : ' class="kbh-valuations-first"') . '>' . kbh_odd($p, $same && !$line ? ($o[$i] ?? null) : null, $line ? 'kbh-by-line' : ((float) $p === ($best[$mk][$i] ?? 0.0) ? 'kbh-by-best' : '')) . '</td>';
            }
            $html .= '<td class="kbh-valuations-margin">' . esc_html(number_format(kbh_mk_margin($mk === 'ou' ? array($v[1], $v[2]) : $v), 1, ',', '')) . '%</td>';
        }
        $html .= '</tr>';
    }
    return '<div class="kbh-valuations-wrap"><table class="kbh-valuations"><thead><tr><th rowspan="2">Nguồn giá</th><th class="kbh-valuations-first" colspan="4">1X2</th><th class="kbh-valuations-first" colspan="4">Tài xỉu</th><th class="kbh-valuations-first" colspan="3">Hai đội ghi bàn</th></tr>'
        . '<tr><th class="kbh-valuations-first">1</th><th>X</th><th>2</th><th>Biên</th><th class="kbh-valuations-first">Kèo</th><th>Tài</th><th>Xỉu</th><th>Biên</th><th class="kbh-valuations-first">Có</th><th>Không</th><th>Biên</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function kbh_mk_compare_card(array $m): string
{
    return '<article class="kbh-versus"><header class="kbh-versus-caption">' . kbh_mk_when($m) . kbh_mk_teams($m, 20) . '<span class="kbh-versus-contest">' . esc_html($m['league_rec']['short']) . '</span>' . kbh_mk_chance($m) . '</header>' . kbh_mk_compare_table($m) . '</article>';
}

function kbh_mk_moves(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $top = null;
        foreach (array('mw', 'ah', 'ou') as $mk) {
            [$v, $o] = array(array_values((array) $m['odds'][$mk]), array_values((array) $m['open'][$mk]));
            $off = (int) KBH_MK_MARKETS[$mk][2];
            if (count($v) !== 3 || count($o) !== 3 || ($off && (float) $v[0] !== (float) $o[0])) {
                continue;
            }
            foreach (KBH_MK_MARKETS[$mk][1] as $i => $side) {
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

function kbh_mk_line_moves(array $rows): array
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

function kbh_mk_moves_list(array $moves): string
{
    $html = '';
    foreach ($moves as [$m, $mk, $side, $was, $now, $pct]) {
        $dir = $pct > 0 ? 'up' : 'down';
        $line = KBH_MK_MARKETS[$mk][2] ? ' ' . (float) $m['odds'][$mk][0] : '';
        $html .= '<li><a class="kbh-movement" href="' . esc_url(kbh_match_url($m)) . '">' . kbh_mk_when($m)
            . '<span class="kbh-movement-meeting"><b>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</b><small>' . esc_html($m['league_rec']['short'] . ' · ' . KBH_MK_MARKETS[$mk][0] . $line . ' · ' . $side) . '</small></span>'
            . '<span class="kbh-movement-fee"><s>' . esc_html($was) . '</s><b class="kbh-by-' . $dir . '">' . esc_html($now) . '</b></span>'
            . '<span class="kbh-movement-proportion kbh-by-' . $dir . '">' . ($pct > 0 ? '▲' : '▼') . ' ' . esc_html(number_format(abs($pct), 1, ',', '')) . '%</span></a></li>';
    }
    return $html === '' ? kbh_empty('Chưa có giá nào thay đổi so với lúc mở.') : '<ol class="kbh-movements">' . $html . '</ol>';
}

function kbh_mk_extra_tabs(array $rows): string
{
    $groups = array('hiep-1' => array('Hiệp 1', array('h1_ah', 'h1_ou', 'h1_mw')), 'ghi-ban' => array('Hai đội ghi bàn, lẻ chẵn', array('btts', 'oe')));
    $tabs = $panels = '';
    foreach ($groups as $id => [$label, $markets]) {
        $list = array_filter($rows, fn ($m) => array_filter($markets, fn ($mk) => (bool) kbh_mk_cells($m, $mk)));
        $on = $tabs === '';
        $tabs .= '<button type="button" role="tab" id="kbh-valuations-' . $id . '-tab" aria-controls="kbh-valuations-' . $id . '" aria-selected="' . ($on ? 'true' : 'false') . '"' . ($on ? '' : ' tabindex="-1"') . '>' . esc_html($label) . '</button>';
        $panels .= '<div role="tabpanel" id="kbh-valuations-' . $id . '" aria-labelledby="kbh-valuations-' . $id . '-tab"' . ($on ? '' : ' hidden') . '>'
            . ($list ? kbh_mk_table($list, kbh_mk_head(array('Giờ', 'Trận đấu'), $markets), fn ($m) => '<tr><td class="kbh-valuations-time">' . kbh_mk_when($m) . '</td><td class="kbh-valuations-match">' . kbh_mk_teams($m) . '</td>' . implode('', array_map(fn ($mk) => kbh_mk_tds($m, $mk), $markets)) . '</tr>') : kbh_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    }
    $scores = array_filter($rows, fn ($m) => !empty($m['odds']['cs']));
    $tabs .= '<button type="button" role="tab" id="kbh-valuations-ty-so-tab" aria-controls="kbh-valuations-ty-so" aria-selected="false" tabindex="-1">Tỷ số chính xác</button>';
    $panels .= '<div role="tabpanel" id="kbh-valuations-ty-so" aria-labelledby="kbh-valuations-ty-so-tab" hidden>'
        . ($scores ? kbh_mk_table($scores, '<tr><th>Giờ</th><th>Trận đấu</th><th class="kbh-valuations-first" colspan="8">Tám tỷ số có giá thấp nhất</th></tr>', fn ($m) => '<tr><td class="kbh-valuations-time">' . kbh_mk_when($m) . '</td><td class="kbh-valuations-match">' . kbh_mk_teams($m) . '</td>'
            . implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="kbh-valuations-first"') . '><small>' . esc_html(str_replace(':', '-', (string) $c[0])) . '</small>' . esc_html((string) $c[1]) . '</td>', $m['odds']['cs'], array_keys($m['odds']['cs']))) . '</tr>') : kbh_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    return '<section class="kbh-module" data-tabs><div class="kbh-tablist" role="tablist" aria-label="Thị trường">' . $tabs . '</div>' . $panels . '</section>';
}

add_filter('kbh_match_sections', function (array $panels, array $d): array {
    $m = $d['match'];
    if (kbh_state($m) !== 'ns') {
        return $panels;
    }
    foreach (kbh_mk_day(kbh_time($m['ts'], 'Ymd')) as $row) {
        if ($row['id'] === $m['id'] && $row['src']) {
            $note = '<p class="kbh-valuations-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp, ô tô nền là giá cao nhất. Chỉ để tham khảo, 18+.</p>';
            return $panels + array('so-gia' => array('So giá', kbh_mk_compare_table($row) . $note));
        }
    }
    return $panels;
}, 5, 2);

add_filter('kbh_match_sections', function (array $panels, array $d): array {
    $x = $d['extra'] ?? array();
    $say = array('Home' => 'Chủ', 'Draw' => 'Hòa', 'Away' => 'Khách', 'Yes' => 'Có', 'No' => 'Không', 'Odd' => 'Lẻ', 'Even' => 'Chẵn');
    $name = fn (string $v) => implode(' / ', array_map(fn ($p) => $say[$p] ?? str_replace(':', '-', $p), explode('/', $v)));
    $rows = '';
    foreach (array('h1_ah' => 'Chấp hiệp 1', 'h1_ou' => 'Tài xỉu hiệp 1', 'corner' => 'Tổng phạt góc', 'home' => 'Bàn của ' . $d['match']['home']['name'], 'away' => 'Bàn của ' . $d['match']['away']['name']) as $mk => $label) {
        if (!empty($x[$mk])) {
            [$line, $a, $b, $oa, $ob] = $x[$mk];
            $sides = $mk === 'h1_ah' ? array('Chủ', 'Khách') : array('Trên', 'Dưới');
            $rows .= '<tr><th scope="row">' . esc_html($label) . '</th><td><small>Mức</small>' . kbh_odd($line, null, 'kbh-by-line') . '</td><td><small>' . $sides[0] . '</small>' . kbh_odd($a, $oa) . '</td><td><small>' . $sides[1] . '</small>' . kbh_odd($b, $ob) . '</td></tr>';
        }
    }
    $html = $rows === '' ? '' : '<div class="kbh-chart-envelope"><table class="kbh-oversize"><tbody>' . $rows . '</tbody></table></div>';
    foreach (array('h1_mw' => 'Kết quả hiệp 1', 'dc' => 'Cơ hội kép', 'btts' => 'Hai đội ghi bàn', 'oe' => 'Tổng bàn lẻ / chẵn', 'htft' => 'Hiệp 1 / cả trận', 'cs' => 'Tỷ số chính xác') as $mk => $label) {
        if (!empty($x[$mk])) {
            $html .= '<h3 class="kbh-mover-headtext">' . esc_html($label) . '</h3><ul class="kbh-selections">' . implode('', array_map(fn ($v, $p) => '<li><span>' . esc_html($name((string) $v)) . '</span>' . kbh_odd($p[0], $p[1]) . '</li>', array_keys($x[$mk]), $x[$mk])) . '</ul>';
        }
    }
    return $html === '' ? $panels : $panels + array('keo-phu' => array('Kèo phụ', '<div class="kbh-mover">' . $html . '<p class="kbh-valuations-note">Giá giữa của các nguồn, trước giờ bóng lăn. Chỉ để tham khảo, 18+.</p></div>'));
}, 10, 2);

function kbh_mk_scorers_table(array $rows, bool $league = false): string
{
    $html = '';
    foreach (array_values($rows) as $i => $p) {
        $goals = (int) $p['goals'];
        $html .= '<tr><td><span class="kbh-order">' . ($i + 1) . '</span></td><td class="kbh-by-team">' . kbh_img('players', $p['photo'] ?: $p['id'], (string) $p['name'], 30)
            . '<span><b>' . esc_html((string) $p['name']) . '</b><small>' . kbh_img('teams', $p['team_logo'] ?: $p['team_id'], 'Logo ' . $p['team_name'], 14) . esc_html((string) $p['team_name']) . ($league ? ' · ' . esc_html($p['league']['short']) : '') . '</small></span></td>'
            . '<td><b>' . $goals . '</b></td><td>' . (int) $p['assists'] . '</td><td>' . (int) $p['apps'] . '</td><td class="kbh-by-wide">' . ($goals ? (int) round((int) $p['mins'] / $goals) . "'" : '–') . '</td></tr>';
    }
    return '<div class="kbh-chart-envelope"><table class="kbh-chart"><thead><tr><th>#</th><th class="kbh-by-team">Cầu thủ</th><th>Bàn</th><th>KT</th><th>Trận</th><th class="kbh-by-wide">Phút/bàn</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function kbh_mk_trends_table(int $limit = 0): string
{
    $html = '';
    $rows = array_filter(kbh_mk_season(), fn ($s) => $s['sum']['played'] >= 10);
    uasort($rows, fn ($a, $b) => $b['sum']['goals'] / $b['sum']['played'] <=> $a['sum']['goals'] / $a['sum']['played']);
    foreach ($limit ? array_slice($rows, 0, $limit) : $rows as $s) {
        $n = $s['sum']['played'];
        $pct = fn (string $k) => (int) round($s['sum'][$k] * 100 / $n);
        $bar = fn (int $v) => '<td class="kbh-valuations-bar" style="--kbh-v:' . $v . '%">' . $v . '%</td>';
        $html .= '<tr><td class="kbh-by-team">' . kbh_img('leagues', $s['league']['logo'], 'Logo ' . $s['league']['name'], 22) . '<span><a href="' . esc_url(kbh_league_url($s['league'])) . '"><b>' . esc_html($s['league']['short']) . '</b></a><small>' . esc_html($s['season'] . ' · ' . $n . '/' . $s['sum']['total'] . ' trận') . '</small></span></td>'
            . '<td><b>' . esc_html(number_format($s['sum']['goals'] / $n, 2, ',', '')) . '</b></td>' . $bar($pct('over')) . $bar($pct('btts')) . $bar($pct('home')) . $bar($pct('draw')) . $bar($pct('away')) . '</tr>';
    }
    return $html === '' ? kbh_empty('Chưa đủ trận đã đá để thống kê.')
        : '<div class="kbh-chart-envelope"><table class="kbh-chart kbh-by-trends"><thead><tr><th class="kbh-by-team">Giải</th><th>Bàn/trận</th><th>Trên 2,5</th><th>Hai đội ghi</th><th>Chủ thắng</th><th>Hòa</th><th>Khách thắng</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function kbh_mk_duration(string $iso): string
{
    if (!preg_match('~^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$~', $iso, $t)) {
        return '';
    }
    [$h, $m, $s] = array((int) ($t[1] ?? 0), (int) ($t[2] ?? 0), (int) ($t[3] ?? 0));
    return $h ? sprintf('%d:%02d:%02d', $h, $m, $s) : sprintf('%d:%02d', $m, $s);
}

function kbh_mk_video_grid(array $items): string
{
    $html = '';
    foreach ($items as $v) {
        $id = rawurlencode((string) ($v['id'] ?? $v['video_id']));
        $at = strtotime((string) $v['published_at']);
        $html .= '<li><a class="kbh-video" href="https://www.youtube.com/watch?v=' . $id . '" data-video="' . $id . '" rel="noopener" target="_blank">'
            . '<span class="kbh-video-visual"><img src="https://i.ytimg.com/vi/' . $id . '/mqdefault.jpg" alt="' . esc_attr((string) $v['title']) . '" width="320" height="180" loading="lazy" decoding="async"><em>' . esc_html(kbh_mk_duration((string) $v['duration'])) . '</em></span>'
            . '<b>' . esc_html((string) $v['title']) . '</b><small>' . esc_html($at ? kbh_time($at, 'd/m/Y') : '') . '</small></a></li>';
    }
    return '<ul class="kbh-films">' . $html . '</ul>';
}

function kbh_mk_followed(array $rows): array
{
    $main = array_filter($rows, fn ($m) => kbh_mk_rank($m) < 99);
    return count($main) < 20 ? $rows : $main;
}

function kbh_mk_posts(string $title, int $limit = 6): string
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
    return $html === '' ? '' : kbh_card($title, '<div class="kbh-writeups">' . $html . '</div>', kbh_url('news'));
}

function kbh_mk_on_air(int $limit = 6): string
{
    $live = kbh_streams_live();
    $next = kbh_streams_schedule();
    $live = is_wp_error($live) ? array() : $live;
    $html = '';
    foreach (array_slice(array_merge($live, is_wp_error($next) ? array() : $next), 0, $limit) as $i => $e) {
        $html .= '<li><a href="' . esc_url(kbh_stream_url($e)) . '"><time>' . ($i < count($live) ? '<i class="kbh-spot"></i>' : esc_html(kbh_time($e['ts']))) . '</time><span>' . esc_html($e['home']['name'] . ' – ' . $e['away']['name']) . '<small>' . esc_html($e['sport_label'] . ' · ' . $e['league']['name']) . '</small></span></a></li>';
    }
    return $html === '' ? '' : kbh_card(KBH_SEO_PAGES['stream']['label'], '<ol class="kbh-airs">' . $html . '</ol>', kbh_url('stream'));
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('kbh-market', kbh_asset_url('css/market.css'), array('kbh-app'), null);
    wp_enqueue_script('kbh-market', kbh_asset_url('js/market.js'), array('kbh-app'), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 20);
