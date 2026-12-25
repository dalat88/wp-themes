<?php
defined('ABSPATH') || exit;

function s250_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s250_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s250_od_join($e);
    $sheet = s250_od_sheet($pre);
    return ($run ? s250_section('Giá trong trận', s250_od_live_card($run)) : '')
        . s250_section('Giá trước trận', $sheet === '' ? '' : s250_od_formats() . $sheet . ($pre['priced'] ? '<p class="s250-guideline">Giá đọc lúc ' . s250_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s250_section('Xác suất đổi theo giờ', s250_od_chart($pre))
        . s250_section('Các mốc chấp gần nhất', s250_od_ladder($pre, 'ah')) . s250_section('Các mốc tài xỉu gần nhất', s250_od_ladder($pre, 'ou'))
        . s250_section('Giá theo từng nguồn', s250_od_sources($pre)) . s250_section('Ma trận tỷ số', s250_od_matrix($pre));
}
