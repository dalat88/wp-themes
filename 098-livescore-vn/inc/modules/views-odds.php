<?php
defined('ABSPATH') || exit;

function s202_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s202_od_live();
    $next = s202_od_next(12, 8);
    $html = $live['items'] ? '<div class="s202-chances-tools">' . s202_od_formats() . '</div><div class="s202-runs">' . implode('', array_map('s202_od_live_card', $live['items'])) . '</div>' : s202_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s202_live('run', s202_stamp($live) . $html) . s202_section('Giá trước trận của các trận sắp đá', $next['items'] ? s202_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s202_url('odds'), 'Cả ngày') . s202_od_note(), 'ttl' => 20);
}

function s202_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s202_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s202_od_join($e);
    $sheet = s202_od_sheet($pre);
    return ($run ? s202_section('Giá trong trận', s202_od_live_card($run)) : '')
        . s202_section('Giá trước trận', $sheet === '' ? '' : s202_od_formats() . $sheet . ($pre['priced'] ? '<p class="s202-helpline">Giá đọc lúc ' . s202_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s202_section('Xác suất đổi theo giờ', s202_od_chart($pre))
        . s202_section('Các mốc chấp gần nhất', s202_od_ladder($pre, 'ah')) . s202_section('Các mốc tài xỉu gần nhất', s202_od_ladder($pre, 'ou'))
        . s202_section('Giá theo từng nguồn', s202_od_sources($pre)) . s202_section('Ma trận tỷ số', s202_od_matrix($pre));
}
