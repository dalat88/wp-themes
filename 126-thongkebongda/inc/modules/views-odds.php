<?php
defined('ABSPATH') || exit;

function s281_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s281_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s281_od_join($e);
    $sheet = s281_od_sheet($pre);
    return ($run ? s281_section('Giá trong trận', s281_od_live_card($run)) : '')
        . s281_section('Giá trước trận', $sheet === '' ? '' : s281_od_formats() . $sheet . ($pre['priced'] ? '<p class="s281-pointer">Giá đọc lúc ' . s281_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s281_section('Xác suất đổi theo giờ', s281_od_chart($pre))
        . s281_section('Các mốc chấp gần nhất', s281_od_ladder($pre, 'ah')) . s281_section('Các mốc tài xỉu gần nhất', s281_od_ladder($pre, 'ou'))
        . s281_section('Giá theo từng nguồn', s281_od_sources($pre)) . s281_section('Ma trận tỷ số', s281_od_matrix($pre));
}
