<?php
defined('ABSPATH') || exit;

const KNM_MK_SCREENS = array('inplay', 'compare', 'moves', 'extra', 'scorers', 'trends', 'videos');

add_action('init', function () {
    foreach (KNM_MK_SCREENS as $view) {
        add_rewrite_rule('^' . KNM_PATHS[$view] . '/?$', 'index.php?knm_view=' . $view, 'top');
    }
});

function knm_mk_controller(string $view, array $feeds, bool $ready): array
{
    KNM_API::prefetch($feeds);
    return $ready || !is_wp_error(KNM_API::get($feeds[0])) ? array('title' => KNM_SEO_PAGES[$view]['label'], 'desc' => knm_seo_text($view, 'desc'), 'canonical' => knm_url($view)) : array('unavailable' => true);
}

function knm_mk_feeds(): array
{
    return array('odds/' . knm_today('Ymd') . '.json', 'odds/' . knm_today('Ymd', 1) . '.json');
}

function knm_controller_inplay(): array
{
    return knm_mk_controller('inplay', array('odds/live.json', 'odds/' . knm_today('Ymd') . '.json', 'odds/' . knm_today('Ymd', -1) . '.json'), false);
}

function knm_controller_compare(): array
{
    return knm_mk_controller('compare', knm_mk_feeds(), false);
}

function knm_controller_moves(): array
{
    return knm_mk_controller('moves', knm_mk_feeds(), false);
}

function knm_controller_extra(): array
{
    return knm_mk_controller('extra', knm_mk_feeds(), false);
}

function knm_controller_scorers(): array
{
    return knm_mk_controller('scorers', array('leagues.json'), (bool) knm_mk_season());
}

function knm_controller_trends(): array
{
    return knm_mk_controller('trends', array('leagues.json'), (bool) knm_mk_season());
}

function knm_controller_videos(): array
{
    return knm_mk_controller('videos', array('video/playlists.json', 'video/live.json', 'video/news.json'), false);
}

function knm_mk_cells(array $m, string $mk, string $against = 'open'): array
{
    $v = array_values((array) ($m['odds'][$mk] ?? array()));
    $o = array_values((array) ($m[$against][$mk] ?? array()));
    if (count(array_filter($v, 'is_numeric')) < 2) {
        return array();
    }
    if (!KNM_MK_MARKETS[$mk][2]) {
        return array_map(fn ($p, $i) => knm_odd($p, $o[$i] ?? null), $v, array_keys($v));
    }
    $moved = is_numeric($o[0] ?? null) && (float) $o[0] !== (float) $v[0];
    return array(
        knm_odd($v[0], $o[0] ?? null, 'knm-by-line'),
        knm_odd($v[1], $moved ? null : ($o[1] ?? null)),
        knm_odd($v[2], $moved ? null : ($o[2] ?? null)),
    );
}

function knm_mk_margin(array $prices): float
{
    return (array_sum(array_map(fn ($p) => 1 / (float) $p, $prices)) - 1) * 100;
}

function knm_mk_chance(array $m): string
{
    $mw = array_values((array) ($m['odds']['mw'] ?? array()));
    if (count(array_filter($mw, fn ($p) => is_numeric($p) && $p > 1)) !== 3) {
        return '';
    }
    $pct = array_map(fn ($p) => (int) round($p * 100), knm_fair($mw));
    return '<span class="knm-probable" style="--knm-h:' . $pct[0] . '%;--knm-d:' . $pct[1] . '%" title="Khả năng theo giá 1X2: chủ ' . $pct[0] . '%, hòa ' . $pct[1] . '%, khách ' . $pct[2] . '%">'
        . '<i></i><i></i><i></i><b>' . $pct[0] . '%</b><b>' . $pct[1] . '%</b><b>' . $pct[2] . '%</b></span>';
}

function knm_mk_teams(array $m, int $size = 18): string
{
    $team = fn (array $t) => '<span>' . knm_img('teams', $t['logo'], 'Logo ' . $t['name'], $size) . '<b>' . esc_html($t['name']) . '</b></span>';
    return '<a class="knm-headtohead" href="' . esc_url(knm_match_url($m)) . '">' . $team($m['home']) . $team($m['away']) . '</a>';
}

function knm_mk_when(array $m): string
{
    $day = knm_time($m['ts'], 'Ymd') === knm_today('Ymd') ? '' : '<small>' . esc_html(knm_time($m['ts'], 'd/m')) . '</small>';
    return '<time datetime="' . esc_attr(wp_date(DATE_ATOM, $m['ts'])) . '">' . esc_html(knm_time($m['ts'])) . $day . '</time>';
}

function knm_mk_table(array $rows, string $head, callable $row, string $class = '', int $cols = 0): string
{
    $html = '';
    $league = 0;
    foreach ($rows as $m) {
        if ($m['league'] !== $league) {
            $league = $m['league'];
            $html .= '<tr class="knm-figures-league"><th colspan="' . ($cols ?: 20) . '">' . knm_img('leagues', $m['league_rec']['logo'], 'Logo ' . $m['league_rec']['name'], 18) . '<a href="' . esc_url(knm_league_url($m['league_rec'])) . '">' . esc_html($m['league_rec']['name']) . '</a></th></tr>';
        }
        $html .= $row($m);
    }
    return '<div class="knm-figures-wrap"><table class="knm-figures' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($cols ? '<colgroup><col class="knm-figures-c1"><col class="knm-figures-c2"><col span="' . ($cols - 2) . '"></colgroup>' : '')
        . ($head !== '' ? '<thead>' . $head . '</thead>' : '') . '<tbody>' . $html . '</tbody></table></div>';
}

function knm_mk_tds(array $m, string $mk, string $against = 'open'): string
{
    $cells = knm_mk_cells($m, $mk, $against);
    $n = count(KNM_MK_MARKETS[$mk][1]) + (int) KNM_MK_MARKETS[$mk][2];
    if (!$cells) {
        return '<td class="knm-figures-none knm-figures-first" colspan="' . $n . '">—</td>';
    }
    return implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="knm-figures-first"') . '>' . $c . '</td>', $cells, array_keys($cells)));
}

function knm_mk_head(array $lead, array $markets): string
{
    $top = $sub = '';
    foreach ($lead as $label) {
        $top .= '<th rowspan="2">' . esc_html($label) . '</th>';
    }
    foreach ($markets as $mk) {
        [$label, $sides, $line] = KNM_MK_MARKETS[$mk];
        $cols = $line ? array_merge(array('Kèo'), $sides) : $sides;
        $top .= '<th class="knm-figures-first" colspan="' . count($cols) . '">' . esc_html($label) . '</th>';
        foreach ($cols as $i => $c) {
            $sub .= '<th' . ($i ? '' : ' class="knm-figures-first"') . '>' . esc_html($c) . '</th>';
        }
    }
    return '<tr>' . $top . '</tr><tr>' . $sub . '</tr>';
}

function knm_mk_board(string $date, bool $rest, callable $group, string $head = '', ?callable $regroup = null): string
{
    $odds = knm_odds(str_replace('-', '', $date));
    $note = is_wp_error($odds) ? $odds->get_error_message() : ($odds['groups'] ? '' : 'Chưa có tỷ lệ cho ngày này.');
    $open = '<section class="knm-section knm-scoreboard" data-day-card="' . esc_attr($date) . '">';
    if ($note !== '') {
        return $rest ? '' : $open . knm_empty($note) . '</section>';
    }
    $html = '';
    $rows = $more = $leagues = 0;
    foreach ($regroup ? $regroup($odds['groups']) : $odds['groups'] as $g) {
        $first = $rows < KNM_FIRST_ROWS * 2;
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
    $url = add_query_arg(array('v' => 'odds', 'd' => $date, 'p' => 'rest'), rest_url('knm/v1/day'));
    return $open . $head . '<div class="knm-scoreboard-roster">' . $html
        . ($more ? '<div class="knm-showall"><button type="button" class="knm-showall-action" data-more-btn data-more-url="' . esc_url($url) . '">Xem thêm <b>' . $more . '</b> trận' . ($regroup ? '' : ' · ' . $leagues . ' giải') . '</button></div>' : '')
        . '</div></section>';
}

function knm_mk_inplay_html(int $limit = 0): string
{
    $rows = $limit ? array_slice(knm_mk_inplay(), 0, $limit) : knm_mk_inplay();
    if (!$rows) {
        return '<div class="knm-inplay">' . knm_empty('Lúc này chưa có trận nào đang đá có tỷ lệ.') . '</div>';
    }
    $past = (bool) array_filter($rows, fn ($m) => $m['open']);
    $before = function (array $m) use ($past): string {
        if (!$past) {
            return '';
        }
        $line = fn (string $mk) => is_numeric($m['open'][$mk][0] ?? null) ? (string) (float) $m['open'][$mk][0] : '—';
        return '<td class="knm-figures-first knm-figures-was">' . esc_html($line('ah')) . '</td><td class="knm-figures-was">' . esc_html($line('ou')) . '</td>';
    };
    $row = fn (array $m) => '<tr' . ($m['locked'] ? ' class="knm-by-locked"' : '') . '><td class="knm-figures-min"><b>' . esc_html(knm_status_label($m)) . '</b>' . ($m['locked'] ? '<small>Tạm khóa</small>' : '') . '</td>'
        . '<td class="knm-figures-match">' . knm_mk_teams($m) . '</td><td class="knm-figures-score"><b>' . (int) $m['gh'] . '</b><b>' . (int) $m['ga'] . '</b></td>'
        . knm_mk_tds($m, 'ah', 'prev') . knm_mk_tds($m, 'ou', 'prev') . knm_mk_tds($m, 'mw', 'prev') . $before($m) . '</tr>';
    $head = knm_mk_head(array('Phút', 'Trận đấu', 'Tỷ số'), array('ah', 'ou', 'mw'));
    if ($past) {
        $head = str_replace('</tr><tr>', '<th class="knm-figures-first" colspan="2">Trước trận</th></tr><tr>', $head);
        $head = substr($head, 0, -5) . '<th class="knm-figures-first">Chấp</th><th>T/X</th></tr>';
    }
    return '<div class="knm-inplay">' . knm_mk_table($rows, $head, $row) . '</div>';
}

add_action('rest_api_init', function () {
    register_rest_route('knm/v1', '/inplay', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array('n' => array('type' => 'integer', 'minimum' => 0, 'maximum' => 50, 'default' => 0)),
        'callback' => function (WP_REST_Request $request) {
            $response = rest_ensure_response(array('n' => count(knm_mk_inplay()), 'html' => knm_mk_inplay_html((int) $request['n'])));
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

add_action('rest_api_init', function () {
    register_rest_route('knm/v1', '/prices', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $rows = array();
            foreach (knm_mk_inplay() as $m) {
                $rows[$m['id']] = knm_fx_markets(array('odds' => $m['odds'], 'open' => $m['prev'], 'since' => 'Trước đó'));
            }
            $response = rest_ensure_response((object) $rows);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

function knm_mk_sources(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $mw = array_filter(array_map(fn ($s) => $s['mw'][0] ?? array(), $m['src']));
        foreach ($mw as $book => $p) {
            $out[$book] ??= array('n' => 0, 'margin' => 0.0, 'best' => 0);
            $out[$book]['n']++;
            $out[$book]['margin'] += knm_mk_margin($p);
        }
        if (count($mw) < 2) {
            continue;
        }
        foreach ($mw as $book => $p) {
            $out[$book]['of'] = ($out[$book]['of'] ?? 0) + 3;
            $out[$book]['best'] += count(array_filter(array(0, 1, 2), fn ($i) => (float) $p[$i] === max(array_map(fn ($x) => (float) $x[$i], $mw))));
        }
    }
    $out = knm_source_sort($out);
    return array_map(fn ($s) => array('n' => $s['n'], 'margin' => $s['margin'] / $s['n'], 'best' => $s['best'] * 100 / max(1, $s['of'] ?? 0)), $out);
}

function knm_mk_compare_table(array $m): string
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
                $html .= '<td class="knm-figures-none knm-figures-first" colspan="' . ($n + 1) . '">—</td>';
                continue;
            }
            [$v, $o] = $s[$mk];
            foreach ($v as $i => $p) {
                $line = $mk === 'ou' && $i === 0;
                $same = $mk !== 'ou' || (string) $v[0] === (string) ($o[0] ?? '');
                $html .= '<td' . ($i ? '' : ' class="knm-figures-first"') . '>' . knm_odd($p, $same && !$line ? ($o[$i] ?? null) : null, $line ? 'knm-by-line' : ((float) $p === ($best[$mk][$i] ?? 0.0) ? 'knm-by-best' : '')) . '</td>';
            }
            $html .= '<td class="knm-figures-margin">' . esc_html(number_format(knm_mk_margin($mk === 'ou' ? array($v[1], $v[2]) : $v), 1, ',', '')) . '%</td>';
        }
        $html .= '</tr>';
    }
    return '<div class="knm-figures-wrap"><table class="knm-figures"><thead><tr><th rowspan="2">Nguồn giá</th><th class="knm-figures-first" colspan="4">1X2</th><th class="knm-figures-first" colspan="4">Tài xỉu</th><th class="knm-figures-first" colspan="3">Hai đội ghi bàn</th></tr>'
        . '<tr><th class="knm-figures-first">1</th><th>X</th><th>2</th><th>Biên</th><th class="knm-figures-first">Kèo</th><th>Tài</th><th>Xỉu</th><th>Biên</th><th class="knm-figures-first">Có</th><th>Không</th><th>Biên</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function knm_mk_compare_card(array $m): string
{
    return '<article class="knm-versus"><header class="knm-versus-crown">' . knm_mk_when($m) . knm_mk_teams($m, 20) . '<span class="knm-versus-division">' . esc_html($m['league_rec']['short']) . '</span>' . knm_mk_chance($m) . '</header>' . knm_mk_compare_table($m) . '</article>';
}

function knm_mk_moves(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $top = null;
        foreach (array('mw', 'ah', 'ou') as $mk) {
            [$v, $o] = array(array_values((array) $m['odds'][$mk]), array_values((array) $m['open'][$mk]));
            $off = (int) KNM_MK_MARKETS[$mk][2];
            if (count($v) !== 3 || count($o) !== 3 || ($off && (float) $v[0] !== (float) $o[0])) {
                continue;
            }
            foreach (KNM_MK_MARKETS[$mk][1] as $i => $side) {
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

function knm_mk_line_moves(array $rows): array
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

function knm_mk_moves_list(array $moves): string
{
    $html = '';
    foreach ($moves as [$m, $mk, $side, $was, $now, $pct]) {
        $dir = $pct > 0 ? 'up' : 'down';
        $line = KNM_MK_MARKETS[$mk][2] ? ' ' . (float) $m['odds'][$mk][0] : '';
        $html .= '<li><a class="knm-drift" href="' . esc_url(knm_match_url($m)) . '">' . knm_mk_when($m)
            . '<span class="knm-drift-game"><b>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</b><small>' . esc_html($m['league_rec']['short'] . ' · ' . KNM_MK_MARKETS[$mk][0] . $line . ' · ' . $side) . '</small></span>'
            . '<span class="knm-drift-value"><s>' . esc_html($was) . '</s><b class="knm-by-' . $dir . '">' . esc_html($now) . '</b></span>'
            . '<span class="knm-drift-part knm-by-' . $dir . '">' . ($pct > 0 ? '▲' : '▼') . ' ' . esc_html(number_format(abs($pct), 1, ',', '')) . '%</span></a></li>';
    }
    return $html === '' ? knm_empty('Chưa có giá nào thay đổi so với lúc mở.') : '<ol class="knm-movements">' . $html . '</ol>';
}

function knm_mk_extra_tabs(array $rows): string
{
    $groups = array('hiep-1' => array('Hiệp 1', array('h1_ah', 'h1_ou', 'h1_mw')), 'ghi-ban' => array('Hai đội ghi bàn, lẻ chẵn', array('btts', 'oe')));
    $tabs = $panels = '';
    foreach ($groups as $id => [$label, $markets]) {
        $list = array_filter($rows, fn ($m) => array_filter($markets, fn ($mk) => (bool) knm_mk_cells($m, $mk)));
        $on = $tabs === '';
        $tabs .= '<button type="button" role="tab" id="knm-figures-' . $id . '-tab" aria-controls="knm-figures-' . $id . '" aria-selected="' . ($on ? 'true' : 'false') . '"' . ($on ? '' : ' tabindex="-1"') . '>' . esc_html($label) . '</button>';
        $panels .= '<div role="tabpanel" id="knm-figures-' . $id . '" aria-labelledby="knm-figures-' . $id . '-tab"' . ($on ? '' : ' hidden') . '>'
            . ($list ? knm_mk_table($list, knm_mk_head(array('Giờ', 'Trận đấu'), $markets), fn ($m) => '<tr><td class="knm-figures-time">' . knm_mk_when($m) . '</td><td class="knm-figures-match">' . knm_mk_teams($m) . '</td>' . implode('', array_map(fn ($mk) => knm_mk_tds($m, $mk), $markets)) . '</tr>') : knm_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    }
    $scores = array_filter($rows, fn ($m) => !empty($m['odds']['cs']));
    $tabs .= '<button type="button" role="tab" id="knm-figures-ty-so-tab" aria-controls="knm-figures-ty-so" aria-selected="false" tabindex="-1">Tỷ số chính xác</button>';
    $panels .= '<div role="tabpanel" id="knm-figures-ty-so" aria-labelledby="knm-figures-ty-so-tab" hidden>'
        . ($scores ? knm_mk_table($scores, '<tr><th>Giờ</th><th>Trận đấu</th><th class="knm-figures-first" colspan="8">Tám tỷ số có giá thấp nhất</th></tr>', fn ($m) => '<tr><td class="knm-figures-time">' . knm_mk_when($m) . '</td><td class="knm-figures-match">' . knm_mk_teams($m) . '</td>'
            . implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="knm-figures-first"') . '><small>' . esc_html(str_replace(':', '-', (string) $c[0])) . '</small>' . esc_html((string) $c[1]) . '</td>', $m['odds']['cs'], array_keys($m['odds']['cs']))) . '</tr>') : knm_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    return '<section class="knm-section" data-tabs><div class="knm-tabstack" role="tablist" aria-label="Thị trường">' . $tabs . '</div>' . $panels . '</section>';
}

add_filter('knm_match_sections', function (array $panels, array $d): array {
    $m = $d['match'];
    if (knm_state($m) !== 'ns') {
        return $panels;
    }
    foreach (knm_mk_day(knm_time($m['ts'], 'Ymd')) as $row) {
        if ($row['id'] === $m['id'] && $row['src']) {
            $note = '<p class="knm-figures-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp, ô tô nền là giá cao nhất. Chỉ để tham khảo, 18+.</p>';
            return $panels + array('so-gia' => array('So giá', knm_mk_compare_table($row) . $note));
        }
    }
    return $panels;
}, 5, 2);

add_filter('knm_match_sections', function (array $panels, array $d): array {
    $x = $d['extra'] ?? array();
    $say = array('Home' => 'Chủ', 'Draw' => 'Hòa', 'Away' => 'Khách', 'Yes' => 'Có', 'No' => 'Không', 'Odd' => 'Lẻ', 'Even' => 'Chẵn');
    $name = fn (string $v) => implode(' / ', array_map(fn ($p) => $say[$p] ?? str_replace(':', '-', $p), explode('/', $v)));
    $rows = '';
    foreach (array('h1_ah' => 'Chấp hiệp 1', 'h1_ou' => 'Tài xỉu hiệp 1', 'corner' => 'Tổng phạt góc', 'home' => 'Bàn của ' . $d['match']['home']['name'], 'away' => 'Bàn của ' . $d['match']['away']['name']) as $mk => $label) {
        if (!empty($x[$mk])) {
            [$line, $a, $b, $oa, $ob] = $x[$mk];
            $sides = $mk === 'h1_ah' ? array('Chủ', 'Khách') : array('Trên', 'Dưới');
            $rows .= '<tr><th scope="row">' . esc_html($label) . '</th><td><small>Mức</small>' . knm_odd($line, null, 'knm-by-line') . '</td><td><small>' . $sides[0] . '</small>' . knm_odd($a, $oa) . '</td><td><small>' . $sides[1] . '</small>' . knm_odd($b, $ob) . '</td></tr>';
        }
    }
    $html = $rows === '' ? '' : '<div class="knm-table-holder"><table class="knm-huge"><tbody>' . $rows . '</tbody></table></div>';
    foreach (array('h1_mw' => 'Kết quả hiệp 1', 'dc' => 'Cơ hội kép', 'btts' => 'Hai đội ghi bàn', 'oe' => 'Tổng bàn lẻ / chẵn', 'htft' => 'Hiệp 1 / cả trận', 'cs' => 'Tỷ số chính xác') as $mk => $label) {
        if (!empty($x[$mk])) {
            $html .= '<h3 class="knm-changerow-topic">' . esc_html($label) . '</h3><ul class="knm-tipsbox">' . implode('', array_map(fn ($v, $p) => '<li><span>' . esc_html($name((string) $v)) . '</span>' . knm_odd($p[0], $p[1]) . '</li>', array_keys($x[$mk]), $x[$mk])) . '</ul>';
        }
    }
    return $html === '' ? $panels : $panels + array('keo-phu' => array('Kèo phụ', '<div class="knm-changerow">' . $html . '<p class="knm-figures-note">Giá giữa của các nguồn, trước giờ bóng lăn. Chỉ để tham khảo, 18+.</p></div>'));
}, 10, 2);

function knm_mk_scorers_table(array $rows, bool $league = false): string
{
    $html = '';
    foreach (array_values($rows) as $i => $p) {
        $goals = (int) $p['goals'];
        $html .= '<tr><td><span class="knm-order">' . ($i + 1) . '</span></td><td class="knm-by-team">' . knm_img('players', $p['photo'] ?: $p['id'], (string) $p['name'], 30)
            . '<span><b>' . esc_html((string) $p['name']) . '</b><small>' . knm_img('teams', $p['team_logo'] ?: $p['team_id'], 'Logo ' . $p['team_name'], 14) . esc_html((string) $p['team_name']) . ($league ? ' · ' . esc_html($p['league']['short']) : '') . '</small></span></td>'
            . '<td><b>' . $goals . '</b></td><td>' . (int) $p['assists'] . '</td><td>' . (int) $p['apps'] . '</td><td class="knm-by-wide">' . ($goals ? (int) round((int) $p['mins'] / $goals) . "'" : '–') . '</td></tr>';
    }
    return '<div class="knm-table-holder"><table class="knm-table"><thead><tr><th>#</th><th class="knm-by-team">Cầu thủ</th><th>Bàn</th><th>KT</th><th>Trận</th><th class="knm-by-wide">Phút/bàn</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function knm_mk_trends_table(int $limit = 0): string
{
    $html = '';
    $rows = array_filter(knm_mk_season(), fn ($s) => $s['sum']['played'] >= 10);
    uasort($rows, fn ($a, $b) => $b['sum']['goals'] / $b['sum']['played'] <=> $a['sum']['goals'] / $a['sum']['played']);
    foreach ($limit ? array_slice($rows, 0, $limit) : $rows as $s) {
        $n = $s['sum']['played'];
        $pct = fn (string $k) => (int) round($s['sum'][$k] * 100 / $n);
        $bar = fn (int $v) => '<td class="knm-figures-bar" style="--knm-v:' . $v . '%">' . $v . '%</td>';
        $html .= '<tr><td class="knm-by-team">' . knm_img('leagues', $s['league']['logo'], 'Logo ' . $s['league']['name'], 22) . '<span><a href="' . esc_url(knm_league_url($s['league'])) . '"><b>' . esc_html($s['league']['short']) . '</b></a><small>' . esc_html($s['season'] . ' · ' . $n . '/' . $s['sum']['total'] . ' trận') . '</small></span></td>'
            . '<td><b>' . esc_html(number_format($s['sum']['goals'] / $n, 2, ',', '')) . '</b></td>' . $bar($pct('over')) . $bar($pct('btts')) . $bar($pct('home')) . $bar($pct('draw')) . $bar($pct('away')) . '</tr>';
    }
    return $html === '' ? knm_empty('Chưa đủ trận đã đá để thống kê.')
        : '<div class="knm-table-holder"><table class="knm-table knm-by-trends"><thead><tr><th class="knm-by-team">Giải</th><th>Bàn/trận</th><th>Trên 2,5</th><th>Hai đội ghi</th><th>Chủ thắng</th><th>Hòa</th><th>Khách thắng</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function knm_mk_duration(string $iso): string
{
    if (!preg_match('~^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$~', $iso, $t)) {
        return '';
    }
    [$h, $m, $s] = array((int) ($t[1] ?? 0), (int) ($t[2] ?? 0), (int) ($t[3] ?? 0));
    return $h ? sprintf('%d:%02d:%02d', $h, $m, $s) : sprintf('%d:%02d', $m, $s);
}

function knm_mk_video_grid(array $items): string
{
    $html = '';
    foreach ($items as $v) {
        $id = rawurlencode((string) ($v['id'] ?? $v['video_id']));
        $at = strtotime((string) $v['published_at']);
        $html .= '<li><a class="knm-footage" href="https://www.youtube.com/watch?v=' . $id . '" data-video="' . $id . '" rel="noopener" target="_blank">'
            . '<span class="knm-footage-picture"><img src="https://i.ytimg.com/vi/' . $id . '/mqdefault.jpg" alt="' . esc_attr((string) $v['title']) . '" width="320" height="180" loading="lazy" decoding="async"><em>' . esc_html(knm_mk_duration((string) $v['duration'])) . '</em></span>'
            . '<b>' . esc_html((string) $v['title']) . '</b><small>' . esc_html($at ? knm_time($at, 'd/m/Y') : '') . '</small></a></li>';
    }
    return '<ul class="knm-clips">' . $html . '</ul>';
}

function knm_mk_followed(array $rows): array
{
    $main = array_filter($rows, fn ($m) => knm_mk_rank($m) < 99);
    return count($main) < 20 ? $rows : $main;
}

function knm_mk_posts(string $title, int $limit = 6): string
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
    return $html === '' ? '' : knm_card($title, '<div class="knm-newsitems">' . $html . '</div>', knm_url('news'));
}

function knm_mk_scorers_list(int $limit = 8): string
{
    $html = '';
    foreach (knm_mk_top_scorers($limit) as $p) {
        $html .= '<li>' . knm_img('players', $p['photo'] ?: $p['id'], (string) $p['name'], 28) . '<span>' . esc_html((string) $p['name']) . '<small>' . esc_html($p['team_name'] . ' · ' . $p['league']['short']) . '</small></span><b>' . (int) $p['goals'] . '</b></li>';
    }
    return $html === '' ? '' : knm_card(KNM_SEO_PAGES['scorers']['label'], '<ol class="knm-topset">' . $html . '</ol>', knm_url('scorers'));
}

function knm_mk_on_air(int $limit = 6): string
{
    $live = knm_streams_live();
    $next = knm_streams_schedule();
    $live = is_wp_error($live) ? array() : $live;
    $html = '';
    foreach (array_slice(array_merge($live, is_wp_error($next) ? array() : $next), 0, $limit) as $i => $e) {
        $html .= '<li><a href="' . esc_url(knm_stream_url($e)) . '"><time>' . ($i < count($live) ? '<i class="knm-bullet"></i>' : esc_html(knm_time($e['ts']))) . '</time><span>' . esc_html($e['home']['name'] . ' – ' . $e['away']['name']) . '<small>' . esc_html($e['sport_label'] . ' · ' . $e['league']['name']) . '</small></span></a></li>';
    }
    return $html === '' ? '' : knm_card(KNM_SEO_PAGES['stream']['label'], '<ol class="knm-airs">' . $html . '</ol>', knm_url('stream'));
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('knm-market', knm_asset_url('css/market.css'), array('knm-app'), null);
    wp_enqueue_script('knm-market', knm_asset_url('js/market.js'), array('knm-app'), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 20);
