<?php
defined('ABSPATH') || exit;

function s252_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s252_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s252_od_join($e);
    $sheet = s252_od_sheet($pre);
    return ($run ? s252_section('Giá trong trận', s252_od_live_card($run)) : '')
        . s252_section('Giá trước trận', $sheet === '' ? '' : s252_od_formats() . $sheet . ($pre['priced'] ? '<p class="s252-guideline">Giá đọc lúc ' . s252_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s252_section('Xác suất đổi theo giờ', s252_od_chart($pre))
        . s252_section('Các mốc chấp gần nhất', s252_od_ladder($pre, 'ah')) . s252_section('Các mốc tài xỉu gần nhất', s252_od_ladder($pre, 'ou'))
        . s252_section('Giá theo từng nguồn', s252_od_sources($pre)) . s252_section('Ma trận tỷ số', s252_od_matrix($pre));
}
