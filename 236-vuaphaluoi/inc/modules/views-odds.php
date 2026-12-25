<?php
defined('ABSPATH') || exit;

function s283_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s283_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s283_od_join($e);
    $sheet = s283_od_sheet($pre);
    return ($run ? s283_section('Giá trong trận', s283_od_live_card($run)) : '')
        . s283_section('Giá trước trận', $sheet === '' ? '' : s283_od_formats() . $sheet . ($pre['priced'] ? '<p class="s283-clue">Giá đọc lúc ' . s283_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s283_section('Xác suất đổi theo giờ', s283_od_chart($pre))
        . s283_section('Các mốc chấp gần nhất', s283_od_ladder($pre, 'ah')) . s283_section('Các mốc tài xỉu gần nhất', s283_od_ladder($pre, 'ou'))
        . s283_section('Giá theo từng nguồn', s283_od_sources($pre)) . s283_section('Ma trận tỷ số', s283_od_matrix($pre));
}
