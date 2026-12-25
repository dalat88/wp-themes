<?php
defined('ABSPATH') || exit;

function s205_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s205_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s205_od_join($e);
    $sheet = s205_od_sheet($pre);
    return ($run ? s205_section('Giá trong trận', s205_od_live_card($run)) : '')
        . s205_section('Giá trước trận', $sheet === '' ? '' : s205_od_formats() . $sheet . ($pre['priced'] ? '<p class="s205-clue">Giá đọc lúc ' . s205_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s205_section('Xác suất đổi theo giờ', s205_od_chart($pre))
        . s205_section('Các mốc chấp gần nhất', s205_od_ladder($pre, 'ah')) . s205_section('Các mốc tài xỉu gần nhất', s205_od_ladder($pre, 'ou'))
        . s205_section('Giá theo từng nguồn', s205_od_sources($pre)) . s205_section('Ma trận tỷ số', s205_od_matrix($pre));
}
