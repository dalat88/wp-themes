<?php
defined('ABSPATH') || exit;

function s289_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s289_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s289_od_join($e);
    $sheet = s289_od_sheet($pre);
    return ($run ? s289_section('Giá trong trận', s289_od_live_card($run)) : '')
        . s289_section('Giá trước trận', $sheet === '' ? '' : s289_od_formats() . $sheet . ($pre['priced'] ? '<p class="s289-notehint">Giá đọc lúc ' . s289_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s289_section('Xác suất đổi theo giờ', s289_od_chart($pre))
        . s289_section('Các mốc chấp gần nhất', s289_od_ladder($pre, 'ah')) . s289_section('Các mốc tài xỉu gần nhất', s289_od_ladder($pre, 'ou'))
        . s289_section('Giá theo từng nguồn', s289_od_sources($pre)) . s289_section('Ma trận tỷ số', s289_od_matrix($pre));
}
