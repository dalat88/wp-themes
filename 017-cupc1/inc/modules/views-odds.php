<?php
defined('ABSPATH') || exit;

function s262_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s262_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s262_od_join($e);
    $sheet = s262_od_sheet($pre);
    return ($run ? s262_section('Giá trong trận', s262_od_live_card($run)) : '')
        . s262_section('Giá trước trận', $sheet === '' ? '' : s262_od_formats() . $sheet . ($pre['priced'] ? '<p class="s262-notehint">Giá đọc lúc ' . s262_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s262_section('Xác suất đổi theo giờ', s262_od_chart($pre))
        . s262_section('Các mốc chấp gần nhất', s262_od_ladder($pre, 'ah')) . s262_section('Các mốc tài xỉu gần nhất', s262_od_ladder($pre, 'ou'))
        . s262_section('Giá theo từng nguồn', s262_od_sources($pre)) . s262_section('Ma trận tỷ số', s262_od_matrix($pre));
}
