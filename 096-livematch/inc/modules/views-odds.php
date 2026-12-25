<?php
defined('ABSPATH') || exit;

function s206_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s206_od_live();
    $next = s206_od_next(12, 8);
    $html = $live['items'] ? '<div class="s206-pricebox-tools">' . s206_od_formats() . '</div><div class="s206-runs">' . implode('', array_map('s206_od_live_card', $live['items'])) . '</div>' : s206_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s206_live('run', s206_stamp($live) . $html) . s206_section('Giá trước trận của các trận sắp đá', $next['items'] ? s206_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s206_url('odds'), 'Cả ngày') . s206_od_note(), 'ttl' => 20);
}

function s206_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s206_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s206_od_join($e);
    $sheet = s206_od_sheet($pre);
    return ($run ? s206_section('Giá trong trận', s206_od_live_card($run)) : '')
        . s206_section('Giá trước trận', $sheet === '' ? '' : s206_od_formats() . $sheet . ($pre['priced'] ? '<p class="s206-pointer">Giá đọc lúc ' . s206_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s206_section('Xác suất đổi theo giờ', s206_od_chart($pre))
        . s206_section('Các mốc chấp gần nhất', s206_od_ladder($pre, 'ah')) . s206_section('Các mốc tài xỉu gần nhất', s206_od_ladder($pre, 'ou'))
        . s206_section('Giá theo từng nguồn', s206_od_sources($pre)) . s206_section('Ma trận tỷ số', s206_od_matrix($pre));
}
