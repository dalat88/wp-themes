<?php
defined('ABSPATH') || exit;

function s219_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s219_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s219_od_join($e);
    $sheet = s219_od_sheet($pre);
    return ($run ? s219_section('Giá trong trận', s219_od_live_card($run)) : '')
        . s219_section('Giá trước trận', $sheet === '' ? '' : s219_od_formats() . $sheet . ($pre['priced'] ? '<p class="s219-guideline">Giá đọc lúc ' . s219_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s219_section('Xác suất đổi theo giờ', s219_od_chart($pre))
        . s219_section('Các mốc chấp gần nhất', s219_od_ladder($pre, 'ah')) . s219_section('Các mốc tài xỉu gần nhất', s219_od_ladder($pre, 'ou'))
        . s219_section('Giá theo từng nguồn', s219_od_sources($pre)) . s219_section('Ma trận tỷ số', s219_od_matrix($pre));
}
