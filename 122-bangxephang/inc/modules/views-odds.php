<?php
defined('ABSPATH') || exit;

function s286_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s286_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s286_od_join($e);
    $sheet = s286_od_sheet($pre);
    return ($run ? s286_section('Giá trong trận', s286_od_live_card($run)) : '')
        . s286_section('Giá trước trận', $sheet === '' ? '' : s286_od_formats() . $sheet . ($pre['priced'] ? '<p class="s286-pointer">Giá đọc lúc ' . s286_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s286_section('Xác suất đổi theo giờ', s286_od_chart($pre))
        . s286_section('Các mốc chấp gần nhất', s286_od_ladder($pre, 'ah')) . s286_section('Các mốc tài xỉu gần nhất', s286_od_ladder($pre, 'ou'))
        . s286_section('Giá theo từng nguồn', s286_od_sources($pre)) . s286_section('Ma trận tỷ số', s286_od_matrix($pre));
}
