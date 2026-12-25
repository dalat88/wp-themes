<?php
defined('ABSPATH') || exit;

function s255_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s255_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s255_od_join($e);
    $sheet = s255_od_sheet($pre);
    return ($run ? s255_section('Giá trong trận', s255_od_live_card($run)) : '')
        . s255_section('Giá trước trận', $sheet === '' ? '' : s255_od_formats() . $sheet . ($pre['priced'] ? '<p class="s255-clue">Giá đọc lúc ' . s255_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s255_section('Xác suất đổi theo giờ', s255_od_chart($pre))
        . s255_section('Các mốc chấp gần nhất', s255_od_ladder($pre, 'ah')) . s255_section('Các mốc tài xỉu gần nhất', s255_od_ladder($pre, 'ou'))
        . s255_section('Giá theo từng nguồn', s255_od_sources($pre)) . s255_section('Ma trận tỷ số', s255_od_matrix($pre));
}
