<?php
defined('ABSPATH') || exit;

function s208_view_odds(array $args, string $tail): ?array
{
    $day = s208_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s208_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s208_view()['key'] ?: s208_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s208_day_nav($key, $day, 0, 4) . s208_live('odds', s208_stamp($list) . s208_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s208_small_first(S208_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s208-clue">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s208_small_first(S208_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s208_day(), $day) . s208_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s208_weekday($day) . ' ' . s208_time('d/m/Y', s208_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s208_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s208_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s208_od_join($e);
    $sheet = s208_od_sheet($pre);
    return ($run ? s208_section('Giá trong trận', s208_od_live_card($run)) : '')
        . s208_section('Giá trước trận', $sheet === '' ? '' : s208_od_formats() . $sheet . ($pre['priced'] ? '<p class="s208-clue">Giá đọc lúc ' . s208_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s208_section('Xác suất đổi theo giờ', s208_od_chart($pre))
        . s208_section('Các mốc chấp gần nhất', s208_od_ladder($pre, 'ah')) . s208_section('Các mốc tài xỉu gần nhất', s208_od_ladder($pre, 'ou'))
        . s208_section('Giá theo từng nguồn', s208_od_sources($pre)) . s208_section('Ma trận tỷ số', s208_od_matrix($pre));
}
