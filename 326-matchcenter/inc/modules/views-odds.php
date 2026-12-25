<?php
defined('ABSPATH') || exit;

function s210_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s210_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s210_od_join($e);
    $sheet = s210_od_sheet($pre);
    return ($run ? s210_section('Giá trong trận', s210_od_live_card($run)) : '')
        . s210_section('Giá trước trận', $sheet === '' ? '' : s210_od_formats() . $sheet . ($pre['priced'] ? '<p class="s210-pointer">Giá đọc lúc ' . s210_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s210_section('Xác suất đổi theo giờ', s210_od_chart($pre))
        . s210_section('Các mốc chấp gần nhất', s210_od_ladder($pre, 'ah')) . s210_section('Các mốc tài xỉu gần nhất', s210_od_ladder($pre, 'ou'))
        . s210_section('Giá theo từng nguồn', s210_od_sources($pre)) . s210_section('Ma trận tỷ số', s210_od_matrix($pre));
}
