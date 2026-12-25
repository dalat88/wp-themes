<?php
defined('ABSPATH') || exit;

function s270_view_odds(array $args, string $tail): ?array
{
    $day = s270_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s270_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s270_view()['key'] ?: s270_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s270_day_nav($key, $day, 0, 4) . s270_live('odds', s270_stamp($list) . s270_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s270_small_first(S270_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s270-clue">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s270_small_first(S270_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s270_day(), $day) . s270_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s270_weekday($day) . ' ' . s270_time('d/m/Y', s270_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s270_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s270_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s270_od_join($e);
    $sheet = s270_od_sheet($pre);
    return ($run ? s270_section('Giá trong trận', s270_od_live_card($run)) : '')
        . s270_section('Giá trước trận', $sheet === '' ? '' : s270_od_formats() . $sheet . ($pre['priced'] ? '<p class="s270-clue">Giá đọc lúc ' . s270_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s270_section('Xác suất đổi theo giờ', s270_od_chart($pre))
        . s270_section('Các mốc chấp gần nhất', s270_od_ladder($pre, 'ah')) . s270_section('Các mốc tài xỉu gần nhất', s270_od_ladder($pre, 'ou'))
        . s270_section('Giá theo từng nguồn', s270_od_sources($pre)) . s270_section('Ma trận tỷ số', s270_od_matrix($pre));
}
