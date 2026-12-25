<?php
defined('ABSPATH') || exit;

function s211_view_odds(array $args, string $tail): ?array
{
    $day = s211_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s211_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s211_view()['key'] ?: s211_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s211_day_nav($key, $day, 0, 4) . s211_live('odds', s211_stamp($list) . s211_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s211_small_first(S211_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s211-pointer">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s211_small_first(S211_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s211_day(), $day) . s211_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s211_weekday($day) . ' ' . s211_time('d/m/Y', s211_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s211_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s211_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s211_od_join($e);
    $sheet = s211_od_sheet($pre);
    return ($run ? s211_section('Giá trong trận', s211_od_live_card($run)) : '')
        . s211_section('Giá trước trận', $sheet === '' ? '' : s211_od_formats() . $sheet . ($pre['priced'] ? '<p class="s211-pointer">Giá đọc lúc ' . s211_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s211_section('Xác suất đổi theo giờ', s211_od_chart($pre))
        . s211_section('Các mốc chấp gần nhất', s211_od_ladder($pre, 'ah')) . s211_section('Các mốc tài xỉu gần nhất', s211_od_ladder($pre, 'ou'))
        . s211_section('Giá theo từng nguồn', s211_od_sources($pre)) . s211_section('Ma trận tỷ số', s211_od_matrix($pre));
}
