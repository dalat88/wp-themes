<?php
defined('ABSPATH') || exit;

function s203_view_odds(array $args, string $tail): ?array
{
    $day = s203_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s203_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s203_view()['key'] ?: s203_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s203_day_nav($key, $day, 0, 4) . s203_live('odds', s203_stamp($list) . s203_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s203_small_first(S203_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s203-guideline">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s203_small_first(S203_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s203_day(), $day) . s203_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s203_weekday($day) . ' ' . s203_time('d/m/Y', s203_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s203_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s203_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s203_od_join($e);
    $sheet = s203_od_sheet($pre);
    return ($run ? s203_section('Giá trong trận', s203_od_live_card($run)) : '')
        . s203_section('Giá trước trận', $sheet === '' ? '' : s203_od_formats() . $sheet . ($pre['priced'] ? '<p class="s203-guideline">Giá đọc lúc ' . s203_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s203_section('Xác suất đổi theo giờ', s203_od_chart($pre))
        . s203_section('Các mốc chấp gần nhất', s203_od_ladder($pre, 'ah')) . s203_section('Các mốc tài xỉu gần nhất', s203_od_ladder($pre, 'ou'))
        . s203_section('Giá theo từng nguồn', s203_od_sources($pre)) . s203_section('Ma trận tỷ số', s203_od_matrix($pre));
}
