<?php
defined('ABSPATH') || exit;

const S190_HEAT = array('s190-heat-0', 's190-heat-1', 's190-heat-2', 's190-heat-3', 's190-heat-4', 's190-heat-5');

function s190_phase(array $e): string
{
    return trim(strtr($e['round'] !== '' ? $e['round'] : (string) ($e['stage'] ?? ''), array('Grand Chung kết' => 'Chung kết tổng', 'Upper Bracket' => 'Nhánh thắng', 'Lower Bracket' => 'Nhánh thua', 'kếts' => 'kết', 'Group Stage' => 'Vòng bảng', 'Swiss Stage' => 'Vòng Thuỵ Sĩ', 'Regular Season' => 'Vòng chính', 'Group ' => 'Bảng ', 'Playoffs' => 'Playoff', 'Elimination Trận' => 'Trận loại', 'Winners Trận' => 'Trận nhánh thắng', 'Decider Trận' => 'Trận quyết định', 'Opening Trận' => 'Trận mở màn', 'Third Place Trận' => 'Tranh hạng ba')));
}

function s190_ui_event(array $e): string
{
    $side = fn (array $t) => '<span' . ($t['win'] ? ' class="s190-slot-won"' : '') . '>' . esc_html(trim($t['name'])) . '</span>';
    $pair = $side($e['home']) . ' <i>' . esc_html($e['state'] === 'ns' ? 'gặp' : s190_event_score($e, ' - ')) . '</i> ' . $side($e['away']);
    if ($e['home']['name'] === 'Chờ xác định' && $e['away']['name'] === 'Chờ xác định') {
        $pair = '<span>Chưa rõ hai đội</span>';
    }
    return s190_event_open($e, 's190-slot')
        . '<time datetime="' . esc_attr(s190_time('c', $e['ts'])) . '">' . esc_html(s190_time('H:i', $e['ts'])) . '</time>'
        . '<span class="s190-slot-pair">' . $pair . '</span>'
        . '<small>' . esc_html($e['state'] === 'live' || $e['state'] === 'off' ? $e['label'] . ', ' : '') . esc_html(S190_GAMES[$e['game']][1] ?? '') . '<span class="s190-slot-cup">, ' . esc_html($e['league']['name']) . '</span>' . esc_html(rtrim(', ' . s190_phase($e), ', ')) . '</small>'
        . s190_event_close($e);
}

function s190_leaf(int $ts): string
{
    return '<span class="s190-leaf"><small>Th ' . esc_html(s190_time('n', $ts)) . '</small><b>' . esc_html(s190_time('d', $ts)) . '</b></span>';
}

function s190_ui_post(array $p): string
{
    return '<article class="s190-piece"><a href="' . esc_url($p['url']) . '">' . s190_leaf((int) $p['ts']) . '<div><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p></div></a></article>';
}

function s190_page_head(string $title, string $lead = '', string $side = ''): string
{
    $ts = is_singular('post') ? (int) get_post_timestamp() : time();
    if (preg_match('/^(20\d\d)-?(\d\d)-?(\d\d)/', (string) get_query_var('s190_tail'), $at)) {
        $ts = s190_day_ts($at[1] . '-' . $at[2] . '-' . $at[3]);
    }
    return '<header class="s190-sheetpage-head">' . s190_leaf($ts) . '<div>' . s190_crumbs() . '<h1 class="s190-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s190-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s190_tally(array $events): array
{
    $days = array();
    foreach (s190_es_store()['days'] as $day => $n) {
        $days[$day] = array();
    }
    foreach (range(-1, 14) as $i) {
        $days[s190_day($i)] = array();
    }
    $seen = array();
    foreach (array_merge(array_values(s190_es_store()['rows']), $events) as $e) {
        $day = s190_time('Y-m-d', $e['ts']);
        if (isset($days[$day]) && !isset($seen[$e['id']])) {
            $seen[$e['id']] = true;
            $days[$day][$e['game']] = ($days[$day][$e['game']] ?? 0) + 1;
        }
    }
    ksort($days);
    return $days;
}

function s190_heat(int $n, array $steps): string
{
    $level = 0;
    foreach ($steps as $i => $min) {
        $level = $n >= $min ? $i + 1 : $level;
    }
    return S190_HEAT[$level];
}

function s190_month(array $days): string
{
    $first = strtotime(s190_time('j') <= 21 ? s190_time('Y-m-01') : s190_day(-7));
    $start = strtotime('monday this week', $first);
    $html = '';
    for ($i = 0; $i < 35; $i++) {
        $ts = strtotime('+' . $i . ' days', $start);
        $day = gmdate('Y-m-d', $ts);
        $n = array_sum($days[$day] ?? array());
        $label = '<b>' . esc_html(gmdate('j', $ts)) . (gmdate('j', $ts) === '1' || !$i ? '<small>/' . esc_html(gmdate('n', $ts)) . '</small>' : '') . '</b>';
        $class = 's190-cell ' . s190_heat($n, array(1, 15, 35, 60, 90)) . ($day === s190_day() ? ' s190-cell-now' : '');
        $html .= '<li>' . ($n ? '<a class="' . $class . '" href="' . esc_url(s190_view_link(s190_view_key('es-day'), $day)) . '">' . $label . '<span>' . $n . ' <em>trận</em></span></a>' : '<span class="' . $class . (isset($days[$day]) ? '' : ' s190-cell-blank') . '">' . $label . (isset($days[$day]) ? '<span>0 <em>trận</em></span>' : '') . '</span>') . '</li>';
    }
    $head = '';
    foreach (array('T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN') as $name) {
        $head .= '<span>' . $name . '</span>';
    }
    return '<div class="s190-month"><div class="s190-month-head" aria-hidden="true">' . $head . '</div><ol>' . $html . '</ol></div>';
}

function s190_matrix(array $days): string
{
    $days = array_slice($days, -26, null, true);
    $total = array();
    foreach ($days as $row) {
        foreach ($row as $game => $n) {
            $total[$game] = ($total[$game] ?? 0) + $n;
        }
    }
    arsort($total);
    $head = '';
    foreach (array_keys($days) as $day) {
        $head .= '<th scope="col"' . ($day === s190_day() ? ' class="s190-matrix-now"' : '') . '>' . esc_html(gmdate('j', strtotime($day))) . '</th>';
    }
    $body = '';
    foreach ($total as $game => $sum) {
        $cells = '';
        foreach ($days as $day => $row) {
            $n = $row[$game] ?? 0;
            $cells .= '<td><span class="' . s190_heat($n, array(1, 4, 10, 25, 50)) . '">' . ($n ?: '') . '</span></td>';
        }
        $body .= '<tr><th scope="row">' . esc_html(S190_GAMES[$game][1] ?? $game) . '</th>' . $cells . '<td class="s190-matrix-sum">' . $sum . '</td></tr>';
    }
    return '<div class="s190-matrix" tabindex="0" role="region" aria-label="Số trận của từng game theo ngày"><table><thead><tr><th scope="col">Game</th>' . $head . '<th scope="col">Cộng</th></tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s190_top(array $events, int $max): array
{
    $open = array_values(array_filter($events, fn ($e) => in_array($e['state'], array('live', 'ns'), true) && $e['home']['name'] !== 'Chờ xác định' && $e['away']['name'] !== 'Chờ xác định'));
    usort($open, fn ($a, $b) => array($b['hot'], $a['ts']) <=> array($a['hot'], $b['ts']));
    $open = array_slice($open, 0, $max);
    usort($open, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return $open;
}

function s190_agenda(array $events): string
{
    $hours = array();
    foreach ($events as $e) {
        $hours[s190_time('H', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($hours as $hour => $items) {
        $html .= '<li><b>' . esc_html($hour) . 'h</b><div>' . implode('', array_map('s190_ui_event', $items)) . '</div></li>';
    }
    return '<ol class="s190-agenda">' . $html . '</ol>';
}

function s190_week(array $events): string
{
    $names = array('CN', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7');
    $by = s190_event_days($events);
    $html = '';
    foreach (range(1, 7) as $i) {
        $day = s190_day($i);
        $items = $by[$day] ?? array();
        $ts = strtotime($day);
        $html .= '<section class="s190-lane"><h3><a href="' . esc_url(s190_view_link(s190_view_key('es-day'), $day)) . '"><span>' . $names[(int) gmdate('w', $ts)] . '</span><b>' . esc_html(gmdate('j', $ts)) . '</b></a></h3>' . ($items ? implode('', array_map('s190_ui_event', s190_top($items, 4))) . '<p>' . count($items) . ' trận cả ngày</p>' : '<p>Chưa có trận</p>') . '</section>';
    }
    return '<div class="s190-week">' . $html . '</div>';
}
