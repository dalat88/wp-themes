<?php
defined('ABSPATH') || exit;

function s241_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s241_od_live();
    $next = s241_od_next(12, 8);
    $html = $live['items'] ? '<div class="s241-ratesbox-tools">' . s241_od_formats() . '</div><div class="s241-runs">' . implode('', array_map('s241_od_live_card', $live['items'])) . '</div>' : s241_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s241_live('run', s241_stamp($live) . $html) . s241_section('Giá trước trận của các trận sắp đá', $next['items'] ? s241_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s241_url('odds'), 'Cả ngày') . s241_od_note(), 'ttl' => 20);
}

function s241_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s241_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s241_od_join($e);
    $sheet = s241_od_sheet($pre);
    return ($run ? s241_section('Giá trong trận', s241_od_live_card($run)) : '')
        . s241_section('Giá trước trận', $sheet === '' ? '' : s241_od_formats() . $sheet . ($pre['priced'] ? '<p class="s241-helpline">Giá đọc lúc ' . s241_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s241_section('Xác suất đổi theo giờ', s241_od_chart($pre))
        . s241_section('Các mốc chấp gần nhất', s241_od_ladder($pre, 'ah')) . s241_section('Các mốc tài xỉu gần nhất', s241_od_ladder($pre, 'ou'))
        . s241_section('Giá theo từng nguồn', s241_od_sources($pre)) . s241_section('Ma trận tỷ số', s241_od_matrix($pre));
}
