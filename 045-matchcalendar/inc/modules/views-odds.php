<?php
defined('ABSPATH') || exit;

function s213_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s213_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s213_od_join($e);
    $sheet = s213_od_sheet($pre);
    return ($run ? s213_section('Giá trong trận', s213_od_live_card($run)) : '')
        . s213_section('Giá trước trận', $sheet === '' ? '' : s213_od_formats() . $sheet . ($pre['priced'] ? '<p class="s213-guideline">Giá đọc lúc ' . s213_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s213_section('Xác suất đổi theo giờ', s213_od_chart($pre))
        . s213_section('Các mốc chấp gần nhất', s213_od_ladder($pre, 'ah')) . s213_section('Các mốc tài xỉu gần nhất', s213_od_ladder($pre, 'ou'))
        . s213_section('Giá theo từng nguồn', s213_od_sources($pre)) . s213_section('Ma trận tỷ số', s213_od_matrix($pre));
}
