<?php
defined('ABSPATH') || exit;

function s267_view_odds(array $args, string $tail): ?array
{
    $day = s267_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s267_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s267_view()['key'] ?: s267_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s267_day_nav($key, $day, 0, 4) . s267_live('odds', s267_stamp($list) . s267_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s267_small_first(S267_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s267-helpline">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s267_small_first(S267_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s267_day(), $day) . s267_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s267_weekday($day) . ' ' . s267_time('d/m/Y', s267_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s267_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s267_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s267_od_join($e);
    $sheet = s267_od_sheet($pre);
    return ($run ? s267_section('Giá trong trận', s267_od_live_card($run)) : '')
        . s267_section('Giá trước trận', $sheet === '' ? '' : s267_od_formats() . $sheet . ($pre['priced'] ? '<p class="s267-helpline">Giá đọc lúc ' . s267_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s267_section('Xác suất đổi theo giờ', s267_od_chart($pre))
        . s267_section('Các mốc chấp gần nhất', s267_od_ladder($pre, 'ah')) . s267_section('Các mốc tài xỉu gần nhất', s267_od_ladder($pre, 'ou'))
        . s267_section('Giá theo từng nguồn', s267_od_sources($pre)) . s267_section('Ma trận tỷ số', s267_od_matrix($pre));
}
