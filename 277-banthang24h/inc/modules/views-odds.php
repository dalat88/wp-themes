<?php
defined('ABSPATH') || exit;

function s246_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s246_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s246_od_join($e);
    $sheet = s246_od_sheet($pre);
    return ($run ? s246_section('Giá trong trận', s246_od_live_card($run)) : '')
        . s246_section('Giá trước trận', $sheet === '' ? '' : s246_od_formats() . $sheet . ($pre['priced'] ? '<p class="s246-pointer">Giá đọc lúc ' . s246_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s246_section('Xác suất đổi theo giờ', s246_od_chart($pre))
        . s246_section('Các mốc chấp gần nhất', s246_od_ladder($pre, 'ah')) . s246_section('Các mốc tài xỉu gần nhất', s246_od_ladder($pre, 'ou'))
        . s246_section('Giá theo từng nguồn', s246_od_sources($pre)) . s246_section('Ma trận tỷ số', s246_od_matrix($pre));
}
