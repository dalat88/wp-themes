<?php
defined('ABSPATH') || exit;

function s282_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s282_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s282_od_join($e);
    $sheet = s282_od_sheet($pre);
    return ($run ? s282_section('Giá trong trận', s282_od_live_card($run)) : '')
        . s282_section('Giá trước trận', $sheet === '' ? '' : s282_od_formats() . $sheet . ($pre['priced'] ? '<p class="s282-helpline">Giá đọc lúc ' . s282_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s282_section('Xác suất đổi theo giờ', s282_od_chart($pre))
        . s282_section('Các mốc chấp gần nhất', s282_od_ladder($pre, 'ah')) . s282_section('Các mốc tài xỉu gần nhất', s282_od_ladder($pre, 'ou'))
        . s282_section('Giá theo từng nguồn', s282_od_sources($pre)) . s282_section('Ma trận tỷ số', s282_od_matrix($pre));
}
