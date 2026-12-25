<?php
defined('ABSPATH') || exit;

function s212_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s212_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s212_od_join($e);
    $sheet = s212_od_sheet($pre);
    return ($run ? s212_section('Giá trong trận', s212_od_live_card($run)) : '')
        . s212_section('Giá trước trận', $sheet === '' ? '' : s212_od_formats() . $sheet . ($pre['priced'] ? '<p class="s212-helpline">Giá đọc lúc ' . s212_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s212_section('Xác suất đổi theo giờ', s212_od_chart($pre))
        . s212_section('Các mốc chấp gần nhất', s212_od_ladder($pre, 'ah')) . s212_section('Các mốc tài xỉu gần nhất', s212_od_ladder($pre, 'ou'))
        . s212_section('Giá theo từng nguồn', s212_od_sources($pre)) . s212_section('Ma trận tỷ số', s212_od_matrix($pre));
}
