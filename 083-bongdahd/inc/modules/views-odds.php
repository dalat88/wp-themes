<?php
defined('ABSPATH') || exit;

function s248_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s248_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s248_od_join($e);
    $sheet = s248_od_sheet($pre);
    return ($run ? s248_section('Giá trong trận', s248_od_live_card($run)) : '')
        . s248_section('Giá trước trận', $sheet === '' ? '' : s248_od_formats() . $sheet . ($pre['priced'] ? '<p class="s248-clue">Giá đọc lúc ' . s248_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s248_section('Xác suất đổi theo giờ', s248_od_chart($pre))
        . s248_section('Các mốc chấp gần nhất', s248_od_ladder($pre, 'ah')) . s248_section('Các mốc tài xỉu gần nhất', s248_od_ladder($pre, 'ou'))
        . s248_section('Giá theo từng nguồn', s248_od_sources($pre)) . s248_section('Ma trận tỷ số', s248_od_matrix($pre));
}
