<?php
defined('ABSPATH') || exit;

function s218_view_odds(array $args, string $tail): ?array
{
    $day = s218_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s218_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s218_view()['key'] ?: s218_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s218_day_nav($key, $day, 0, 4) . s218_live('odds', s218_stamp($list) . s218_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s218_small_first(S218_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s218-notehint">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s218_small_first(S218_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s218_day(), $day) . s218_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s218_weekday($day) . ' ' . s218_time('d/m/Y', s218_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s218_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s218_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s218_od_join($e);
    $sheet = s218_od_sheet($pre);
    return ($run ? s218_section('Giá trong trận', s218_od_live_card($run)) : '')
        . s218_section('Giá trước trận', $sheet === '' ? '' : s218_od_formats() . $sheet . ($pre['priced'] ? '<p class="s218-notehint">Giá đọc lúc ' . s218_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s218_section('Xác suất đổi theo giờ', s218_od_chart($pre))
        . s218_section('Các mốc chấp gần nhất', s218_od_ladder($pre, 'ah')) . s218_section('Các mốc tài xỉu gần nhất', s218_od_ladder($pre, 'ou'))
        . s218_section('Giá theo từng nguồn', s218_od_sources($pre)) . s218_section('Ma trận tỷ số', s218_od_matrix($pre));
}
