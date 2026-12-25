<?php
defined('ABSPATH') || exit;

function s216_view_odds(array $args, string $tail): ?array
{
    $day = s216_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s216_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s216_view()['key'] ?: s216_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s216_day_nav($key, $day, 0, 4) . s216_live('odds', s216_stamp($list) . s216_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s216_small_first(S216_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s216-pointer">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s216_small_first(S216_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s216_day(), $day) . s216_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s216_weekday($day) . ' ' . s216_time('d/m/Y', s216_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s216_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s216_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s216_od_join($e);
    $sheet = s216_od_sheet($pre);
    return ($run ? s216_section('Giá trong trận', s216_od_live_card($run)) : '')
        . s216_section('Giá trước trận', $sheet === '' ? '' : s216_od_formats() . $sheet . ($pre['priced'] ? '<p class="s216-pointer">Giá đọc lúc ' . s216_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s216_section('Xác suất đổi theo giờ', s216_od_chart($pre))
        . s216_section('Các mốc chấp gần nhất', s216_od_ladder($pre, 'ah')) . s216_section('Các mốc tài xỉu gần nhất', s216_od_ladder($pre, 'ou'))
        . s216_section('Giá theo từng nguồn', s216_od_sources($pre)) . s216_section('Ma trận tỷ số', s216_od_matrix($pre));
}
