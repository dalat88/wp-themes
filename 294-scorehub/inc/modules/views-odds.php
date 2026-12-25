<?php
defined('ABSPATH') || exit;

function s207_view_odds(array $args, string $tail): ?array
{
    $day = s207_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s207_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s207_view()['key'] ?: s207_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s207_day_nav($key, $day, 0, 4) . s207_live('odds', s207_stamp($list) . s207_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s207_small_first(S207_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s207-clue">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s207_small_first(S207_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s207_day(), $day) . s207_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s207_weekday($day) . ' ' . s207_time('d/m/Y', s207_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s207_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s207_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s207_od_join($e);
    $sheet = s207_od_sheet($pre);
    return ($run ? s207_section('Giá trong trận', s207_od_live_card($run)) : '')
        . s207_section('Giá trước trận', $sheet === '' ? '' : s207_od_formats() . $sheet . ($pre['priced'] ? '<p class="s207-clue">Giá đọc lúc ' . s207_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s207_section('Xác suất đổi theo giờ', s207_od_chart($pre))
        . s207_section('Các mốc chấp gần nhất', s207_od_ladder($pre, 'ah')) . s207_section('Các mốc tài xỉu gần nhất', s207_od_ladder($pre, 'ou'))
        . s207_section('Giá theo từng nguồn', s207_od_sources($pre)) . s207_section('Ma trận tỷ số', s207_od_matrix($pre));
}
