<?php
defined('ABSPATH') || exit;

function s217_view_odds(array $args, string $tail): ?array
{
    $day = s217_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s217_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s217_view()['key'] ?: s217_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s217_day_nav($key, $day, 0, 4) . s217_live('odds', s217_stamp($list) . s217_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s217_small_first(S217_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s217-pointer">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s217_small_first(S217_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s217_day(), $day) . s217_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s217_weekday($day) . ' ' . s217_time('d/m/Y', s217_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s217_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s217_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s217_od_join($e);
    $sheet = s217_od_sheet($pre);
    return ($run ? s217_section('Giá trong trận', s217_od_live_card($run)) : '')
        . s217_section('Giá trước trận', $sheet === '' ? '' : s217_od_formats() . $sheet . ($pre['priced'] ? '<p class="s217-pointer">Giá đọc lúc ' . s217_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s217_section('Xác suất đổi theo giờ', s217_od_chart($pre))
        . s217_section('Các mốc chấp gần nhất', s217_od_ladder($pre, 'ah')) . s217_section('Các mốc tài xỉu gần nhất', s217_od_ladder($pre, 'ou'))
        . s217_section('Giá theo từng nguồn', s217_od_sources($pre)) . s217_section('Ma trận tỷ số', s217_od_matrix($pre));
}
