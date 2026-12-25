<?php
defined('ABSPATH') || exit;

function s249_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s249_od_live();
    $next = s249_od_next(12, 8);
    $html = $live['items'] ? '<div class="s249-oddset-tools">' . s249_od_formats() . '</div><div class="s249-runs">' . implode('', array_map('s249_od_live_card', $live['items'])) . '</div>' : s249_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s249_live('run', s249_stamp($live) . $html) . s249_section('Giá trước trận của các trận sắp đá', $next['items'] ? s249_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s249_url('odds'), 'Cả ngày') . s249_od_note(), 'ttl' => 20);
}

function s249_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s249_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s249_od_join($e);
    $sheet = s249_od_sheet($pre);
    return ($run ? s249_section('Giá trong trận', s249_od_live_card($run)) : '')
        . s249_section('Giá trước trận', $sheet === '' ? '' : s249_od_formats() . $sheet . ($pre['priced'] ? '<p class="s249-notehint">Giá đọc lúc ' . s249_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s249_section('Xác suất đổi theo giờ', s249_od_chart($pre))
        . s249_section('Các mốc chấp gần nhất', s249_od_ladder($pre, 'ah')) . s249_section('Các mốc tài xỉu gần nhất', s249_od_ladder($pre, 'ou'))
        . s249_section('Giá theo từng nguồn', s249_od_sources($pre)) . s249_section('Ma trận tỷ số', s249_od_matrix($pre));
}
