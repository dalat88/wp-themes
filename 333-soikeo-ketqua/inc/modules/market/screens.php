<?php
defined('ABSPATH') || exit;

const SKKQ_MK_SCREENS = array('inplay', 'compare', 'moves', 'extra', 'scorers', 'trends', 'videos');

add_action('init', function () {
    foreach (SKKQ_MK_SCREENS as $view) {
        add_rewrite_rule('^' . SKKQ_PATHS[$view] . '/?$', 'index.php?skkq_view=' . $view, 'top');
    }
});

function skkq_mk_controller(string $view, array $feeds, bool $ready): array
{
    SKKQ_API::prefetch($feeds);
    return $ready || !is_wp_error(SKKQ_API::get($feeds[0])) ? array('title' => SKKQ_SEO_PAGES[$view]['label'], 'desc' => skkq_seo_text($view, 'desc'), 'canonical' => skkq_url($view)) : array('unavailable' => true);
}

function skkq_mk_feeds(): array
{
    return array('odds/' . skkq_today('Ymd') . '.json', 'odds/' . skkq_today('Ymd', 1) . '.json');
}

function skkq_controller_inplay(): array
{
    return skkq_mk_controller('inplay', array('odds/live.json', 'odds/' . skkq_today('Ymd') . '.json', 'odds/' . skkq_today('Ymd', -1) . '.json'), false);
}

function skkq_controller_compare(): array
{
    return skkq_mk_controller('compare', skkq_mk_feeds(), false);
}

function skkq_controller_moves(): array
{
    return skkq_mk_controller('moves', skkq_mk_feeds(), false);
}

function skkq_controller_extra(): array
{
    return skkq_mk_controller('extra', skkq_mk_feeds(), false);
}

function skkq_controller_scorers(): array
{
    return skkq_mk_controller('scorers', array('leagues.json'), (bool) skkq_mk_season());
}

function skkq_controller_trends(): array
{
    return skkq_mk_controller('trends', array('leagues.json'), (bool) skkq_mk_season());
}

function skkq_controller_videos(): array
{
    return skkq_mk_controller('videos', array('video/playlists.json', 'video/live.json', 'video/news.json'), false);
}

function skkq_mk_cells(array $m, string $mk, string $against = 'open'): array
{
    $v = array_values((array) ($m['odds'][$mk] ?? array()));
    $o = array_values((array) ($m[$against][$mk] ?? array()));
    if (count(array_filter($v, 'is_numeric')) < 2) {
        return array();
    }
    if (!SKKQ_MK_MARKETS[$mk][2]) {
        return array_map(fn ($p, $i) => skkq_odd($p, $o[$i] ?? null), $v, array_keys($v));
    }
    $moved = is_numeric($o[0] ?? null) && (float) $o[0] !== (float) $v[0];
    return array(
        skkq_odd($v[0], $o[0] ?? null, 'skkq-so-line'),
        skkq_odd($v[1], $moved ? null : ($o[1] ?? null)),
        skkq_odd($v[2], $moved ? null : ($o[2] ?? null)),
    );
}

function skkq_mk_margin(array $prices): float
{
    return (array_sum(array_map(fn ($p) => 1 / (float) $p, $prices)) - 1) * 100;
}

function skkq_mk_chance(array $m): string
{
    $mw = array_values((array) ($m['odds']['mw'] ?? array()));
    if (count(array_filter($mw, fn ($p) => is_numeric($p) && $p > 1)) !== 3) {
        return '';
    }
    $pct = array_map(fn ($p) => (int) round($p * 100), skkq_fair($mw));
    return '<span class="skkq-probable" style="--skkq-h:' . $pct[0] . '%;--skkq-d:' . $pct[1] . '%" title="Khả năng theo giá 1X2: chủ ' . $pct[0] . '%, hòa ' . $pct[1] . '%, khách ' . $pct[2] . '%">'
        . '<i></i><i></i><i></i><b>' . $pct[0] . '%</b><b>' . $pct[1] . '%</b><b>' . $pct[2] . '%</b></span>';
}

function skkq_mk_teams(array $m, int $size = 18): string
{
    $team = fn (array $t) => '<span>' . skkq_img('teams', $t['logo'], 'Logo ' . $t['name'], $size) . '<b>' . esc_html($t['name']) . '</b></span>';
    return '<a class="skkq-matchup" href="' . esc_url(skkq_match_url($m)) . '">' . $team($m['home']) . $team($m['away']) . '</a>';
}

function skkq_mk_when(array $m): string
{
    $day = skkq_time($m['ts'], 'Ymd') === skkq_today('Ymd') ? '' : '<small>' . esc_html(skkq_time($m['ts'], 'd/m')) . '</small>';
    return '<time datetime="' . esc_attr(wp_date(DATE_ATOM, $m['ts'])) . '">' . esc_html(skkq_time($m['ts'])) . $day . '</time>';
}

function skkq_mk_table(array $rows, string $head, callable $row, string $class = '', int $cols = 0): string
{
    $html = '';
    $league = 0;
    foreach ($rows as $m) {
        if ($m['league'] !== $league) {
            $league = $m['league'];
            $html .= '<tr class="skkq-figures-league"><th colspan="' . ($cols ?: 20) . '">' . skkq_img('leagues', $m['league_rec']['logo'], 'Logo ' . $m['league_rec']['name'], 18) . '<a href="' . esc_url(skkq_league_url($m['league_rec'])) . '">' . esc_html($m['league_rec']['name']) . '</a></th></tr>';
        }
        $html .= $row($m);
    }
    return '<div class="skkq-figures-wrap"><table class="skkq-figures' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($cols ? '<colgroup><col class="skkq-figures-c1"><col class="skkq-figures-c2"><col span="' . ($cols - 2) . '"></colgroup>' : '')
        . ($head !== '' ? '<thead>' . $head . '</thead>' : '') . '<tbody>' . $html . '</tbody></table></div>';
}

function skkq_mk_tds(array $m, string $mk, string $against = 'open'): string
{
    $cells = skkq_mk_cells($m, $mk, $against);
    $n = count(SKKQ_MK_MARKETS[$mk][1]) + (int) SKKQ_MK_MARKETS[$mk][2];
    if (!$cells) {
        return '<td class="skkq-figures-none skkq-figures-first" colspan="' . $n . '">—</td>';
    }
    return implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="skkq-figures-first"') . '>' . $c . '</td>', $cells, array_keys($cells)));
}

function skkq_mk_head(array $lead, array $markets): string
{
    $top = $sub = '';
    foreach ($lead as $label) {
        $top .= '<th rowspan="2">' . esc_html($label) . '</th>';
    }
    foreach ($markets as $mk) {
        [$label, $sides, $line] = SKKQ_MK_MARKETS[$mk];
        $cols = $line ? array_merge(array('Kèo'), $sides) : $sides;
        $top .= '<th class="skkq-figures-first" colspan="' . count($cols) . '">' . esc_html($label) . '</th>';
        foreach ($cols as $i => $c) {
            $sub .= '<th' . ($i ? '' : ' class="skkq-figures-first"') . '>' . esc_html($c) . '</th>';
        }
    }
    return '<tr>' . $top . '</tr><tr>' . $sub . '</tr>';
}

function skkq_mk_board(string $date, bool $rest, callable $group, string $head = '', ?callable $regroup = null): string
{
    $odds = skkq_odds(str_replace('-', '', $date));
    $note = is_wp_error($odds) ? $odds->get_error_message() : ($odds['groups'] ? '' : 'Chưa có tỷ lệ cho ngày này.');
    $open = '<section class="skkq-slab skkq-matchboard" data-day-card="' . esc_attr($date) . '">';
    if ($note !== '') {
        return $rest ? '' : $open . skkq_empty($note) . '</section>';
    }
    $html = '';
    $rows = $more = $leagues = 0;
    foreach ($regroup ? $regroup($odds['groups']) : $odds['groups'] as $g) {
        $first = $rows < SKKQ_FIRST_ROWS * 2;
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
    $url = add_query_arg(array('v' => 'odds', 'd' => $date, 'p' => 'rest'), rest_url('skkq/v1/day'));
    return $open . $head . '<div class="skkq-matchboard-series">' . $html
        . ($more ? '<div class="skkq-rest"><button type="button" class="skkq-rest-control" data-more-btn data-more-url="' . esc_url($url) . '">Xem thêm <b>' . $more . '</b> trận' . ($regroup ? '' : ' · ' . $leagues . ' giải') . '</button></div>' : '')
        . '</div></section>';
}

function skkq_mk_inplay_html(int $limit = 0): string
{
    $rows = $limit ? array_slice(skkq_mk_inplay(), 0, $limit) : skkq_mk_inplay();
    if (!$rows) {
        return '<div class="skkq-inplay">' . skkq_empty('Lúc này chưa có trận nào đang đá có tỷ lệ.') . '</div>';
    }
    $past = (bool) array_filter($rows, fn ($m) => $m['open']);
    $before = function (array $m) use ($past): string {
        if (!$past) {
            return '';
        }
        $line = fn (string $mk) => is_numeric($m['open'][$mk][0] ?? null) ? (string) (float) $m['open'][$mk][0] : '—';
        return '<td class="skkq-figures-first skkq-figures-was">' . esc_html($line('ah')) . '</td><td class="skkq-figures-was">' . esc_html($line('ou')) . '</td>';
    };
    $row = fn (array $m) => '<tr' . ($m['locked'] ? ' class="skkq-so-locked"' : '') . '><td class="skkq-figures-min"><b>' . esc_html(skkq_status_label($m)) . '</b>' . ($m['locked'] ? '<small>Tạm khóa</small>' : '') . '</td>'
        . '<td class="skkq-figures-match">' . skkq_mk_teams($m) . '</td><td class="skkq-figures-score"><b>' . (int) $m['gh'] . '</b><b>' . (int) $m['ga'] . '</b></td>'
        . skkq_mk_tds($m, 'ah', 'prev') . skkq_mk_tds($m, 'ou', 'prev') . skkq_mk_tds($m, 'mw', 'prev') . $before($m) . '</tr>';
    $head = skkq_mk_head(array('Phút', 'Trận đấu', 'Tỷ số'), array('ah', 'ou', 'mw'));
    if ($past) {
        $head = str_replace('</tr><tr>', '<th class="skkq-figures-first" colspan="2">Trước trận</th></tr><tr>', $head);
        $head = substr($head, 0, -5) . '<th class="skkq-figures-first">Chấp</th><th>T/X</th></tr>';
    }
    return '<div class="skkq-inplay">' . skkq_mk_table($rows, $head, $row) . '</div>';
}

add_action('rest_api_init', function () {
    register_rest_route('skkq/v1', '/inplay', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array('n' => array('type' => 'integer', 'minimum' => 0, 'maximum' => 50, 'default' => 0)),
        'callback' => function (WP_REST_Request $request) {
            $response = rest_ensure_response(array('n' => count(skkq_mk_inplay()), 'html' => skkq_mk_inplay_html((int) $request['n'])));
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

add_action('rest_api_init', function () {
    register_rest_route('skkq/v1', '/prices', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $rows = array();
            foreach (skkq_mk_inplay() as $m) {
                $rows[$m['id']] = skkq_fx_markets(array('odds' => $m['odds'], 'open' => $m['prev'], 'since' => 'Trước đó'));
            }
            $response = rest_ensure_response((object) $rows);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

function skkq_mk_sources(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $mw = array_filter(array_map(fn ($s) => $s['mw'][0] ?? array(), $m['src']));
        foreach ($mw as $book => $p) {
            $out[$book] ??= array('n' => 0, 'margin' => 0.0, 'best' => 0);
            $out[$book]['n']++;
            $out[$book]['margin'] += skkq_mk_margin($p);
        }
        if (count($mw) < 2) {
            continue;
        }
        foreach ($mw as $book => $p) {
            $out[$book]['of'] = ($out[$book]['of'] ?? 0) + 3;
            $out[$book]['best'] += count(array_filter(array(0, 1, 2), fn ($i) => (float) $p[$i] === max(array_map(fn ($x) => (float) $x[$i], $mw))));
        }
    }
    $out = skkq_source_sort($out);
    return array_map(fn ($s) => array('n' => $s['n'], 'margin' => $s['margin'] / $s['n'], 'best' => $s['best'] * 100 / max(1, $s['of'] ?? 0)), $out);
}

function skkq_mk_compare_table(array $m): string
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
                $html .= '<td class="skkq-figures-none skkq-figures-first" colspan="' . ($n + 1) . '">—</td>';
                continue;
            }
            [$v, $o] = $s[$mk];
            foreach ($v as $i => $p) {
                $line = $mk === 'ou' && $i === 0;
                $same = $mk !== 'ou' || (string) $v[0] === (string) ($o[0] ?? '');
                $html .= '<td' . ($i ? '' : ' class="skkq-figures-first"') . '>' . skkq_odd($p, $same && !$line ? ($o[$i] ?? null) : null, $line ? 'skkq-so-line' : ((float) $p === ($best[$mk][$i] ?? 0.0) ? 'skkq-so-best' : '')) . '</td>';
            }
            $html .= '<td class="skkq-figures-margin">' . esc_html(number_format(skkq_mk_margin($mk === 'ou' ? array($v[1], $v[2]) : $v), 1, ',', '')) . '%</td>';
        }
        $html .= '</tr>';
    }
    return '<div class="skkq-figures-wrap"><table class="skkq-figures"><thead><tr><th rowspan="2">Nguồn giá</th><th class="skkq-figures-first" colspan="4">1X2</th><th class="skkq-figures-first" colspan="4">Tài xỉu</th><th class="skkq-figures-first" colspan="3">Hai đội ghi bàn</th></tr>'
        . '<tr><th class="skkq-figures-first">1</th><th>X</th><th>2</th><th>Biên</th><th class="skkq-figures-first">Kèo</th><th>Tài</th><th>Xỉu</th><th>Biên</th><th class="skkq-figures-first">Có</th><th>Không</th><th>Biên</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function skkq_mk_compare_card(array $m): string
{
    return '<article class="skkq-versus"><header class="skkq-versus-masthead">' . skkq_mk_when($m) . skkq_mk_teams($m, 20) . '<span class="skkq-versus-division">' . esc_html($m['league_rec']['short']) . '</span>' . skkq_mk_chance($m) . '</header>' . skkq_mk_compare_table($m) . '</article>';
}

function skkq_mk_moves(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $top = null;
        foreach (array('mw', 'ah', 'ou') as $mk) {
            [$v, $o] = array(array_values((array) $m['odds'][$mk]), array_values((array) $m['open'][$mk]));
            $off = (int) SKKQ_MK_MARKETS[$mk][2];
            if (count($v) !== 3 || count($o) !== 3 || ($off && (float) $v[0] !== (float) $o[0])) {
                continue;
            }
            foreach (SKKQ_MK_MARKETS[$mk][1] as $i => $side) {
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

function skkq_mk_line_moves(array $rows): array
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

function skkq_mk_moves_list(array $moves): string
{
    $html = '';
    foreach ($moves as [$m, $mk, $side, $was, $now, $pct]) {
        $dir = $pct > 0 ? 'up' : 'down';
        $line = SKKQ_MK_MARKETS[$mk][2] ? ' ' . (float) $m['odds'][$mk][0] : '';
        $html .= '<li><a class="skkq-movement" href="' . esc_url(skkq_match_url($m)) . '">' . skkq_mk_when($m)
            . '<span class="skkq-movement-fixture"><b>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</b><small>' . esc_html($m['league_rec']['short'] . ' · ' . SKKQ_MK_MARKETS[$mk][0] . $line . ' · ' . $side) . '</small></span>'
            . '<span class="skkq-movement-worth"><s>' . esc_html($was) . '</s><b class="skkq-so-' . $dir . '">' . esc_html($now) . '</b></span>'
            . '<span class="skkq-movement-percent skkq-so-' . $dir . '">' . ($pct > 0 ? '▲' : '▼') . ' ' . esc_html(number_format(abs($pct), 1, ',', '')) . '%</span></a></li>';
    }
    return $html === '' ? skkq_empty('Chưa có giá nào thay đổi so với lúc mở.') : '<ol class="skkq-drifts">' . $html . '</ol>';
}

function skkq_mk_extra_tabs(array $rows): string
{
    $groups = array('hiep-1' => array('Hiệp 1', array('h1_ah', 'h1_ou', 'h1_mw')), 'ghi-ban' => array('Hai đội ghi bàn, lẻ chẵn', array('btts', 'oe')));
    $tabs = $panels = '';
    foreach ($groups as $id => [$label, $markets]) {
        $list = array_filter($rows, fn ($m) => array_filter($markets, fn ($mk) => (bool) skkq_mk_cells($m, $mk)));
        $on = $tabs === '';
        $tabs .= '<button type="button" role="tab" id="skkq-figures-' . $id . '-tab" aria-controls="skkq-figures-' . $id . '" aria-selected="' . ($on ? 'true' : 'false') . '"' . ($on ? '' : ' tabindex="-1"') . '>' . esc_html($label) . '</button>';
        $panels .= '<div role="tabpanel" id="skkq-figures-' . $id . '" aria-labelledby="skkq-figures-' . $id . '-tab"' . ($on ? '' : ' hidden') . '>'
            . ($list ? skkq_mk_table($list, skkq_mk_head(array('Giờ', 'Trận đấu'), $markets), fn ($m) => '<tr><td class="skkq-figures-time">' . skkq_mk_when($m) . '</td><td class="skkq-figures-match">' . skkq_mk_teams($m) . '</td>' . implode('', array_map(fn ($mk) => skkq_mk_tds($m, $mk), $markets)) . '</tr>') : skkq_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    }
    $scores = array_filter($rows, fn ($m) => !empty($m['odds']['cs']));
    $tabs .= '<button type="button" role="tab" id="skkq-figures-ty-so-tab" aria-controls="skkq-figures-ty-so" aria-selected="false" tabindex="-1">Tỷ số chính xác</button>';
    $panels .= '<div role="tabpanel" id="skkq-figures-ty-so" aria-labelledby="skkq-figures-ty-so-tab" hidden>'
        . ($scores ? skkq_mk_table($scores, '<tr><th>Giờ</th><th>Trận đấu</th><th class="skkq-figures-first" colspan="8">Tám tỷ số có giá thấp nhất</th></tr>', fn ($m) => '<tr><td class="skkq-figures-time">' . skkq_mk_when($m) . '</td><td class="skkq-figures-match">' . skkq_mk_teams($m) . '</td>'
            . implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="skkq-figures-first"') . '><small>' . esc_html(str_replace(':', '-', (string) $c[0])) . '</small>' . esc_html((string) $c[1]) . '</td>', $m['odds']['cs'], array_keys($m['odds']['cs']))) . '</tr>') : skkq_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    return '<section class="skkq-slab" data-tabs><div class="skkq-tabbox" role="tablist" aria-label="Thị trường">' . $tabs . '</div>' . $panels . '</section>';
}

add_filter('skkq_match_sections', function (array $panels, array $d): array {
    $m = $d['match'];
    if (skkq_state($m) !== 'ns') {
        return $panels;
    }
    foreach (skkq_mk_day(skkq_time($m['ts'], 'Ymd')) as $row) {
        if ($row['id'] === $m['id'] && $row['src']) {
            $note = '<p class="skkq-figures-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp, ô tô nền là giá cao nhất. Chỉ để tham khảo, 18+.</p>';
            return $panels + array('so-gia' => array('So giá', skkq_mk_compare_table($row) . $note));
        }
    }
    return $panels;
}, 5, 2);

add_filter('skkq_match_sections', function (array $panels, array $d): array {
    $x = $d['extra'] ?? array();
    $say = array('Home' => 'Chủ', 'Draw' => 'Hòa', 'Away' => 'Khách', 'Yes' => 'Có', 'No' => 'Không', 'Odd' => 'Lẻ', 'Even' => 'Chẵn');
    $name = fn (string $v) => implode(' / ', array_map(fn ($p) => $say[$p] ?? str_replace(':', '-', $p), explode('/', $v)));
    $rows = '';
    foreach (array('h1_ah' => 'Chấp hiệp 1', 'h1_ou' => 'Tài xỉu hiệp 1', 'corner' => 'Tổng phạt góc', 'home' => 'Bàn của ' . $d['match']['home']['name'], 'away' => 'Bàn của ' . $d['match']['away']['name']) as $mk => $label) {
        if (!empty($x[$mk])) {
            [$line, $a, $b, $oa, $ob] = $x[$mk];
            $sides = $mk === 'h1_ah' ? array('Chủ', 'Khách') : array('Trên', 'Dưới');
            $rows .= '<tr><th scope="row">' . esc_html($label) . '</th><td><small>Mức</small>' . skkq_odd($line, null, 'skkq-so-line') . '</td><td><small>' . $sides[0] . '</small>' . skkq_odd($a, $oa) . '</td><td><small>' . $sides[1] . '</small>' . skkq_odd($b, $ob) . '</td></tr>';
        }
    }
    $html = $rows === '' ? '' : '<div class="skkq-datagrid-envelope"><table class="skkq-giant"><tbody>' . $rows . '</tbody></table></div>';
    foreach (array('h1_mw' => 'Kết quả hiệp 1', 'dc' => 'Cơ hội kép', 'btts' => 'Hai đội ghi bàn', 'oe' => 'Tổng bàn lẻ / chẵn', 'htft' => 'Hiệp 1 / cả trận', 'cs' => 'Tỷ số chính xác') as $mk => $label) {
        if (!empty($x[$mk])) {
            $html .= '<h3 class="skkq-mover-headtext">' . esc_html($label) . '</h3><ul class="skkq-tipsbox">' . implode('', array_map(fn ($v, $p) => '<li><span>' . esc_html($name((string) $v)) . '</span>' . skkq_odd($p[0], $p[1]) . '</li>', array_keys($x[$mk]), $x[$mk])) . '</ul>';
        }
    }
    return $html === '' ? $panels : $panels + array('keo-phu' => array('Kèo phụ', '<div class="skkq-mover">' . $html . '<p class="skkq-figures-note">Giá giữa của các nguồn, trước giờ bóng lăn. Chỉ để tham khảo, 18+.</p></div>'));
}, 10, 2);

function skkq_mk_scorers_table(array $rows, bool $league = false): string
{
    $html = '';
    foreach (array_values($rows) as $i => $p) {
        $goals = (int) $p['goals'];
        $html .= '<tr><td><span class="skkq-rank">' . ($i + 1) . '</span></td><td class="skkq-so-team">' . skkq_img('players', $p['photo'] ?: $p['id'], (string) $p['name'], 30)
            . '<span><b>' . esc_html((string) $p['name']) . '</b><small>' . skkq_img('teams', $p['team_logo'] ?: $p['team_id'], 'Logo ' . $p['team_name'], 14) . esc_html((string) $p['team_name']) . ($league ? ' · ' . esc_html($p['league']['short']) : '') . '</small></span></td>'
            . '<td><b>' . $goals . '</b></td><td>' . (int) $p['assists'] . '</td><td>' . (int) $p['apps'] . '</td><td class="skkq-so-wide">' . ($goals ? (int) round((int) $p['mins'] / $goals) . "'" : '–') . '</td></tr>';
    }
    return '<div class="skkq-datagrid-envelope"><table class="skkq-datagrid"><thead><tr><th>#</th><th class="skkq-so-team">Cầu thủ</th><th>Bàn</th><th>KT</th><th>Trận</th><th class="skkq-so-wide">Phút/bàn</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function skkq_mk_trends_table(int $limit = 0): string
{
    $html = '';
    $rows = array_filter(skkq_mk_season(), fn ($s) => $s['sum']['played'] >= 10);
    uasort($rows, fn ($a, $b) => $b['sum']['goals'] / $b['sum']['played'] <=> $a['sum']['goals'] / $a['sum']['played']);
    foreach ($limit ? array_slice($rows, 0, $limit) : $rows as $s) {
        $n = $s['sum']['played'];
        $pct = fn (string $k) => (int) round($s['sum'][$k] * 100 / $n);
        $bar = fn (int $v) => '<td class="skkq-figures-bar" style="--skkq-v:' . $v . '%">' . $v . '%</td>';
        $html .= '<tr><td class="skkq-so-team">' . skkq_img('leagues', $s['league']['logo'], 'Logo ' . $s['league']['name'], 22) . '<span><a href="' . esc_url(skkq_league_url($s['league'])) . '"><b>' . esc_html($s['league']['short']) . '</b></a><small>' . esc_html($s['season'] . ' · ' . $n . '/' . $s['sum']['total'] . ' trận') . '</small></span></td>'
            . '<td><b>' . esc_html(number_format($s['sum']['goals'] / $n, 2, ',', '')) . '</b></td>' . $bar($pct('over')) . $bar($pct('btts')) . $bar($pct('home')) . $bar($pct('draw')) . $bar($pct('away')) . '</tr>';
    }
    return $html === '' ? skkq_empty('Chưa đủ trận đã đá để thống kê.')
        : '<div class="skkq-datagrid-envelope"><table class="skkq-datagrid skkq-so-trends"><thead><tr><th class="skkq-so-team">Giải</th><th>Bàn/trận</th><th>Trên 2,5</th><th>Hai đội ghi</th><th>Chủ thắng</th><th>Hòa</th><th>Khách thắng</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function skkq_mk_duration(string $iso): string
{
    if (!preg_match('~^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$~', $iso, $t)) {
        return '';
    }
    [$h, $m, $s] = array((int) ($t[1] ?? 0), (int) ($t[2] ?? 0), (int) ($t[3] ?? 0));
    return $h ? sprintf('%d:%02d:%02d', $h, $m, $s) : sprintf('%d:%02d', $m, $s);
}

function skkq_mk_video_grid(array $items): string
{
    $html = '';
    foreach ($items as $v) {
        $id = rawurlencode((string) ($v['id'] ?? $v['video_id']));
        $at = strtotime((string) $v['published_at']);
        $html .= '<li><a class="skkq-footage" href="https://www.youtube.com/watch?v=' . $id . '" data-video="' . $id . '" rel="noopener" target="_blank">'
            . '<span class="skkq-footage-image"><img src="https://i.ytimg.com/vi/' . $id . '/mqdefault.jpg" alt="' . esc_attr((string) $v['title']) . '" width="320" height="180" loading="lazy" decoding="async"><em>' . esc_html(skkq_mk_duration((string) $v['duration'])) . '</em></span>'
            . '<b>' . esc_html((string) $v['title']) . '</b><small>' . esc_html($at ? skkq_time($at, 'd/m/Y') : '') . '</small></a></li>';
    }
    return '<ul class="skkq-films">' . $html . '</ul>';
}

function skkq_mk_followed(array $rows): array
{
    $main = array_filter($rows, fn ($m) => skkq_mk_rank($m) < 99);
    return count($main) < 20 ? $rows : $main;
}

function skkq_mk_posts(string $title, int $limit = 6): string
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
    return $html === '' ? '' : skkq_card($title, '<div class="skkq-pieces">' . $html . '</div>', skkq_url('news'));
}

function skkq_mk_scorers_list(int $limit = 8): string
{
    $html = '';
    foreach (skkq_mk_top_scorers($limit) as $p) {
        $html .= '<li>' . skkq_img('players', $p['photo'] ?: $p['id'], (string) $p['name'], 28) . '<span>' . esc_html((string) $p['name']) . '<small>' . esc_html($p['team_name'] . ' · ' . $p['league']['short']) . '</small></span><b>' . (int) $p['goals'] . '</b></li>';
    }
    return $html === '' ? '' : skkq_card(SKKQ_SEO_PAGES['scorers']['label'], '<ol class="skkq-bests">' . $html . '</ol>', skkq_url('scorers'));
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('skkq-market', skkq_asset_url('css/market.css'), array('skkq-app'), null);
    wp_enqueue_script('skkq-market', skkq_asset_url('js/market.js'), array('skkq-app'), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 20);
