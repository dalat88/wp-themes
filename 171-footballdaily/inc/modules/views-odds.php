<?php
defined('ABSPATH') || exit;

function s260_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s260_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s260_od_join($e);
    $sheet = s260_od_sheet($pre);
    return ($run ? s260_section('Giá trong trận', s260_od_live_card($run)) : '')
        . s260_section('Giá trước trận', $sheet === '' ? '' : s260_od_formats() . $sheet . ($pre['priced'] ? '<p class="s260-guideline">Giá đọc lúc ' . s260_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s260_section('Xác suất đổi theo giờ', s260_od_chart($pre))
        . s260_section('Các mốc chấp gần nhất', s260_od_ladder($pre, 'ah')) . s260_section('Các mốc tài xỉu gần nhất', s260_od_ladder($pre, 'ou'))
        . s260_section('Giá theo từng nguồn', s260_od_sources($pre)) . s260_section('Ma trận tỷ số', s260_od_matrix($pre));
}
