<?php
defined('ABSPATH') || exit;

function s264_view_odds(array $args, string $tail): ?array
{
    $day = s264_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s264_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s264_view()['key'] ?: s264_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s264_day_nav($key, $day, 0, 4) . s264_live('odds', s264_stamp($list) . s264_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s264_small_first(S264_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s264-clue">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s264_small_first(S264_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s264_day(), $day) . s264_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s264_weekday($day) . ' ' . s264_time('d/m/Y', s264_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s264_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s264_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s264_od_join($e);
    $sheet = s264_od_sheet($pre);
    return ($run ? s264_section('Giá trong trận', s264_od_live_card($run)) : '')
        . s264_section('Giá trước trận', $sheet === '' ? '' : s264_od_formats() . $sheet . ($pre['priced'] ? '<p class="s264-clue">Giá đọc lúc ' . s264_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s264_section('Xác suất đổi theo giờ', s264_od_chart($pre))
        . s264_section('Các mốc chấp gần nhất', s264_od_ladder($pre, 'ah')) . s264_section('Các mốc tài xỉu gần nhất', s264_od_ladder($pre, 'ou'))
        . s264_section('Giá theo từng nguồn', s264_od_sources($pre)) . s264_section('Ma trận tỷ số', s264_od_matrix($pre));
}
