<?php
defined('ABSPATH') || exit;

function s220_view_odds(array $args, string $tail): ?array
{
    $day = s220_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s220_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s220_view()['key'] ?: s220_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s220_day_nav($key, $day, 0, 4) . s220_live('odds', s220_stamp($list) . s220_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s220_small_first(S220_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s220-helpline">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s220_small_first(S220_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s220_day(), $day) . s220_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s220_weekday($day) . ' ' . s220_time('d/m/Y', s220_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s220_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s220_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s220_od_join($e);
    $sheet = s220_od_sheet($pre);
    return ($run ? s220_section('Giá trong trận', s220_od_live_card($run)) : '')
        . s220_section('Giá trước trận', $sheet === '' ? '' : s220_od_formats() . $sheet . ($pre['priced'] ? '<p class="s220-helpline">Giá đọc lúc ' . s220_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s220_section('Xác suất đổi theo giờ', s220_od_chart($pre))
        . s220_section('Các mốc chấp gần nhất', s220_od_ladder($pre, 'ah')) . s220_section('Các mốc tài xỉu gần nhất', s220_od_ladder($pre, 'ou'))
        . s220_section('Giá theo từng nguồn', s220_od_sources($pre)) . s220_section('Ma trận tỷ số', s220_od_matrix($pre));
}
