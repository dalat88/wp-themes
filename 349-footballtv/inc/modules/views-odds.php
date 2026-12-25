<?php
defined('ABSPATH') || exit;

function s243_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s243_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s243_od_join($e);
    $sheet = s243_od_sheet($pre);
    return ($run ? s243_section('Giá trong trận', s243_od_live_card($run)) : '')
        . s243_section('Giá trước trận', $sheet === '' ? '' : s243_od_formats() . $sheet . ($pre['priced'] ? '<p class="s243-helpline">Giá đọc lúc ' . s243_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s243_section('Xác suất đổi theo giờ', s243_od_chart($pre))
        . s243_section('Các mốc chấp gần nhất', s243_od_ladder($pre, 'ah')) . s243_section('Các mốc tài xỉu gần nhất', s243_od_ladder($pre, 'ou'))
        . s243_section('Giá theo từng nguồn', s243_od_sources($pre)) . s243_section('Ma trận tỷ số', s243_od_matrix($pre));
}
