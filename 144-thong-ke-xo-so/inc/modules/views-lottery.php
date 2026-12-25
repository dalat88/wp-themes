<?php
defined('ABSPATH') || exit;

function s157_region_tabs(string $here): string
{
    $tabs = array();
    foreach (S157_REGIONS as $id => [$name]) {
        $tabs[] = array($name, s157_url('lot-region', array($id)), $id === $here);
    }
    return s157_tabs($tabs, 'Chọn miền');
}

function s157_draw_zone(): bool
{
    $now = (int) s157_time('G') * 60 + (int) s157_time('i');
    return $now >= 930 && $now <= 1130;
}

function s157_view_lot_region(array $args, string $tail): ?array
{
    $region = (string) $args['region'];
    if ($tail !== '' && (!s157_day_ok($tail) || $tail > s157_day() || $tail < s157_day(-365))) {
        return null;
    }
    [$name, $code] = S157_REGIONS[$region];
    $list = $tail !== '' ? s157_lot_day($region, $tail) : s157_lot_history($region, 7);
    if ($tail !== '' && !$list['items']) {
        return $list['state'] === 'error' ? s157_problem($list, '') : array('html' => s157_day_nav(s157_view()['key'], $tail, -8, 0) . s157_state($list, 'Không có kết quả ' . $name . ' cho ngày này.'), 'index' => false);
    }
    $html = '';
    foreach ($list['items'] as $i => $draw) {
        $html .= s157_section($code . ' ' . s157_weekday($draw['day']) . ' ' . s157_time('d/m/Y', s157_day_ts($draw['day'])), $i === 0 ? s157_live('draw', ($draw['state'] !== 'complete' ? '<p class="s157-clue">Đang quay, kết quả hiện dần theo từng giải.</p>' : '') . s157_ui_board($draw), s157_draw_zone(), $draw['day']) : s157_ui_board($draw), $tail === '' ? s157_url('lot-region', array($region, $draw['day'])) : '', 'Trang riêng');
    }
    return array(
        'html' => s157_region_tabs($region) . ($tail === '' ? s157_countdown(s157_region_next($region), 'Kỳ ' . $name . ' kế tiếp') : s157_day_nav(s157_view()['key'], $tail, -8, 0)) . s157_stamp($list) . s157_state($list, 'Nguồn chưa có kết quả ' . $name . '.') . $html,
        'index' => (bool) $list['items'], 'ttl' => s157_draw_zone() ? 20 : 300,
    ) + ($tail !== '' ? array('title' => $code . ' ' . s157_time('d/m/Y', s157_day_ts($tail)) . ', kết quả xổ số ' . $name, 'lead' => s157_weekday($tail) . ', đài ' . implode(', ', array_column($list['items'][0]['boards'], 'name')) . '.') : array());
}

function s157_view_lot_day(array $args, string $tail): ?array
{
    if ($tail !== '' && (!s157_day_ok($tail) || $tail > s157_day() || $tail < s157_day(-365))) {
        return null;
    }
    $html = '';
    $any = false;
    $day = $tail ?: s157_day();
    foreach (array('mn', 'mt', 'mb') as $region) {
        $list = $tail !== '' ? s157_lot_day($region, $tail) : s157_lot_history($region, 1);
        $draw = $list['items'][0] ?? null;
        $any = $any || $draw;
        [$name, $code] = S157_REGIONS[$region];
        $html .= s157_section($code . ($draw ? ' ' . s157_weekday($draw['day']) . ' ' . s157_time('d/m', s157_day_ts($draw['day'])) : ''), $draw ? s157_ui_board($draw) : s157_none($list, 'Chưa có kết quả ' . $name . '.'), s157_url('lot-region', array($region)), 'Các kỳ ' . $name);
    }
    return array('html' => s157_day_nav(s157_view_key('lot-day'), $day, -8, 0) . s157_live('draws', s157_stamp(S157_Feed::get('lottery/live.json')) . $html, $tail === '' && s157_draw_zone()), 'index' => $any, 'ttl' => s157_draw_zone() ? 20 : 300)
        + ($tail !== '' ? array('title' => 'Kết quả xổ số ' . s157_time('d/m/Y', s157_day_ts($tail)), 'lead' => s157_weekday($tail) . ', đủ ba miền.') : array());
}

function s157_view_lot_province(array $args, string $tail): ?array
{
    $places = s157_lot_places();
    if ($tail === '') {
        $html = '';
        foreach ($places as $region => $set) {
            $links = '';
            foreach ($set as $id => $p) {
                $links .= '<a href="' . esc_url(s157_lot_place_url((string) $id)) . '"><b>' . esc_html($p['name']) . '</b><small>' . esc_html(implode(', ', array_map(fn ($n) => $n === 7 ? 'CN' : 'T' . ($n + 1), array_unique($p['days'])))) . '</small></a>';
            }
            $html .= s157_section(S157_REGIONS[$region][0], '<div class="s157-places">' . $links . '</div>');
        }
        return array('html' => $html !== '' ? $html : s157_state(S157_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có danh sách đài.'), 'ttl' => 3600);
    }
    if (!isset(S157_PLACES[$tail])) {
        return null;
    }
    $list = s157_lot_province($tail, 10);
    if (!$list['items']) {
        return $list['state'] === 'error' ? array('title' => s157_place($tail)) + s157_problem($list, '') : null;
    }
    $stats = s157_lot_stats('', 30, $tail);
    $html = '';
    foreach (array_slice($list['items'], 0, 5) as $draw) {
        $html .= s157_section(s157_weekday($draw['day']) . ' ' . s157_time('d/m/Y', s157_day_ts($draw['day'])), s157_ui_board($draw));
    }
    return array('title' => 'Xổ số ' . s157_place($tail), 'lead' => 'Năm kỳ gần nhất và tần suất hai số cuối của đài ' . s157_place($tail) . '.', 'html' => s157_stamp($list) . $html . s157_section('Hai số cuối trong ' . $stats['draws'] . ' kỳ', s157_heat($stats['count'])), 'ttl' => 600);
}

function s157_lot_summary(array $s, string $word = 'lần'): string
{
    $line = fn (array $set, string $unit) => '<ol class="s157-frontrunners">' . implode('', array_map(fn ($n, $k) => '<li><b>' . esc_html((string) $n) . '</b><span>' . $k . ' ' . $unit . '</span></li>', array_keys(array_slice($set, 0, 10, true)), array_slice($set, 0, 10, true))) . '</ol>';
    return '<div class="s157-two">' . '<div>' . s157_section('Về nhiều nhất', $line($s['hot'], $word)) . '</div><div>' . s157_section('Lâu chưa về', $line($s['cold'], 'kỳ')) . '</div></div>';
}

function s157_view_lot_stats(array $args, string $tail): ?array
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
            $set[] = array(S157_REGIONS[$id][0], s157_view_link(s157_view()['key'] ?: s157_view_key('lot-stats'), $slug), $id === $region);
        }
        $tabs = s157_tabs($set, 'Chọn miền');
    } elseif ($tail !== '') {
        return null;
    }
    $many = isset($_GET['ky']) && in_array($_GET['ky'], array('10', '30', '60', '100'), true) ? (int) $_GET['ky'] : 30;
    $s = s157_lot_stats($region, $many);
    if (!$s['draws']) {
        return array('html' => $tabs . s157_state($s, 'Chưa có kỳ nào để thống kê.'), 'index' => false);
    }
    $pick = '<form class="s157-chosen" method="get"><label>Số kỳ <select name="ky">' . implode('', array_map(fn ($n) => '<option value="' . $n . '"' . ($n === $many ? ' selected' : '') . '>' . $n . ' kỳ</option>', array(10, 30, 60, 100))) . '</select></label><button type="submit" class="s157-button">Xem</button></form>';
    $tops = array();
    foreach (array_slice($s['tops'], 0, 20) as $t) {
        $tops[] = array(s157_time('d/m/Y', s157_day_ts($t['day'])), esc_html($t['name']), '<b>' . esc_html($t['number']) . '</b>', esc_html($t['tail']));
    }
    return array(
        'html' => $tabs . $pick . '<p class="s157-clue">' . S157_REGIONS[$region][0] . ', ' . $s['draws'] . ' kỳ từ ' . s157_time('d/m/Y', s157_day_ts($s['from'])) . ' tới ' . s157_time('d/m/Y', s157_day_ts($s['to'])) . '. Tần suất quá khứ không làm thay đổi khả năng về ở kỳ sau.</p>' . s157_lot_summary($s) . s157_section('Tần suất 00 đến 99', s157_heat($s['count'])) . s157_section('Giải đặc biệt các kỳ', s157_table(array('Ngày', 'Đài', 'Giải đặc biệt', 'Hai số cuối'), $tops)),
        'ttl' => 900,
    ) + ($tail !== '' ? array('title' => get_the_title() . ' ' . S157_REGIONS[$region][0]) : array());
}

function s157_view_vl_stats(array $args, string $tail): ?array
{
    $games = isset($args['game']) ? array((string) $args['game']) : array_keys(S157_VIETLOTT);
    $game = $tail === '' ? $games[0] : (string) (array_combine(array_map('s157_game_slug', $games), $games)[$tail] ?? '');
    if ($game === '' || (isset($args['game']) && $tail !== '')) {
        return null;
    }
    $many = isset($_GET['ky']) && in_array($_GET['ky'], array('30', '60', '100', '200'), true) ? (int) $_GET['ky'] : 60;
    $s = s157_vl_stats($game, $many);
    $tabs = array();
    foreach (count($games) > 1 ? $games : array() as $i => $g) {
        $tabs[] = array(S157_VIETLOTT[$g][0], s157_view_link(s157_view()['key'], $i === 0 ? '' : s157_game_slug($g)), $g === $game);
    }
    $name = S157_VIETLOTT[$game][0];
    if (!$s['draws']) {
        return array('html' => s157_tabs($tabs, 'Chọn loại vé') . s157_state($s, 'Chưa có kỳ nào để thống kê.'), 'index' => false);
    }
    $pick = '<form class="s157-chosen" method="get"><label>Số kỳ <select name="ky">' . implode('', array_map(fn ($n) => '<option value="' . $n . '"' . ($n === $many ? ' selected' : '') . '>' . $n . ' kỳ</option>', array(30, 60, 100, 200))) . '</select></label><button type="submit" class="s157-button">Xem</button></form>';
    return array('html' => s157_tabs($tabs, 'Chọn loại vé') . $pick . '<p class="s157-clue">' . $name . ', ' . $s['draws'] . ' kỳ từ ' . s157_time('d/m/Y', s157_day_ts($s['from'])) . ' tới ' . s157_time('d/m/Y', s157_day_ts($s['to'])) . '. Mỗi kỳ là một lần quay độc lập, số lâu chưa về không dễ về hơn.</p>' . s157_lot_summary($s) . s157_section(S157_VIETLOTT[$game][2] ? 'Tần suất từng số' : 'Tần suất từng chữ số', s157_heat($s['count'])), 'ttl' => 900)
        + ($tail !== '' ? array('title' => 'Thống kê ' . $name) : array());
}

function s157_game_slug(string $game): string
{
    return array('power655' => 'power-6-55', 'mega645' => 'mega-6-45', 'lotto535' => 'lotto-5-35', 'max3d' => 'max-3d', 'max3dpro' => 'max-3d-pro', 'keno' => 'keno', 'bingo18' => 'bingo18')[$game];
}
