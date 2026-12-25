<?php
defined('ABSPATH') || exit;

function s266_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s266_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s266_od_join($e);
    $sheet = s266_od_sheet($pre);
    return ($run ? s266_section('Giá trong trận', s266_od_live_card($run)) : '')
        . s266_section('Giá trước trận', $sheet === '' ? '' : s266_od_formats() . $sheet . ($pre['priced'] ? '<p class="s266-clue">Giá đọc lúc ' . s266_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s266_section('Xác suất đổi theo giờ', s266_od_chart($pre))
        . s266_section('Các mốc chấp gần nhất', s266_od_ladder($pre, 'ah')) . s266_section('Các mốc tài xỉu gần nhất', s266_od_ladder($pre, 'ou'))
        . s266_section('Giá theo từng nguồn', s266_od_sources($pre)) . s266_section('Ma trận tỷ số', s266_od_matrix($pre));
}
