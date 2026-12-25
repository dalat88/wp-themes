<?php
defined('ABSPATH') || exit;

function s228_view_odds(array $args, string $tail): ?array
{
    $day = s228_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s228_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s228_view()['key'] ?: s228_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s228_day_nav($key, $day, 0, 4) . s228_live('odds', s228_stamp($list) . s228_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s228_small_first(S228_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s228-pointer">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s228_small_first(S228_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s228_day(), $day) . s228_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s228_weekday($day) . ' ' . s228_time('d/m/Y', s228_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s228_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s228_od_live();
    $next = s228_od_next(12, 8);
    $html = $live['items'] ? '<div class="s228-prices-tools">' . s228_od_formats() . '</div><div class="s228-runs">' . implode('', array_map('s228_od_live_card', $live['items'])) . '</div>' : s228_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s228_live('run', s228_stamp($live) . $html) . s228_section('Giá trước trận của các trận sắp đá', $next['items'] ? s228_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s228_url('odds'), 'Cả ngày') . s228_od_note(), 'ttl' => 20);
}

function s228_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s228_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s228_od_join($e);
    $sheet = s228_od_sheet($pre);
    return ($run ? s228_section('Giá trong trận', s228_od_live_card($run)) : '')
        . s228_section('Giá trước trận', $sheet === '' ? '' : s228_od_formats() . $sheet . ($pre['priced'] ? '<p class="s228-pointer">Giá đọc lúc ' . s228_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s228_section('Xác suất đổi theo giờ', s228_od_chart($pre))
        . s228_section('Các mốc chấp gần nhất', s228_od_ladder($pre, 'ah')) . s228_section('Các mốc tài xỉu gần nhất', s228_od_ladder($pre, 'ou'))
        . s228_section('Giá theo từng nguồn', s228_od_sources($pre)) . s228_section('Ma trận tỷ số', s228_od_matrix($pre));
}
