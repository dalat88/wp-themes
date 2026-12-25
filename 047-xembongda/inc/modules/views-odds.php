<?php
defined('ABSPATH') || exit;

function s242_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s242_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s242_od_join($e);
    $sheet = s242_od_sheet($pre);
    return ($run ? s242_section('Giá trong trận', s242_od_live_card($run)) : '')
        . s242_section('Giá trước trận', $sheet === '' ? '' : s242_od_formats() . $sheet . ($pre['priced'] ? '<p class="s242-guideline">Giá đọc lúc ' . s242_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s242_section('Xác suất đổi theo giờ', s242_od_chart($pre))
        . s242_section('Các mốc chấp gần nhất', s242_od_ladder($pre, 'ah')) . s242_section('Các mốc tài xỉu gần nhất', s242_od_ladder($pre, 'ou'))
        . s242_section('Giá theo từng nguồn', s242_od_sources($pre)) . s242_section('Ma trận tỷ số', s242_od_matrix($pre));
}
