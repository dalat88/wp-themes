<?php
defined('ABSPATH') || exit;

function s238_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s238_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s238_od_join($e);
    $sheet = s238_od_sheet($pre);
    return ($run ? s238_section('Giá trong trận', s238_od_live_card($run)) : '')
        . s238_section('Giá trước trận', $sheet === '' ? '' : s238_od_formats() . $sheet . ($pre['priced'] ? '<p class="s238-guideline">Giá đọc lúc ' . s238_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s238_section('Xác suất đổi theo giờ', s238_od_chart($pre))
        . s238_section('Các mốc chấp gần nhất', s238_od_ladder($pre, 'ah')) . s238_section('Các mốc tài xỉu gần nhất', s238_od_ladder($pre, 'ou'))
        . s238_section('Giá theo từng nguồn', s238_od_sources($pre)) . s238_section('Ma trận tỷ số', s238_od_matrix($pre));
}
