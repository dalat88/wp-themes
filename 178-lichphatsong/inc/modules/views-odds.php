<?php
defined('ABSPATH') || exit;

function s247_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s247_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s247_od_join($e);
    $sheet = s247_od_sheet($pre);
    return ($run ? s247_section('Giá trong trận', s247_od_live_card($run)) : '')
        . s247_section('Giá trước trận', $sheet === '' ? '' : s247_od_formats() . $sheet . ($pre['priced'] ? '<p class="s247-pointer">Giá đọc lúc ' . s247_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s247_section('Xác suất đổi theo giờ', s247_od_chart($pre))
        . s247_section('Các mốc chấp gần nhất', s247_od_ladder($pre, 'ah')) . s247_section('Các mốc tài xỉu gần nhất', s247_od_ladder($pre, 'ou'))
        . s247_section('Giá theo từng nguồn', s247_od_sources($pre)) . s247_section('Ma trận tỷ số', s247_od_matrix($pre));
}
