<?php
defined('ABSPATH') || exit;

function s215_view_odds(array $args, string $tail): ?array
{
    $day = s215_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s215_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s215_view()['key'] ?: s215_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s215_day_nav($key, $day, 0, 4) . s215_live('odds', s215_stamp($list) . s215_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s215_small_first(S215_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s215-clue">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s215_small_first(S215_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s215_day(), $day) . s215_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s215_weekday($day) . ' ' . s215_time('d/m/Y', s215_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s215_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s215_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s215_od_join($e);
    $sheet = s215_od_sheet($pre);
    return ($run ? s215_section('Giá trong trận', s215_od_live_card($run)) : '')
        . s215_section('Giá trước trận', $sheet === '' ? '' : s215_od_formats() . $sheet . ($pre['priced'] ? '<p class="s215-clue">Giá đọc lúc ' . s215_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s215_section('Xác suất đổi theo giờ', s215_od_chart($pre))
        . s215_section('Các mốc chấp gần nhất', s215_od_ladder($pre, 'ah')) . s215_section('Các mốc tài xỉu gần nhất', s215_od_ladder($pre, 'ou'))
        . s215_section('Giá theo từng nguồn', s215_od_sources($pre)) . s215_section('Ma trận tỷ số', s215_od_matrix($pre));
}
