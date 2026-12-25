<?php
defined('ABSPATH') || exit;

function s261_view_odds(array $args, string $tail): ?array
{
    $day = s261_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s261_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s261_view()['key'] ?: s261_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s261_day_nav($key, $day, 0, 4) . s261_live('odds', s261_stamp($list) . s261_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s261_small_first(S261_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s261-helpline">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s261_small_first(S261_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s261_day(), $day) . s261_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s261_weekday($day) . ' ' . s261_time('d/m/Y', s261_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s261_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s261_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s261_od_join($e);
    $sheet = s261_od_sheet($pre);
    return ($run ? s261_section('Giá trong trận', s261_od_live_card($run)) : '')
        . s261_section('Giá trước trận', $sheet === '' ? '' : s261_od_formats() . $sheet . ($pre['priced'] ? '<p class="s261-helpline">Giá đọc lúc ' . s261_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s261_section('Xác suất đổi theo giờ', s261_od_chart($pre))
        . s261_section('Các mốc chấp gần nhất', s261_od_ladder($pre, 'ah')) . s261_section('Các mốc tài xỉu gần nhất', s261_od_ladder($pre, 'ou'))
        . s261_section('Giá theo từng nguồn', s261_od_sources($pre)) . s261_section('Ma trận tỷ số', s261_od_matrix($pre));
}
