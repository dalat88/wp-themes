<?php
defined('ABSPATH') || exit;

function s257_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s257_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s257_od_join($e);
    $sheet = s257_od_sheet($pre);
    return ($run ? s257_section('Giá trong trận', s257_od_live_card($run)) : '')
        . s257_section('Giá trước trận', $sheet === '' ? '' : s257_od_formats() . $sheet . ($pre['priced'] ? '<p class="s257-pointer">Giá đọc lúc ' . s257_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s257_section('Xác suất đổi theo giờ', s257_od_chart($pre))
        . s257_section('Các mốc chấp gần nhất', s257_od_ladder($pre, 'ah')) . s257_section('Các mốc tài xỉu gần nhất', s257_od_ladder($pre, 'ou'))
        . s257_section('Giá theo từng nguồn', s257_od_sources($pre)) . s257_section('Ma trận tỷ số', s257_od_matrix($pre));
}
