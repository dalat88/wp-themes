<?php
defined('ABSPATH') || exit;

function s204_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s204_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s204_od_join($e);
    $sheet = s204_od_sheet($pre);
    return ($run ? s204_section('Giá trong trận', s204_od_live_card($run)) : '')
        . s204_section('Giá trước trận', $sheet === '' ? '' : s204_od_formats() . $sheet . ($pre['priced'] ? '<p class="s204-pointer">Giá đọc lúc ' . s204_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s204_section('Xác suất đổi theo giờ', s204_od_chart($pre))
        . s204_section('Các mốc chấp gần nhất', s204_od_ladder($pre, 'ah')) . s204_section('Các mốc tài xỉu gần nhất', s204_od_ladder($pre, 'ou'))
        . s204_section('Giá theo từng nguồn', s204_od_sources($pre)) . s204_section('Ma trận tỷ số', s204_od_matrix($pre));
}
