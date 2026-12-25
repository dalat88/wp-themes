<?php
defined('ABSPATH') || exit;

function s201_view_odds(array $args, string $tail): ?array
{
    $day = s201_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s201_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s201_view()['key'] ?: s201_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s201_day_nav($key, $day, 0, 4) . s201_live('odds', s201_stamp($list) . s201_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s201_small_first(S201_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s201-guideline">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s201_small_first(S201_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s201_day(), $day) . s201_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s201_weekday($day) . ' ' . s201_time('d/m/Y', s201_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s201_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s201_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s201_od_join($e);
    $sheet = s201_od_sheet($pre);
    return ($run ? s201_section('Giá trong trận', s201_od_live_card($run)) : '')
        . s201_section('Giá trước trận', $sheet === '' ? '' : s201_od_formats() . $sheet . ($pre['priced'] ? '<p class="s201-guideline">Giá đọc lúc ' . s201_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s201_section('Xác suất đổi theo giờ', s201_od_chart($pre))
        . s201_section('Các mốc chấp gần nhất', s201_od_ladder($pre, 'ah')) . s201_section('Các mốc tài xỉu gần nhất', s201_od_ladder($pre, 'ou'))
        . s201_section('Giá theo từng nguồn', s201_od_sources($pre)) . s201_section('Ma trận tỷ số', s201_od_matrix($pre));
}
