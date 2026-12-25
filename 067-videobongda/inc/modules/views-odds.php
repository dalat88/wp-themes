<?php
defined('ABSPATH') || exit;

function s245_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s245_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s245_od_join($e);
    $sheet = s245_od_sheet($pre);
    return ($run ? s245_section('Giá trong trận', s245_od_live_card($run)) : '')
        . s245_section('Giá trước trận', $sheet === '' ? '' : s245_od_formats() . $sheet . ($pre['priced'] ? '<p class="s245-clue">Giá đọc lúc ' . s245_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s245_section('Xác suất đổi theo giờ', s245_od_chart($pre))
        . s245_section('Các mốc chấp gần nhất', s245_od_ladder($pre, 'ah')) . s245_section('Các mốc tài xỉu gần nhất', s245_od_ladder($pre, 'ou'))
        . s245_section('Giá theo từng nguồn', s245_od_sources($pre)) . s245_section('Ma trận tỷ số', s245_od_matrix($pre));
}
