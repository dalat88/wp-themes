<?php
defined('ABSPATH') || exit;

function s159_region_tabs(string $here): string
{
    $tabs = array();
    foreach (S159_REGIONS as $id => [$name]) {
        $tabs[] = array($name, s159_url('lot-region', array($id)), $id === $here);
    }
    return s159_tabs($tabs, 'Chọn miền');
}

function s159_draw_zone(): bool
{
    $now = (int) s159_time('G') * 60 + (int) s159_time('i');
    return $now >= 930 && $now <= 1130;
}

function s159_view_lot_region(array $args, string $tail): ?array
{
    $region = (string) $args['region'];
    if ($tail !== '' && (!s159_day_ok($tail) || $tail > s159_day() || $tail < s159_day(-365))) {
        return null;
    }
    [$name, $code] = S159_REGIONS[$region];
    $list = $tail !== '' ? s159_lot_day($region, $tail) : s159_lot_history($region, 7);
    if ($tail !== '' && !$list['items']) {
        return $list['state'] === 'error' ? s159_problem($list, '') : array('html' => s159_day_nav(s159_view()['key'], $tail, -8, 0) . s159_state($list, 'Không có kết quả ' . $name . ' cho ngày này.'), 'index' => false);
    }
    $html = '';
    foreach ($list['items'] as $i => $draw) {
        $html .= s159_section($code . ' ' . s159_weekday($draw['day']) . ' ' . s159_time('d/m/Y', s159_day_ts($draw['day'])), $i === 0 ? s159_live('draw', ($draw['state'] !== 'complete' ? '<p class="s159-helpline">Đang quay, kết quả hiện dần theo từng giải.</p>' : '') . s159_ui_board($draw), s159_draw_zone(), $draw['day']) : s159_ui_board($draw), $tail === '' ? s159_url('lot-region', array($region, $draw['day'])) : '', 'Trang riêng');
    }
    return array(
        'html' => s159_region_tabs($region) . ($tail === '' ? s159_countdown(s159_region_next($region), 'Kỳ ' . $name . ' kế tiếp') : s159_day_nav(s159_view()['key'], $tail, -8, 0)) . s159_stamp($list) . s159_state($list, 'Nguồn chưa có kết quả ' . $name . '.') . $html,
        'index' => (bool) $list['items'], 'ttl' => s159_draw_zone() ? 20 : 300,
    ) + ($tail !== '' ? array('title' => $code . ' ' . s159_time('d/m/Y', s159_day_ts($tail)) . ', kết quả xổ số ' . $name, 'lead' => s159_weekday($tail) . ', đài ' . implode(', ', array_column($list['items'][0]['boards'], 'name')) . '.') : array());
}

function s159_view_lot_day(array $args, string $tail): ?array
{
    if ($tail !== '' && (!s159_day_ok($tail) || $tail > s159_day() || $tail < s159_day(-365))) {
        return null;
    }
    $html = '';
    $any = false;
    $day = $tail ?: s159_day();
    foreach (array('mn', 'mt', 'mb') as $region) {
        $list = $tail !== '' ? s159_lot_day($region, $tail) : s159_lot_history($region, 1);
        $draw = $list['items'][0] ?? null;
        $any = $any || $draw;
        [$name, $code] = S159_REGIONS[$region];
        $html .= s159_section($code . ($draw ? ' ' . s159_weekday($draw['day']) . ' ' . s159_time('d/m', s159_day_ts($draw['day'])) : ''), $draw ? s159_ui_board($draw) : s159_none($list, 'Chưa có kết quả ' . $name . '.'), s159_url('lot-region', array($region)), 'Các kỳ ' . $name);
    }
    return array('html' => s159_day_nav(s159_view_key('lot-day'), $day, -8, 0) . s159_live('draws', s159_stamp(S159_Feed::get('lottery/live.json')) . $html, $tail === '' && s159_draw_zone()), 'index' => $any, 'ttl' => s159_draw_zone() ? 20 : 300)
        + ($tail !== '' ? array('title' => 'Kết quả xổ số ' . s159_time('d/m/Y', s159_day_ts($tail)), 'lead' => s159_weekday($tail) . ', đủ ba miền.') : array());
}

function s159_view_lot_province(array $args, string $tail): ?array
{
    $places = s159_lot_places();
    if ($tail === '') {
        $html = '';
        foreach ($places as $region => $set) {
            $links = '';
            foreach ($set as $id => $p) {
                $links .= '<a href="' . esc_url(s159_lot_place_url((string) $id)) . '"><b>' . esc_html($p['name']) . '</b><small>' . esc_html(implode(', ', array_map(fn ($n) => $n === 7 ? 'CN' : 'T' . ($n + 1), array_unique($p['days'])))) . '</small></a>';
            }
            $html .= s159_section(S159_REGIONS[$region][0], '<div class="s159-places">' . $links . '</div>');
        }
        return array('html' => $html !== '' ? $html : s159_state(S159_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có danh sách đài.'), 'ttl' => 3600);
    }
    if (!isset(S159_PLACES[$tail])) {
        return null;
    }
    $list = s159_lot_province($tail, 10);
    if (!$list['items']) {
        return $list['state'] === 'error' ? array('title' => s159_place($tail)) + s159_problem($list, '') : null;
    }
    $stats = s159_lot_stats('', 30, $tail);
    $html = '';
    foreach (array_slice($list['items'], 0, 5) as $draw) {
        $html .= s159_section(s159_weekday($draw['day']) . ' ' . s159_time('d/m/Y', s159_day_ts($draw['day'])), s159_ui_board($draw));
    }
    return array('title' => 'Xổ số ' . s159_place($tail), 'lead' => 'Năm kỳ gần nhất và tần suất hai số cuối của đài ' . s159_place($tail) . '.', 'html' => s159_stamp($list) . $html . s159_section('Hai số cuối trong ' . $stats['draws'] . ' kỳ', s159_heat($stats['count'])), 'ttl' => 600);
}

function s159_lot_summary(array $s, string $word = 'lần'): string
{
    $line = fn (array $set, string $unit) => '<ol class="s159-scorers">' . implode('', array_map(fn ($n, $k) => '<li><b>' . esc_html((string) $n) . '</b><span>' . $k . ' ' . $unit . '</span></li>', array_keys(array_slice($set, 0, 10, true)), array_slice($set, 0, 10, true))) . '</ol>';
    return '<div class="s159-two">' . '<div>' . s159_section('Về nhiều nhất', $line($s['hot'], $word)) . '</div><div>' . s159_section('Lâu chưa về', $line($s['cold'], 'kỳ')) . '</div></div>';
}

function s159_view_lot_stats(array $args, string $tail): ?array
{
    $region = (string) ($args['region'] ?? '');
    $tabs = '';
    if ($region === '') {
        $region = $tail === '' ? 'mb' : (array('mien-bac' => 'mb', 'mien-trung' => 'mt', 'mien-nam' => 'mn')[$tail] ?? '');
        if ($region === '') {
            return null;
        }
        $set = array();
        foreach (array('mb' => '', 'mt' => 'mien-trung', 'mn' => 'mien-nam') as $id => $slug) {
            $set[] = array(S159_REGIONS[$id][0], s159_view_link(s159_view()['key'] ?: s159_view_key('lot-stats'), $slug), $id === $region);
        }
        $tabs = s159_tabs($set, 'Chọn miền');
    } elseif ($tail !== '') {
        return null;
    }
    $many = isset($_GET['ky']) && in_array($_GET['ky'], array('10', '30', '60', '100'), true) ? (int) $_GET['ky'] : 30;
    $s = s159_lot_stats($region, $many);
    if (!$s['draws']) {
        return array('html' => $tabs . s159_state($s, 'Chưa có kỳ nào để thống kê.'), 'index' => false);
    }
    $pick = '<form class="s159-picked" method="get"><label>Số kỳ <select name="ky">' . implode('', array_map(fn ($n) => '<option value="' . $n . '"' . ($n === $many ? ' selected' : '') . '>' . $n . ' kỳ</option>', array(10, 30, 60, 100))) . '</select></label><button type="submit" class="s159-button">Xem</button></form>';
    $tops = array();
    foreach (array_slice($s['tops'], 0, 20) as $t) {
        $tops[] = array(s159_time('d/m/Y', s159_day_ts($t['day'])), esc_html($t['name']), '<b>' . esc_html($t['number']) . '</b>', esc_html($t['tail']));
    }
    return array(
        'html' => $tabs . $pick . '<p class="s159-helpline">' . S159_REGIONS[$region][0] . ', ' . $s['draws'] . ' kỳ từ ' . s159_time('d/m/Y', s159_day_ts($s['from'])) . ' tới ' . s159_time('d/m/Y', s159_day_ts($s['to'])) . '. Tần suất quá khứ không làm thay đổi khả năng về ở kỳ sau.</p>' . s159_lot_summary($s) . s159_section('Tần suất 00 đến 99', s159_heat($s['count'])) . s159_section('Giải đặc biệt các kỳ', s159_table(array('Ngày', 'Đài', 'Giải đặc biệt', 'Hai số cuối'), $tops)),
        'ttl' => 900,
    ) + ($tail !== '' ? array('title' => get_the_title() . ' ' . S159_REGIONS[$region][0]) : array());
}

function s159_calendar_table(): string
{
    $rows = array();
    foreach (s159_lot_calendar() as $n => $set) {
        $row = array($n === 7 ? 'Chủ Nhật' : 'Thứ ' . array(2 => 'Hai', 3 => 'Ba', 4 => 'Tư', 5 => 'Năm', 6 => 'Sáu', 7 => 'Bảy')[$n + 1]);
        foreach (array('mn', 'mt', 'mb') as $region) {
            $row[] = implode(', ', array_map(fn ($id, $name) => s159_lot_place_link((string) $id, esc_html($name)), array_keys($set[$region] ?? array()), $set[$region] ?? array())) ?: '–';
        }
        $rows[] = $row;
    }
    return $rows ? s159_table(array('Thứ', 'Miền Nam 16:15', 'Miền Trung 17:15', 'Miền Bắc 18:15'), $rows, 's159-week') : '';
}

function s159_next_draws(array $games): string
{
    $cards = array();
    foreach (array_keys(S159_REGIONS) as $region) {
        $cards[] = array(s159_region_next($region), S159_REGIONS[$region][0], s159_url('lot-region', array($region)));
    }
    foreach ($games as $game) {
        $cards[] = array(s159_vl($game, 1)['next'], S159_VIETLOTT[$game][0], s159_url('vl-game', array($game)));
    }
    $cards = array_filter($cards, fn ($c) => $c[0] > 0);
    usort($cards, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($cards as [$ts, $name, $url]) {
        $text = '<b>' . esc_html($name) . '</b><time datetime="' . esc_attr(s159_time('c', $ts)) . '">' . s159_time('H:i', $ts) . '</time><small>' . esc_html(s159_day_label(s159_time('Y-m-d', $ts))) . '</small>';
        $html .= '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . $text . '</a>' : '<span>' . $text . '</span>') . '</li>';
    }
    return '<ol class="s159-laterset">' . $html . '</ol>';
}

function s159_view_lot_schedule(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $rows = array();
    $day = array(1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN');
    foreach (array_keys(S159_VIETLOTT) as $game) {
        $p = s159_vl($game, 1)['plan'];
        $name = esc_html(S159_VIETLOTT[$game][0]);
        $url = s159_url('vl-game', array($game));
        $rows[] = array($url !== '' ? '<a href="' . esc_url($url) . '">' . $name . '</a>' : $name, !empty($p['weekdays']) ? (count($p['weekdays']) === 7 ? 'Hằng ngày' : implode(', ', array_map(fn ($n) => $day[(int) $n] ?? '', $p['weekdays']))) : 'Hằng ngày', !empty($p['times']) ? esc_html(implode(', ', $p['times'])) : (!empty($p['first']) ? esc_html($p['first'] . ' tới ' . $p['last'] . ', mỗi ' . $p['every_minutes'] . ' phút') : '–'));
    }
    $week = s159_calendar_table();
    return array('html' => s159_section('Kỳ quay sắp tới', s159_next_draws(array_keys(S159_VIETLOTT))) . s159_section('Xổ số kiến thiết trong tuần', $week !== '' ? $week . '<p class="s159-helpline">Lịch suy ra từ các đài đã quay trong 14 ngày gần nhất. Công ty phát hành có thể đổi lịch vào dịp lễ.</p>' : s159_state(S159_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có dữ liệu để lập lịch.')) . s159_section('Vietlott', s159_table(array('Loại vé', 'Ngày quay', 'Giờ quay'), $rows)), 'ttl' => 300);
}
