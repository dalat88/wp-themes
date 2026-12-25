<?php
defined('ABSPATH') || exit;

function s258_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s258_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s258_od_join($e);
    $sheet = s258_od_sheet($pre);
    return ($run ? s258_section('Giá trong trận', s258_od_live_card($run)) : '')
        . s258_section('Giá trước trận', $sheet === '' ? '' : s258_od_formats() . $sheet . ($pre['priced'] ? '<p class="s258-notehint">Giá đọc lúc ' . s258_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s258_section('Xác suất đổi theo giờ', s258_od_chart($pre))
        . s258_section('Các mốc chấp gần nhất', s258_od_ladder($pre, 'ah')) . s258_section('Các mốc tài xỉu gần nhất', s258_od_ladder($pre, 'ou'))
        . s258_section('Giá theo từng nguồn', s258_od_sources($pre)) . s258_section('Ma trận tỷ số', s258_od_matrix($pre));
}
