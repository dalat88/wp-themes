<?php
defined('ABSPATH') || exit;

function s107_glyph(): string
{
    return '<svg class="s107-pict" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M4 11 12 4l8 7v7.500a1.500 1.500 0 0 1-1.500 1.500h-13A1.500 1.500 0 0 1 4 18.500zM9.500 20v-5.500h5V20"/></svg>';
}

function s107_ui_event(array $e): string
{
    $name = fn (array $t) => '<span' . ($t['win'] ? ' class="s107-chat-won"' : '') . '>' . esc_html($t['name']) . '</span>';
    $open = $e['home']['score'] !== '';
    return s107_event_open($e, 's107-chat') . '<span class="s107-chat-pair">' . s107_logo($e['home'], 30) . s107_logo($e['away'], 30) . '</span><span class="s107-chat-names">' . $name($e['home']) . $name($e['away']) . '</span>'
        . '<span class="s107-chat-end"><b>' . esc_html($open ? s107_event_score($e) : s107_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'ns' ? s107_time('d/m', $e['ts']) : str_replace('Nghỉ giữa hiệp', 'Nghỉ', $e['label'])) . '</small></span>' . s107_event_close($e);
}

function s107_ui_post(array $p): string
{
    $days = (int) floor((time() - $p['ts']) / DAY_IN_SECONDS);
    return '<article class="s107-remark"><a href="' . esc_url($p['url']) . '"><p><b>' . esc_html($p['cat']) . '</b><time datetime="' . esc_attr(s107_time('c', $p['ts'])) . '">' . esc_html($days < 1 ? 'Hôm nay' : ($days < 7 ? $days . ' ngày' : s107_time('d/m', $p['ts']))) . '</time></p><h3>' . esc_html($p['title']) . '</h3></a></article>';
}

function s107_swipe(array $events): string
{
    $html = '';
    foreach ($events as $e) {
        $side = fn (array $t) => '<span class="s107-box-team">' . s107_logo($t, 56) . '<span>' . esc_html($t['name']) . '</span></span>';
        $html .= '<li>' . s107_event_open($e, 's107-box') . '<span class="s107-box-league">' . esc_html($e['league']['name']) . '</span><span class="s107-box-row">' . $side($e['home']) . '<span class="s107-box-mid"><b>' . esc_html($e['home']['score'] !== '' ? s107_event_score($e) : s107_time('H:i', $e['ts'])) . '</b><span>' . esc_html($e['state'] === 'ns' ? s107_time('d/m', $e['ts']) : $e['label']) . '</span></span>' . $side($e['away']) . '</span>' . s107_event_close($e) . '</li>';
    }
    return '<div class="s107-swipe"><ul data-cards>' . $html . '</ul><p><button type="button" data-swipe="-1" aria-label="Thẻ trước">' . s107_icon('left', 20) . '</button><span>Vuốt để xem ' . count($events) . ' trận</span><button type="button" data-swipe="1" aria-label="Thẻ sau">' . s107_icon('right', 20) . '</button></p></div>';
}

function s107_stories(array $leagues, array $events): string
{
    $busy = array();
    foreach ($events as $e) {
        $busy[$e['league']['id']] = ($busy[$e['league']['id']] ?? 0) + 1;
    }
    usort($leagues, fn ($a, $b) => isset($busy[$b['id']]) <=> isset($busy[$a['id']]));
    $html = '';
    foreach ($leagues as $l) {
        $n = $busy[$l['id']] ?? 0;
        $html .= '<li><a' . ($n ? ' class="s107-chronicle-on"' : '') . ' href="' . esc_url($l['url']) . '"><span>' . s107_league_mark($l) . ($n ? '<b>' . $n . '</b>' : '') . '</span>' . esc_html($l['name']) . '</a></li>';
    }
    return '<ul class="s107-stories" aria-label="Các giải chính">' . $html . '</ul>';
}

function s107_apps(): string
{
    $html = '';
    foreach (array('results' => array('shield', 'Đã xong'), 'leagues' => array('cup', 'Giải'), 'scorers' => array('ball', 'Ghi bàn'), 'form' => array('chart', 'Phong độ')) as $view => [$icon, $name]) {
        $html .= '<li><a href="' . esc_url(s107_url($view)) . '"><span class="s107-app s107-app-' . $view . '">' . s107_icon($icon, 30) . '</span>' . esc_html($name) . '</a></li>';
    }
    return '<ul class="s107-apps">' . $html . '</ul>';
}

function s107_inbox(array $events): string
{
    $html = '';
    foreach (array_slice(s107_event_groups($events), 0, 6) as $group) {
        $rest = count($group['items']) - 3;
        $html .= '<section class="s107-grouping">' . s107_group_head($group) . '<div class="s107-grouping-list">' . implode('', array_map('s107_ui_event', array_slice($group['items'], 0, 3))) . '</div>' . ($rest > 0 && $group['league']['url'] !== '' ? '<a class="s107-inbox-rest" href="' . esc_url($group['league']['url']) . '">Còn ' . $rest . ' trận của giải</a>' : '') . '</section>';
    }
    return $html;
}

function s107_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s107-rod">' . s107_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}
