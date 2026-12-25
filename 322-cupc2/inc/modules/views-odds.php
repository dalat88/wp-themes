<?php
defined('ABSPATH') || exit;

function s263_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s263_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s263_od_join($e);
    $sheet = s263_od_sheet($pre);
    return ($run ? s263_section('Giá trong trận', s263_od_live_card($run)) : '')
        . s263_section('Giá trước trận', $sheet === '' ? '' : s263_od_formats() . $sheet . ($pre['priced'] ? '<p class="s263-pointer">Giá đọc lúc ' . s263_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s263_section('Xác suất đổi theo giờ', s263_od_chart($pre))
        . s263_section('Các mốc chấp gần nhất', s263_od_ladder($pre, 'ah')) . s263_section('Các mốc tài xỉu gần nhất', s263_od_ladder($pre, 'ou'))
        . s263_section('Giá theo từng nguồn', s263_od_sources($pre)) . s263_section('Ma trận tỷ số', s263_od_matrix($pre));
}
