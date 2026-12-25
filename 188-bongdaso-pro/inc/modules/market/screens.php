<?php
defined('ABSPATH') || exit;

const BDP_MK_SCREENS = array('inplay', 'compare', 'moves', 'extra', 'scorers', 'trends', 'videos');

add_action('init', function () {
    foreach (BDP_MK_SCREENS as $view) {
        add_rewrite_rule('^' . BDP_PATHS[$view] . '/?$', 'index.php?bdp_view=' . $view, 'top');
    }
});

function bdp_mk_controller(string $view, array $feeds, bool $ready): array
{
    BDP_API::prefetch($feeds);
    return $ready || !is_wp_error(BDP_API::get($feeds[0])) ? array('title' => BDP_SEO_PAGES[$view]['label'], 'desc' => bdp_seo_text($view, 'desc'), 'canonical' => bdp_url($view)) : array('unavailable' => true);
}

function bdp_mk_feeds(): array
{
    return array('odds/' . bdp_today('Ymd') . '.json', 'odds/' . bdp_today('Ymd', 1) . '.json');
}

function bdp_controller_inplay(): array
{
    return bdp_mk_controller('inplay', array('odds/live.json', 'odds/' . bdp_today('Ymd') . '.json', 'odds/' . bdp_today('Ymd', -1) . '.json'), false);
}

function bdp_controller_compare(): array
{
    return bdp_mk_controller('compare', bdp_mk_feeds(), false);
}

function bdp_controller_moves(): array
{
    return bdp_mk_controller('moves', bdp_mk_feeds(), false);
}

function bdp_controller_extra(): array
{
    return bdp_mk_controller('extra', bdp_mk_feeds(), false);
}

function bdp_controller_scorers(): array
{
    return bdp_mk_controller('scorers', array('leagues.json'), (bool) bdp_mk_season());
}

function bdp_controller_trends(): array
{
    return bdp_mk_controller('trends', array('leagues.json'), (bool) bdp_mk_season());
}

function bdp_controller_videos(): array
{
    return bdp_mk_controller('videos', array('video/playlists.json', 'video/live.json', 'video/news.json'), false);
}

function bdp_mk_cells(array $m, string $mk, string $against = 'open'): array
{
    $v = array_values((array) ($m['odds'][$mk] ?? array()));
    $o = array_values((array) ($m[$against][$mk] ?? array()));
    if (count(array_filter($v, 'is_numeric')) < 2) {
        return array();
    }
    if (!BDP_MK_MARKETS[$mk][2]) {
        return array_map(fn ($p, $i) => bdp_odd($p, $o[$i] ?? null), $v, array_keys($v));
    }
    $moved = is_numeric($o[0] ?? null) && (float) $o[0] !== (float) $v[0];
    return array(
        bdp_odd($v[0], $o[0] ?? null, 'bdp-by-line'),
        bdp_odd($v[1], $moved ? null : ($o[1] ?? null)),
        bdp_odd($v[2], $moved ? null : ($o[2] ?? null)),
    );
}

function bdp_mk_margin(array $prices): float
{
    return (array_sum(array_map(fn ($p) => 1 / (float) $p, $prices)) - 1) * 100;
}

function bdp_mk_chance(array $m): string
{
    $mw = array_values((array) ($m['odds']['mw'] ?? array()));
    if (count(array_filter($mw, fn ($p) => is_numeric($p) && $p > 1)) !== 3) {
        return '';
    }
    $pct = array_map(fn ($p) => (int) round($p * 100), bdp_fair($mw));
    return '<span class="bdp-likelihood" style="--bdp-h:' . $pct[0] . '%;--bdp-d:' . $pct[1] . '%" title="Khả năng theo giá 1X2: chủ ' . $pct[0] . '%, hòa ' . $pct[1] . '%, khách ' . $pct[2] . '%">'
        . '<i></i><i></i><i></i><b>' . $pct[0] . '%</b><b>' . $pct[1] . '%</b><b>' . $pct[2] . '%</b></span>';
}

function bdp_mk_teams(array $m, int $size = 18): string
{
    $team = fn (array $t) => '<span>' . bdp_img('teams', $t['logo'], 'Logo ' . $t['name'], $size) . '<b>' . esc_html($t['name']) . '</b></span>';
    return '<a class="bdp-headtohead" href="' . esc_url(bdp_match_url($m)) . '">' . $team($m['home']) . $team($m['away']) . '</a>';
}

function bdp_mk_when(array $m): string
{
    $day = bdp_time($m['ts'], 'Ymd') === bdp_today('Ymd') ? '' : '<small>' . esc_html(bdp_time($m['ts'], 'd/m')) . '</small>';
    return '<time datetime="' . esc_attr(wp_date(DATE_ATOM, $m['ts'])) . '">' . esc_html(bdp_time($m['ts'])) . $day . '</time>';
}

function bdp_mk_table(array $rows, string $head, callable $row, string $class = '', int $cols = 0): string
{
    $html = '';
    $league = 0;
    foreach ($rows as $m) {
        if ($m['league'] !== $league) {
            $league = $m['league'];
            $html .= '<tr class="bdp-valuations-league"><th colspan="' . ($cols ?: 20) . '">' . bdp_img('leagues', $m['league_rec']['logo'], 'Logo ' . $m['league_rec']['name'], 18) . '<a href="' . esc_url(bdp_league_url($m['league_rec'])) . '">' . esc_html($m['league_rec']['name']) . '</a></th></tr>';
        }
        $html .= $row($m);
    }
    return '<div class="bdp-valuations-wrap"><table class="bdp-valuations' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . ($cols ? '<colgroup><col class="bdp-valuations-c1"><col class="bdp-valuations-c2"><col span="' . ($cols - 2) . '"></colgroup>' : '')
        . ($head !== '' ? '<thead>' . $head . '</thead>' : '') . '<tbody>' . $html . '</tbody></table></div>';
}

function bdp_mk_tds(array $m, string $mk, string $against = 'open'): string
{
    $cells = bdp_mk_cells($m, $mk, $against);
    $n = count(BDP_MK_MARKETS[$mk][1]) + (int) BDP_MK_MARKETS[$mk][2];
    if (!$cells) {
        return '<td class="bdp-valuations-none bdp-valuations-first" colspan="' . $n . '">—</td>';
    }
    return implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="bdp-valuations-first"') . '>' . $c . '</td>', $cells, array_keys($cells)));
}

function bdp_mk_head(array $lead, array $markets): string
{
    $top = $sub = '';
    foreach ($lead as $label) {
        $top .= '<th rowspan="2">' . esc_html($label) . '</th>';
    }
    foreach ($markets as $mk) {
        [$label, $sides, $line] = BDP_MK_MARKETS[$mk];
        $cols = $line ? array_merge(array('Kèo'), $sides) : $sides;
        $top .= '<th class="bdp-valuations-first" colspan="' . count($cols) . '">' . esc_html($label) . '</th>';
        foreach ($cols as $i => $c) {
            $sub .= '<th' . ($i ? '' : ' class="bdp-valuations-first"') . '>' . esc_html($c) . '</th>';
        }
    }
    return '<tr>' . $top . '</tr><tr>' . $sub . '</tr>';
}

function bdp_mk_board(string $date, bool $rest, callable $group, string $head = '', ?callable $regroup = null): string
{
    $odds = bdp_odds(str_replace('-', '', $date));
    $note = is_wp_error($odds) ? $odds->get_error_message() : ($odds['groups'] ? '' : 'Chưa có tỷ lệ cho ngày này.');
    $open = '<section class="bdp-compartment bdp-boardbox" data-day-card="' . esc_attr($date) . '">';
    if ($note !== '') {
        return $rest ? '' : $open . bdp_empty($note) . '</section>';
    }
    $html = '';
    $rows = $more = $leagues = 0;
    foreach ($regroup ? $regroup($odds['groups']) : $odds['groups'] as $g) {
        $first = $rows < BDP_FIRST_ROWS * 2;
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
    $url = add_query_arg(array('v' => 'odds', 'd' => $date, 'p' => 'rest'), rest_url('bdp/v1/day'));
    return $open . $head . '<div class="bdp-boardbox-roster">' . $html
        . ($more ? '<div class="bdp-rest"><button type="button" class="bdp-rest-control" data-more-btn data-more-url="' . esc_url($url) . '">Xem thêm <b>' . $more . '</b> trận' . ($regroup ? '' : ' · ' . $leagues . ' giải') . '</button></div>' : '')
        . '</div></section>';
}

function bdp_mk_inplay_html(int $limit = 0): string
{
    $rows = $limit ? array_slice(bdp_mk_inplay(), 0, $limit) : bdp_mk_inplay();
    if (!$rows) {
        return '<div class="bdp-inplay">' . bdp_empty('Lúc này chưa có trận nào đang đá có tỷ lệ.') . '</div>';
    }
    $past = (bool) array_filter($rows, fn ($m) => $m['open']);
    $before = function (array $m) use ($past): string {
        if (!$past) {
            return '';
        }
        $line = fn (string $mk) => is_numeric($m['open'][$mk][0] ?? null) ? (string) (float) $m['open'][$mk][0] : '—';
        return '<td class="bdp-valuations-first bdp-valuations-was">' . esc_html($line('ah')) . '</td><td class="bdp-valuations-was">' . esc_html($line('ou')) . '</td>';
    };
    $row = fn (array $m) => '<tr' . ($m['locked'] ? ' class="bdp-by-locked"' : '') . '><td class="bdp-valuations-min"><b>' . esc_html(bdp_status_label($m)) . '</b>' . ($m['locked'] ? '<small>Tạm khóa</small>' : '') . '</td>'
        . '<td class="bdp-valuations-match">' . bdp_mk_teams($m) . '</td><td class="bdp-valuations-score"><b>' . (int) $m['gh'] . '</b><b>' . (int) $m['ga'] . '</b></td>'
        . bdp_mk_tds($m, 'ah', 'prev') . bdp_mk_tds($m, 'ou', 'prev') . bdp_mk_tds($m, 'mw', 'prev') . $before($m) . '</tr>';
    $head = bdp_mk_head(array('Phút', 'Trận đấu', 'Tỷ số'), array('ah', 'ou', 'mw'));
    if ($past) {
        $head = str_replace('</tr><tr>', '<th class="bdp-valuations-first" colspan="2">Trước trận</th></tr><tr>', $head);
        $head = substr($head, 0, -5) . '<th class="bdp-valuations-first">Chấp</th><th>T/X</th></tr>';
    }
    return '<div class="bdp-inplay">' . bdp_mk_table($rows, $head, $row) . '</div>';
}

add_action('rest_api_init', function () {
    register_rest_route('bdp/v1', '/inplay', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array('n' => array('type' => 'integer', 'minimum' => 0, 'maximum' => 50, 'default' => 0)),
        'callback' => function (WP_REST_Request $request) {
            $response = rest_ensure_response(array('n' => count(bdp_mk_inplay()), 'html' => bdp_mk_inplay_html((int) $request['n'])));
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

add_action('rest_api_init', function () {
    register_rest_route('bdp/v1', '/prices', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $rows = array();
            foreach (bdp_mk_inplay() as $m) {
                $rows[$m['id']] = bdp_fx_markets(array('odds' => $m['odds'], 'open' => $m['prev'], 'since' => 'Trước đó'));
            }
            $response = rest_ensure_response((object) $rows);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
});

function bdp_mk_sources(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $mw = array_filter(array_map(fn ($s) => $s['mw'][0] ?? array(), $m['src']));
        foreach ($mw as $book => $p) {
            $out[$book] ??= array('n' => 0, 'margin' => 0.0, 'best' => 0);
            $out[$book]['n']++;
            $out[$book]['margin'] += bdp_mk_margin($p);
        }
        if (count($mw) < 2) {
            continue;
        }
        foreach ($mw as $book => $p) {
            $out[$book]['of'] = ($out[$book]['of'] ?? 0) + 3;
            $out[$book]['best'] += count(array_filter(array(0, 1, 2), fn ($i) => (float) $p[$i] === max(array_map(fn ($x) => (float) $x[$i], $mw))));
        }
    }
    $out = bdp_source_sort($out);
    return array_map(fn ($s) => array('n' => $s['n'], 'margin' => $s['margin'] / $s['n'], 'best' => $s['best'] * 100 / max(1, $s['of'] ?? 0)), $out);
}

function bdp_mk_compare_table(array $m): string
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
                $html .= '<td class="bdp-valuations-none bdp-valuations-first" colspan="' . ($n + 1) . '">—</td>';
                continue;
            }
            [$v, $o] = $s[$mk];
            foreach ($v as $i => $p) {
                $line = $mk === 'ou' && $i === 0;
                $same = $mk !== 'ou' || (string) $v[0] === (string) ($o[0] ?? '');
                $html .= '<td' . ($i ? '' : ' class="bdp-valuations-first"') . '>' . bdp_odd($p, $same && !$line ? ($o[$i] ?? null) : null, $line ? 'bdp-by-line' : ((float) $p === ($best[$mk][$i] ?? 0.0) ? 'bdp-by-best' : '')) . '</td>';
            }
            $html .= '<td class="bdp-valuations-margin">' . esc_html(number_format(bdp_mk_margin($mk === 'ou' ? array($v[1], $v[2]) : $v), 1, ',', '')) . '%</td>';
        }
        $html .= '</tr>';
    }
    return '<div class="bdp-valuations-wrap"><table class="bdp-valuations"><thead><tr><th rowspan="2">Nguồn giá</th><th class="bdp-valuations-first" colspan="4">1X2</th><th class="bdp-valuations-first" colspan="4">Tài xỉu</th><th class="bdp-valuations-first" colspan="3">Hai đội ghi bàn</th></tr>'
        . '<tr><th class="bdp-valuations-first">1</th><th>X</th><th>2</th><th>Biên</th><th class="bdp-valuations-first">Kèo</th><th>Tài</th><th>Xỉu</th><th>Biên</th><th class="bdp-valuations-first">Có</th><th>Không</th><th>Biên</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function bdp_mk_compare_card(array $m): string
{
    return '<article class="bdp-versus"><header class="bdp-versus-topline">' . bdp_mk_when($m) . bdp_mk_teams($m, 20) . '<span class="bdp-versus-contest">' . esc_html($m['league_rec']['short']) . '</span>' . bdp_mk_chance($m) . '</header>' . bdp_mk_compare_table($m) . '</article>';
}

function bdp_mk_moves(array $rows): array
{
    $out = array();
    foreach ($rows as $m) {
        $top = null;
        foreach (array('mw', 'ah', 'ou') as $mk) {
            [$v, $o] = array(array_values((array) $m['odds'][$mk]), array_values((array) $m['open'][$mk]));
            $off = (int) BDP_MK_MARKETS[$mk][2];
            if (count($v) !== 3 || count($o) !== 3 || ($off && (float) $v[0] !== (float) $o[0])) {
                continue;
            }
            foreach (BDP_MK_MARKETS[$mk][1] as $i => $side) {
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

function bdp_mk_line_moves(array $rows): array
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

function bdp_mk_moves_list(array $moves): string
{
    $html = '';
    foreach ($moves as [$m, $mk, $side, $was, $now, $pct]) {
        $dir = $pct > 0 ? 'up' : 'down';
        $line = BDP_MK_MARKETS[$mk][2] ? ' ' . (float) $m['odds'][$mk][0] : '';
        $html .= '<li><a class="bdp-change" href="' . esc_url(bdp_match_url($m)) . '">' . bdp_mk_when($m)
            . '<span class="bdp-change-tie"><b>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</b><small>' . esc_html($m['league_rec']['short'] . ' · ' . BDP_MK_MARKETS[$mk][0] . $line . ' · ' . $side) . '</small></span>'
            . '<span class="bdp-change-quote"><s>' . esc_html($was) . '</s><b class="bdp-by-' . $dir . '">' . esc_html($now) . '</b></span>'
            . '<span class="bdp-change-portion bdp-by-' . $dir . '">' . ($pct > 0 ? '▲' : '▼') . ' ' . esc_html(number_format(abs($pct), 1, ',', '')) . '%</span></a></li>';
    }
    return $html === '' ? bdp_empty('Chưa có giá nào thay đổi so với lúc mở.') : '<ol class="bdp-swings">' . $html . '</ol>';
}

function bdp_mk_extra_tabs(array $rows): string
{
    $groups = array('hiep-1' => array('Hiệp 1', array('h1_ah', 'h1_ou', 'h1_mw')), 'ghi-ban' => array('Hai đội ghi bàn, lẻ chẵn', array('btts', 'oe')));
    $tabs = $panels = '';
    foreach ($groups as $id => [$label, $markets]) {
        $list = array_filter($rows, fn ($m) => array_filter($markets, fn ($mk) => (bool) bdp_mk_cells($m, $mk)));
        $on = $tabs === '';
        $tabs .= '<button type="button" role="tab" id="bdp-valuations-' . $id . '-tab" aria-controls="bdp-valuations-' . $id . '" aria-selected="' . ($on ? 'true' : 'false') . '"' . ($on ? '' : ' tabindex="-1"') . '>' . esc_html($label) . '</button>';
        $panels .= '<div role="tabpanel" id="bdp-valuations-' . $id . '" aria-labelledby="bdp-valuations-' . $id . '-tab"' . ($on ? '' : ' hidden') . '>'
            . ($list ? bdp_mk_table($list, bdp_mk_head(array('Giờ', 'Trận đấu'), $markets), fn ($m) => '<tr><td class="bdp-valuations-time">' . bdp_mk_when($m) . '</td><td class="bdp-valuations-match">' . bdp_mk_teams($m) . '</td>' . implode('', array_map(fn ($mk) => bdp_mk_tds($m, $mk), $markets)) . '</tr>') : bdp_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    }
    $scores = array_filter($rows, fn ($m) => !empty($m['odds']['cs']));
    $tabs .= '<button type="button" role="tab" id="bdp-valuations-ty-so-tab" aria-controls="bdp-valuations-ty-so" aria-selected="false" tabindex="-1">Tỷ số chính xác</button>';
    $panels .= '<div role="tabpanel" id="bdp-valuations-ty-so" aria-labelledby="bdp-valuations-ty-so-tab" hidden>'
        . ($scores ? bdp_mk_table($scores, '<tr><th>Giờ</th><th>Trận đấu</th><th class="bdp-valuations-first" colspan="8">Tám tỷ số có giá thấp nhất</th></tr>', fn ($m) => '<tr><td class="bdp-valuations-time">' . bdp_mk_when($m) . '</td><td class="bdp-valuations-match">' . bdp_mk_teams($m) . '</td>'
            . implode('', array_map(fn ($c, $i) => '<td' . ($i ? '' : ' class="bdp-valuations-first"') . '><small>' . esc_html(str_replace(':', '-', (string) $c[0])) . '</small>' . esc_html((string) $c[1]) . '</td>', $m['odds']['cs'], array_keys($m['odds']['cs']))) . '</tr>') : bdp_empty('Chưa có tỷ lệ cho thị trường này.')) . '</div>';
    return '<section class="bdp-compartment" data-tabs><div class="bdp-tabbox" role="tablist" aria-label="Thị trường">' . $tabs . '</div>' . $panels . '</section>';
}

add_filter('bdp_match_sections', function (array $panels, array $d): array {
    $m = $d['match'];
    if (bdp_state($m) !== 'ns') {
        return $panels;
    }
    foreach (bdp_mk_day(bdp_time($m['ts'], 'Ymd')) as $row) {
        if ($row['id'] === $m['id'] && $row['src']) {
            $note = '<p class="bdp-valuations-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp, ô tô nền là giá cao nhất. Chỉ để tham khảo, 18+.</p>';
            return $panels + array('so-gia' => array('So giá', bdp_mk_compare_table($row) . $note));
        }
    }
    return $panels;
}, 5, 2);

add_filter('bdp_match_sections', function (array $panels, array $d): array {
    $x = $d['extra'] ?? array();
    $say = array('Home' => 'Chủ', 'Draw' => 'Hòa', 'Away' => 'Khách', 'Yes' => 'Có', 'No' => 'Không', 'Odd' => 'Lẻ', 'Even' => 'Chẵn');
    $name = fn (string $v) => implode(' / ', array_map(fn ($p) => $say[$p] ?? str_replace(':', '-', $p), explode('/', $v)));
    $rows = '';
    foreach (array('h1_ah' => 'Chấp hiệp 1', 'h1_ou' => 'Tài xỉu hiệp 1', 'corner' => 'Tổng phạt góc', 'home' => 'Bàn của ' . $d['match']['home']['name'], 'away' => 'Bàn của ' . $d['match']['away']['name']) as $mk => $label) {
        if (!empty($x[$mk])) {
            [$line, $a, $b, $oa, $ob] = $x[$mk];
            $sides = $mk === 'h1_ah' ? array('Chủ', 'Khách') : array('Trên', 'Dưới');
            $rows .= '<tr><th scope="row">' . esc_html($label) . '</th><td><small>Mức</small>' . bdp_odd($line, null, 'bdp-by-line') . '</td><td><small>' . $sides[0] . '</small>' . bdp_odd($a, $oa) . '</td><td><small>' . $sides[1] . '</small>' . bdp_odd($b, $ob) . '</td></tr>';
        }
    }
    $html = $rows === '' ? '' : '<div class="bdp-ledger-holder"><table class="bdp-biggest"><tbody>' . $rows . '</tbody></table></div>';
    foreach (array('h1_mw' => 'Kết quả hiệp 1', 'dc' => 'Cơ hội kép', 'btts' => 'Hai đội ghi bàn', 'oe' => 'Tổng bàn lẻ / chẵn', 'htft' => 'Hiệp 1 / cả trận', 'cs' => 'Tỷ số chính xác') as $mk => $label) {
        if (!empty($x[$mk])) {
            $html .= '<h3 class="bdp-swingitem-topic">' . esc_html($label) . '</h3><ul class="bdp-chosenset">' . implode('', array_map(fn ($v, $p) => '<li><span>' . esc_html($name((string) $v)) . '</span>' . bdp_odd($p[0], $p[1]) . '</li>', array_keys($x[$mk]), $x[$mk])) . '</ul>';
        }
    }
    return $html === '' ? $panels : $panels + array('keo-phu' => array('Kèo phụ', '<div class="bdp-swingitem">' . $html . '<p class="bdp-valuations-note">Giá giữa của các nguồn, trước giờ bóng lăn. Chỉ để tham khảo, 18+.</p></div>'));
}, 10, 2);

function bdp_mk_scorers_table(array $rows, bool $league = false): string
{
    $html = '';
    foreach (array_values($rows) as $i => $p) {
        $goals = (int) $p['goals'];
        $html .= '<tr><td><span class="bdp-rung">' . ($i + 1) . '</span></td><td class="bdp-by-team">' . bdp_img('players', $p['photo'] ?: $p['id'], (string) $p['name'], 30)
            . '<span><b>' . esc_html((string) $p['name']) . '</b><small>' . bdp_img('teams', $p['team_logo'] ?: $p['team_id'], 'Logo ' . $p['team_name'], 14) . esc_html((string) $p['team_name']) . ($league ? ' · ' . esc_html($p['league']['short']) : '') . '</small></span></td>'
            . '<td><b>' . $goals . '</b></td><td>' . (int) $p['assists'] . '</td><td>' . (int) $p['apps'] . '</td><td class="bdp-by-wide">' . ($goals ? (int) round((int) $p['mins'] / $goals) . "'" : '–') . '</td></tr>';
    }
    return '<div class="bdp-ledger-holder"><table class="bdp-ledger"><thead><tr><th>#</th><th class="bdp-by-team">Cầu thủ</th><th>Bàn</th><th>KT</th><th>Trận</th><th class="bdp-by-wide">Phút/bàn</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function bdp_mk_trends_table(int $limit = 0): string
{
    $html = '';
    $rows = array_filter(bdp_mk_season(), fn ($s) => $s['sum']['played'] >= 10);
    uasort($rows, fn ($a, $b) => $b['sum']['goals'] / $b['sum']['played'] <=> $a['sum']['goals'] / $a['sum']['played']);
    foreach ($limit ? array_slice($rows, 0, $limit) : $rows as $s) {
        $n = $s['sum']['played'];
        $pct = fn (string $k) => (int) round($s['sum'][$k] * 100 / $n);
        $bar = fn (int $v) => '<td class="bdp-valuations-bar" style="--bdp-v:' . $v . '%">' . $v . '%</td>';
        $html .= '<tr><td class="bdp-by-team">' . bdp_img('leagues', $s['league']['logo'], 'Logo ' . $s['league']['name'], 22) . '<span><a href="' . esc_url(bdp_league_url($s['league'])) . '"><b>' . esc_html($s['league']['short']) . '</b></a><small>' . esc_html($s['season'] . ' · ' . $n . '/' . $s['sum']['total'] . ' trận') . '</small></span></td>'
            . '<td><b>' . esc_html(number_format($s['sum']['goals'] / $n, 2, ',', '')) . '</b></td>' . $bar($pct('over')) . $bar($pct('btts')) . $bar($pct('home')) . $bar($pct('draw')) . $bar($pct('away')) . '</tr>';
    }
    return $html === '' ? bdp_empty('Chưa đủ trận đã đá để thống kê.')
        : '<div class="bdp-ledger-holder"><table class="bdp-ledger bdp-by-trends"><thead><tr><th class="bdp-by-team">Giải</th><th>Bàn/trận</th><th>Trên 2,5</th><th>Hai đội ghi</th><th>Chủ thắng</th><th>Hòa</th><th>Khách thắng</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function bdp_mk_duration(string $iso): string
{
    if (!preg_match('~^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$~', $iso, $t)) {
        return '';
    }
    [$h, $m, $s] = array((int) ($t[1] ?? 0), (int) ($t[2] ?? 0), (int) ($t[3] ?? 0));
    return $h ? sprintf('%d:%02d:%02d', $h, $m, $s) : sprintf('%d:%02d', $m, $s);
}

function bdp_mk_video_grid(array $items): string
{
    $html = '';
    foreach ($items as $v) {
        $id = rawurlencode((string) ($v['id'] ?? $v['video_id']));
        $at = strtotime((string) $v['published_at']);
        $html .= '<li><a class="bdp-movie" href="https://www.youtube.com/watch?v=' . $id . '" data-video="' . $id . '" rel="noopener" target="_blank">'
            . '<span class="bdp-movie-image"><img src="https://i.ytimg.com/vi/' . $id . '/mqdefault.jpg" alt="' . esc_attr((string) $v['title']) . '" width="320" height="180" loading="lazy" decoding="async"><em>' . esc_html(bdp_mk_duration((string) $v['duration'])) . '</em></span>'
            . '<b>' . esc_html((string) $v['title']) . '</b><small>' . esc_html($at ? bdp_time($at, 'd/m/Y') : '') . '</small></a></li>';
    }
    return '<ul class="bdp-clips">' . $html . '</ul>';
}

function bdp_mk_followed(array $rows): array
{
    $main = array_filter($rows, fn ($m) => bdp_mk_rank($m) < 99);
    return count($main) < 20 ? $rows : $main;
}

function bdp_mk_posts(string $title, int $limit = 6): string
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
    return $html === '' ? '' : bdp_card($title, '<div class="bdp-pieces">' . $html . '</div>', bdp_url('news'));
}

function bdp_mk_scorers_list(int $limit = 8): string
{
    $html = '';
    foreach (bdp_mk_top_scorers($limit) as $p) {
        $html .= '<li>' . bdp_img('players', $p['photo'] ?: $p['id'], (string) $p['name'], 28) . '<span>' . esc_html((string) $p['name']) . '<small>' . esc_html($p['team_name'] . ' · ' . $p['league']['short']) . '</small></span><b>' . (int) $p['goals'] . '</b></li>';
    }
    return $html === '' ? '' : bdp_card(BDP_SEO_PAGES['scorers']['label'], '<ol class="bdp-scorers">' . $html . '</ol>', bdp_url('scorers'));
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('bdp-market', bdp_asset_url('css/market.css'), array('bdp-app'), null);
    wp_enqueue_script('bdp-market', bdp_asset_url('js/market.js'), array('bdp-app'), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 20);
