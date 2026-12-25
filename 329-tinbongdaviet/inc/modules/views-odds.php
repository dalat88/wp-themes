<?php
defined('ABSPATH') || exit;

function s256_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s256_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s256_od_join($e);
    $sheet = s256_od_sheet($pre);
    return ($run ? s256_section('Giá trong trận', s256_od_live_card($run)) : '')
        . s256_section('Giá trước trận', $sheet === '' ? '' : s256_od_formats() . $sheet . ($pre['priced'] ? '<p class="s256-helpline">Giá đọc lúc ' . s256_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s256_section('Xác suất đổi theo giờ', s256_od_chart($pre))
        . s256_section('Các mốc chấp gần nhất', s256_od_ladder($pre, 'ah')) . s256_section('Các mốc tài xỉu gần nhất', s256_od_ladder($pre, 'ou'))
        . s256_section('Giá theo từng nguồn', s256_od_sources($pre)) . s256_section('Ma trận tỷ số', s256_od_matrix($pre));
}
