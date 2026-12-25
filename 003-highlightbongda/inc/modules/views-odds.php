<?php
defined('ABSPATH') || exit;

function s244_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s244_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s244_od_join($e);
    $sheet = s244_od_sheet($pre);
    return ($run ? s244_section('Giá trong trận', s244_od_live_card($run)) : '')
        . s244_section('Giá trước trận', $sheet === '' ? '' : s244_od_formats() . $sheet . ($pre['priced'] ? '<p class="s244-notehint">Giá đọc lúc ' . s244_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s244_section('Xác suất đổi theo giờ', s244_od_chart($pre))
        . s244_section('Các mốc chấp gần nhất', s244_od_ladder($pre, 'ah')) . s244_section('Các mốc tài xỉu gần nhất', s244_od_ladder($pre, 'ou'))
        . s244_section('Giá theo từng nguồn', s244_od_sources($pre)) . s244_section('Ma trận tỷ số', s244_od_matrix($pre));
}
