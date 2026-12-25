<?php
defined('ABSPATH') || exit;

function s223_ui_event(array $e): string
{
    $team = fn (array $t) => '<span class="s223-cell s223-cell-team' . ($t['win'] ? ' s223-cell-won' : '') . '">' . s223_logo($t, 18) . '<span>' . esc_html($t['name']) . '</span></span>';
    $goal = fn (array $t) => '<span class="s223-cell s223-cell-goal">' . ($t['score'] === '' ? '' : esc_html((string) $t['score'])) . '</span>';
    return s223_event_open($e, 's223-record')
        . '<span class="s223-cell s223-cell-time">' . esc_html(s223_time('d/m', $e['ts']) . ' ' . s223_time('H:i', $e['ts'])) . '<small>' . esc_html($e['state'] === 'ns' ? 'Chưa đá' : $e['label']) . '</small></span>'
        . $team($e['home']) . $goal($e['home']) . $team($e['away']) . $goal($e['away'])
        . s223_event_close($e);
}

function s223_ui_post(array $p): string
{
    return '<article class="s223-file"><a href="' . esc_url($p['url']) . '">' . s223_icon('table', 22) . '<span><h3>' . esc_html($p['title']) . '</h3><small>' . esc_html($p['cat'] . ', ' . s223_time('d/m/Y', $p['ts'])) . '</small></span></a></article>';
}

function s223_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s223-leaf-head">' . s223_crumbs() . '<div class="s223-caption-row"><h1 class="s223-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s223-leaf-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s223_say(array $e): string
{
    $say = array();
    foreach (array('ah', 'ou', 'mw', 'h1_mw', 'h1_ah', 'h1_ou') as $market) {
        $now = $e['od'][$market] ?? array();
        if ($now && count($say) < 3) {
            $say[] = s223_small_first(S223_MARKETS[$market][0]) . ' ' . (S223_MARKETS[$market][2] ? (str_ends_with($market, 'ou') ? $now[0] : s223_od_sign((string) $now[0])) . ' giá ' . $now[1] . ' / ' . $now[2] : implode(' / ', $now));
        }
    }
    return $e['home']['name'] . ' gặp ' . $e['away']['name'] . ', ' . ($e['state'] === 'live' ? 'phút ' . $e['label'] : s223_time('H:i d/m', $e['ts'])) . ': ' . implode('; ', $say);
}

function s223_formula(array $e): string
{
    return $e ? '<div class="s223-formula" data-formula><output class="s223-formula-name" data-formula-name>Dòng 1</output><span class="s223-formula-sign" aria-hidden="true">fx</span><output class="s223-formula-text" data-formula-text>' . esc_html(s223_say($e)) . '</output></div>' : '';
}

function s223_grid_heads(array $markets): string
{
    $names = array('Giờ', 'Chủ nhà', 'Đội khách');
    foreach ($markets as $market) {
        [$title, $sides, $line] = S223_MARKETS[$market];
        $short = s223_small_first($title);
        $names = array_merge($names, $line ? array('Mốc ' . $short) : array(), array_map(fn ($s) => $line || count($sides) === 2 ? $s : $s . (str_starts_with($market, 'h1') ? ' (H1)' : ''), $sides));
    }
    $letters = $row = '';
    foreach ($names as $i => $name) {
        $letters .= '<th scope="col">' . chr(65 + $i) . '</th>';
        $row .= '<th scope="col">' . esc_html($name) . '</th>';
    }
    return '<thead><tr class="s223-letters" aria-hidden="true"><td></td>' . $letters . '</tr><tr class="s223-names"><td><span class="s223-sr">Số dòng</span></td>' . $row . '</tr></thead>';
}

function s223_grid_row(array $e, array $markets, int $n): string
{
    $name = fn (array $t) => s223_logo($t, 18) . '<span>' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '');
    $home = $name($e['home']);
    $html = '<td class="s223-no">' . $n . '</td><td class="s223-at">' . esc_html($e['state'] === 'ns' ? s223_time('H:i', $e['ts']) : $e['label']) . '</td><th scope="row" class="s223-sender-home">' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $home . '</a>' : '<span>' . $home . '</span>') . '</th><td class="s223-sender-away"><span>' . $name($e['away']) . '</span></td>';
    foreach ($markets as $market) {
        [$title, $sides, $line] = S223_MARKETS[$market];
        $now = $e['od'][$market] ?? array();
        $was = $e['open'][$market] ?? array();
        $same = !$line || ($was[0] ?? null) === ($now[0] ?? '');
        if ($line) {
            $html .= '<td class="s223-badge-cell" data-name="' . esc_attr(str_replace(' hiệp 1', '', $title)) . '">' . ($now ? esc_html(str_ends_with($market, 'ah') ? s223_od_sign((string) $now[0]) : ltrim(s223_od_sign((string) $now[0]), '+')) : '–') . '</td>';
        }
        foreach ($sides as $i => $side) {
            $at = $line ? $i + 1 : $i;
            $html .= '<td class="s223-fee-cell s223-fee-of-' . count($sides) . '" data-name="' . esc_attr($side) . '">' . s223_od_price((string) ($now[$at] ?? ''), $same ? (string) ($was[$at] ?? '') : '') . '</td>';
        }
    }
    return '<tr class="s223-sum s223-is-' . esc_attr($e['state']) . (!empty($e['shut']) ? ' s223-prices-shut' : '') . '" data-say="' . esc_attr(s223_say($e)) . '" data-row="' . $n . '"' . s223_event_attrs($e) . '>' . $html . '</tr>';
}

function s223_od_board(array $list, array $markets, string $empty, int $groups = 0, bool $tools = true): string
{
    if (!$list['items']) {
        return s223_state($list, $empty);
    }
    $html = '';
    $n = 0;
    $wide = 4 + array_sum(array_map(fn ($m) => count(S223_MARKETS[$m][1]) + (S223_MARKETS[$m][2] ? 1 : 0), $markets));
    foreach (s223_event_groups($list['items']) as $i => $group) {
        if ($groups && $i >= $groups) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $l = $group['league'];
        $rows = '';
        foreach ($group['items'] as $e) {
            $rows .= s223_grid_row($e, $markets, ++$n);
        }
        $html .= '<tbody data-group><tr class="s223-merge"><th colspan="' . $wide . '" scope="rowgroup">' . s223_league_mark($l) . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name'])) . ' <small>' . esc_html($l['country']) . '</small></th></tr>' . $rows . '</tbody>';
    }
    $find = '<label class="s223-finder-find">' . s223_icon('search', 18) . '<span class="s223-sr">Tìm đội hoặc giải</span><input type="search" data-find-input placeholder="Tìm đội hoặc giải" autocomplete="off"></label>';
    return '<div class="s223-scoreboard" data-board>' . ($tools ? '<div class="s223-prices-tools">' . $find . s223_od_formats() . '</div>' : '') . s223_state($list, '') . '<div class="s223-mesh-box"><table class="s223-mesh s223-mesh-' . count($markets) . '">' . s223_grid_heads($markets) . $html . '</table></div><p class="s223-scoreboard-none" data-none hidden>Không có trận nào khớp.</p></div>';
}

function s223_home_live(array $live): string
{
    $items = array_slice($live['items'], 0, 6);
    return s223_live('running', $items ? '<div class="s223-running">' . s223_section('Trang tính trong trận', s223_od_board(array('items' => $items) + $live, array('ah', 'ou', 'mw'), '', 0, false), s223_url('odds-live'), 'Đủ bảng') . '</div>' : '<p class="s223-comment"><b>Trong trận:</b> chưa có dòng nào. Giá chạy theo phút sẽ chèn vào đây khi bóng lăn.</p>');
}

function s223_status(array $items): string
{
    $lines = array_map(fn ($e) => (float) $e['od']['ou'][0], array_filter($items, fn ($e) => !empty($e['od']['ou'])));
    $even = count(array_filter($items, fn ($e) => isset($e['od']['ah'][0]) && (float) $e['od']['ah'][0] === 0.0));
    return '<dl class="s223-phase"><div><dt>Số trận có giá</dt><dd>' . count($items) . '</dd></div>' . ($lines ? '<div><dt>Mốc tài xỉu trung bình</dt><dd>' . s223_number(array_sum($lines) / count($lines), 2) . '</dd></div>' : '') . '<div><dt>Trận đồng banh</dt><dd>' . $even . '</dd></div></dl>';
}

function s223_move_cells(array $e): array
{
    $m = $e['move'];
    $pair = esc_html($e['home']['name'] . ' – ' . $e['away']['name']);
    return array(esc_html(array($e['home']['name'], 'Hoà', $e['away']['name'])[$m['side']]), $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $pair . '</a>' : $pair, s223_number($m['was'][$m['side']], 1) . '%', s223_number($m['now'][$m['side']], 1) . '%', '<span class="s223-grow">+' . s223_number($m['points'], 1) . '</span>');
}

function s223_story_cells(array $s): array
{
    $e = $s['event'];
    $pair = esc_html($e['home']['name'] . ' – ' . $e['away']['name']);
    return array(s223_time('d/m', $e['ts']), $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $pair . '</a>' : $pair, '<b>' . esc_html(s223_event_score($e, '-')) . '</b>', esc_html($s['kind']));
}

function s223_match_head(array $m): string
{
    $e = $m['event'];
    $row = fn (array $t, string $role) => '<tr><td>' . $role . '</td><th scope="row">' . s223_logo($t, 36) . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : '<span>' . esc_html($t['name']) . '</span>') . '</th><td class="s223-tally-sum">' . esc_html($t['score'] === '' ? '–' : (string) $t['score']) . '</td></tr>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<table class="s223-tally s223-is-' . $e['state'] . '"><caption>' . esc_html($e['league']['name'] . ($meta ? ' · ' . implode(' · ', $meta) : '')) . '</caption><thead><tr><th scope="col">Bên</th><th scope="col">Đội</th><th scope="col">' . esc_html($e['state'] === 'ns' ? s223_time('H:i d/m', $e['ts']) : $e['label']) . '</th></tr></thead><tbody>' . $row($e['home'], 'Chủ') . $row($e['away'], 'Khách') . '</tbody></table>';
}
