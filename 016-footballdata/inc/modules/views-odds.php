<?php
defined('ABSPATH') || exit;

function s290_view_odds(array $args, string $tail): ?array
{
    $day = s290_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s290_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s290_view()['key'] ?: s290_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s290_day_nav($key, $day, 0, 4) . s290_live('odds', s290_stamp($list) . s290_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s290_small_first(S290_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s290-pointer">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s290_small_first(S290_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s290_day(), $day) . s290_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s290_weekday($day) . ' ' . s290_time('d/m/Y', s290_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s290_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s290_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s290_od_join($e);
    $sheet = s290_od_sheet($pre);
    return ($run ? s290_section('Giá trong trận', s290_od_live_card($run)) : '')
        . s290_section('Giá trước trận', $sheet === '' ? '' : s290_od_formats() . $sheet . ($pre['priced'] ? '<p class="s290-pointer">Giá đọc lúc ' . s290_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s290_section('Xác suất đổi theo giờ', s290_od_chart($pre))
        . s290_section('Các mốc chấp gần nhất', s290_od_ladder($pre, 'ah')) . s290_section('Các mốc tài xỉu gần nhất', s290_od_ladder($pre, 'ou'))
        . s290_section('Giá theo từng nguồn', s290_od_sources($pre)) . s290_section('Ma trận tỷ số', s290_od_matrix($pre));
}
