<?php
defined('ABSPATH') || exit;

function s265_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s265_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s265_od_join($e);
    $sheet = s265_od_sheet($pre);
    return ($run ? s265_section('Giá trong trận', s265_od_live_card($run)) : '')
        . s265_section('Giá trước trận', $sheet === '' ? '' : s265_od_formats() . $sheet . ($pre['priced'] ? '<p class="s265-guideline">Giá đọc lúc ' . s265_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s265_section('Xác suất đổi theo giờ', s265_od_chart($pre))
        . s265_section('Các mốc chấp gần nhất', s265_od_ladder($pre, 'ah')) . s265_section('Các mốc tài xỉu gần nhất', s265_od_ladder($pre, 'ou'))
        . s265_section('Giá theo từng nguồn', s265_od_sources($pre)) . s265_section('Ma trận tỷ số', s265_od_matrix($pre));
}
