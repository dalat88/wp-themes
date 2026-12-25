<?php
defined('ABSPATH') || exit;

function s168_region_tabs(string $here): string
{
    $tabs = array();
    foreach (S168_REGIONS as $id => [$name]) {
        $tabs[] = array($name, s168_url('lot-region', array($id)), $id === $here);
    }
    return s168_tabs($tabs, 'Chọn miền');
}

function s168_draw_zone(): bool
{
    $now = (int) s168_time('G') * 60 + (int) s168_time('i');
    return $now >= 930 && $now <= 1130;
}

function s168_view_lot_region(array $args, string $tail): ?array
{
    $region = (string) $args['region'];
    if ($tail !== '' && (!s168_day_ok($tail) || $tail > s168_day() || $tail < s168_day(-365))) {
        return null;
    }
    [$name, $code] = S168_REGIONS[$region];
    $list = $tail !== '' ? s168_lot_day($region, $tail) : s168_lot_history($region, 7);
    if ($tail !== '' && !$list['items']) {
        return $list['state'] === 'error' ? s168_problem($list, '') : array('html' => s168_day_nav(s168_view()['key'], $tail, -8, 0) . s168_state($list, 'Không có kết quả ' . $name . ' cho ngày này.'), 'index' => false);
    }
    $html = '';
    foreach ($list['items'] as $i => $draw) {
        $html .= s168_section($code . ' ' . s168_weekday($draw['day']) . ' ' . s168_time('d/m/Y', s168_day_ts($draw['day'])), $i === 0 ? s168_live('draw', ($draw['state'] !== 'complete' ? '<p class="s168-pointer">Đang quay, kết quả hiện dần theo từng giải.</p>' : '') . s168_ui_board($draw), s168_draw_zone(), $draw['day']) : s168_ui_board($draw), $tail === '' ? s168_url('lot-region', array($region, $draw['day'])) : '', 'Trang riêng');
    }
    return array(
        'html' => s168_region_tabs($region) . ($tail === '' ? s168_countdown(s168_region_next($region), 'Kỳ ' . $name . ' kế tiếp') : s168_day_nav(s168_view()['key'], $tail, -8, 0)) . s168_stamp($list) . s168_state($list, 'Nguồn chưa có kết quả ' . $name . '.') . $html,
        'index' => (bool) $list['items'], 'ttl' => s168_draw_zone() ? 20 : 300,
    ) + ($tail !== '' ? array('title' => $code . ' ' . s168_time('d/m/Y', s168_day_ts($tail)) . ', kết quả xổ số ' . $name, 'lead' => s168_weekday($tail) . ', đài ' . implode(', ', array_column($list['items'][0]['boards'], 'name')) . '.') : array());
}

function s168_view_lot_day(array $args, string $tail): ?array
{
    if ($tail !== '' && (!s168_day_ok($tail) || $tail > s168_day() || $tail < s168_day(-365))) {
        return null;
    }
    $html = '';
    $any = false;
    $day = $tail ?: s168_day();
    foreach (array('mn', 'mt', 'mb') as $region) {
        $list = $tail !== '' ? s168_lot_day($region, $tail) : s168_lot_history($region, 1);
        $draw = $list['items'][0] ?? null;
        $any = $any || $draw;
        [$name, $code] = S168_REGIONS[$region];
        $html .= s168_section($code . ($draw ? ' ' . s168_weekday($draw['day']) . ' ' . s168_time('d/m', s168_day_ts($draw['day'])) : ''), $draw ? s168_ui_board($draw) : s168_none($list, 'Chưa có kết quả ' . $name . '.'), s168_url('lot-region', array($region)), 'Các kỳ ' . $name);
    }
    return array('html' => s168_day_nav(s168_view_key('lot-day'), $day, -8, 0) . s168_live('draws', s168_stamp(S168_Feed::get('lottery/live.json')) . $html, $tail === '' && s168_draw_zone()), 'index' => $any, 'ttl' => s168_draw_zone() ? 20 : 300)
        + ($tail !== '' ? array('title' => 'Kết quả xổ số ' . s168_time('d/m/Y', s168_day_ts($tail)), 'lead' => s168_weekday($tail) . ', đủ ba miền.') : array());
}

function s168_view_lot_province(array $args, string $tail): ?array
{
    $places = s168_lot_places();
    if ($tail === '') {
        $html = '';
        foreach ($places as $region => $set) {
            $links = '';
            foreach ($set as $id => $p) {
                $links .= '<a href="' . esc_url(s168_lot_place_url((string) $id)) . '"><b>' . esc_html($p['name']) . '</b><small>' . esc_html(implode(', ', array_map(fn ($n) => $n === 7 ? 'CN' : 'T' . ($n + 1), array_unique($p['days'])))) . '</small></a>';
            }
            $html .= s168_section(S168_REGIONS[$region][0], '<div class="s168-places">' . $links . '</div>');
        }
        return array('html' => $html !== '' ? $html : s168_state(S168_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có danh sách đài.'), 'ttl' => 3600);
    }
    if (!isset(S168_PLACES[$tail])) {
        return null;
    }
    $list = s168_lot_province($tail, 10);
    if (!$list['items']) {
        return $list['state'] === 'error' ? array('title' => s168_place($tail)) + s168_problem($list, '') : null;
    }
    $stats = s168_lot_stats('', 30, $tail);
    $html = '';
    foreach (array_slice($list['items'], 0, 5) as $draw) {
        $html .= s168_section(s168_weekday($draw['day']) . ' ' . s168_time('d/m/Y', s168_day_ts($draw['day'])), s168_ui_board($draw));
    }
    return array('title' => 'Xổ số ' . s168_place($tail), 'lead' => 'Năm kỳ gần nhất và tần suất hai số cuối của đài ' . s168_place($tail) . '.', 'html' => s168_stamp($list) . $html . s168_section('Hai số cuối trong ' . $stats['draws'] . ' kỳ', s168_heat($stats['count'])), 'ttl' => 600);
}

function s168_next_draws(array $games): string
{
    $cards = array();
    foreach (array_keys(S168_REGIONS) as $region) {
        $cards[] = array(s168_region_next($region), S168_REGIONS[$region][0], s168_url('lot-region', array($region)));
    }
    foreach ($games as $game) {
        $cards[] = array(s168_vl($game, 1)['next'], S168_VIETLOTT[$game][0], s168_url('vl-game', array($game)));
    }
    $cards = array_filter($cards, fn ($c) => $c[0] > 0);
    usort($cards, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($cards as [$ts, $name, $url]) {
        $text = '<b>' . esc_html($name) . '</b><time datetime="' . esc_attr(s168_time('c', $ts)) . '">' . s168_time('H:i', $ts) . '</time><small>' . esc_html(s168_day_label(s168_time('Y-m-d', $ts))) . '</small>';
        $html .= '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . $text . '</a>' : '<span>' . $text . '</span>') . '</li>';
    }
    return '<ol class="s168-upcomings">' . $html . '</ol>';
}

function s168_view_lot_schedule(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $rows = array();
    $day = array(1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN');
    foreach (array_keys(S168_VIETLOTT) as $game) {
        $p = s168_vl($game, 1)['plan'];
        $name = esc_html(S168_VIETLOTT[$game][0]);
        $url = s168_url('vl-game', array($game));
        $rows[] = array($url !== '' ? '<a href="' . esc_url($url) . '">' . $name . '</a>' : $name, !empty($p['weekdays']) ? (count($p['weekdays']) === 7 ? 'Hằng ngày' : implode(', ', array_map(fn ($n) => $day[(int) $n] ?? '', $p['weekdays']))) : 'Hằng ngày', !empty($p['times']) ? esc_html(implode(', ', $p['times'])) : (!empty($p['first']) ? esc_html($p['first'] . ' tới ' . $p['last'] . ', mỗi ' . $p['every_minutes'] . ' phút') : '–'));
    }
    $week = s168_calendar_table();
    return array('html' => s168_section('Kỳ quay sắp tới', s168_next_draws(array_keys(S168_VIETLOTT))) . s168_section('Xổ số kiến thiết trong tuần', $week !== '' ? $week . '<p class="s168-pointer">Lịch suy ra từ các đài đã quay trong 14 ngày gần nhất. Công ty phát hành có thể đổi lịch vào dịp lễ.</p>' : s168_state(S168_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có dữ liệu để lập lịch.')) . s168_section('Vietlott', s168_table(array('Loại vé', 'Ngày quay', 'Giờ quay'), $rows)), 'ttl' => 300);
}

function s168_view_vl_list(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    S168_Feed::many(array_map(fn ($g) => "lottery/vietlott/$g.json", array_keys(S168_VIETLOTT)));
    foreach (array_keys(S168_VIETLOTT) as $game) {
        $list = s168_vl($game, 1);
        $html .= s168_section(S168_VIETLOTT[$game][0], $list['items'] ? s168_ui_draw($game, $list['items'][0]) : s168_state($list, 'Nguồn chưa có kết quả.'), s168_url('vl-game', array($game)), 'Các kỳ');
    }
    return array('html' => s168_live('vietlott', $html), 'ttl' => 60);
}
