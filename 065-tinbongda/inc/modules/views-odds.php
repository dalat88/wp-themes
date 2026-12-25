<?php
defined('ABSPATH') || exit;

function s251_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s251_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s251_od_join($e);
    $sheet = s251_od_sheet($pre);
    return ($run ? s251_section('Giá trong trận', s251_od_live_card($run)) : '')
        . s251_section('Giá trước trận', $sheet === '' ? '' : s251_od_formats() . $sheet . ($pre['priced'] ? '<p class="s251-notehint">Giá đọc lúc ' . s251_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s251_section('Xác suất đổi theo giờ', s251_od_chart($pre))
        . s251_section('Các mốc chấp gần nhất', s251_od_ladder($pre, 'ah')) . s251_section('Các mốc tài xỉu gần nhất', s251_od_ladder($pre, 'ou'))
        . s251_section('Giá theo từng nguồn', s251_od_sources($pre)) . s251_section('Ma trận tỷ số', s251_od_matrix($pre));
}
