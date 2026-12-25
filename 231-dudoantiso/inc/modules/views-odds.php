<?php
defined('ABSPATH') || exit;

function s232_view_scores(array $args, string $tail): ?array
{
    $day = s232_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s232_od_day($day);
    $items = array_slice(array_values(array_filter($list['items'], fn ($e) => count($e['cs']) > 7)), 0, 30);
    $first = $items ? array_shift($items) : null;
    return array(
        'html' => s232_day_nav(s232_view()['key'] ?: s232_view_key('scores'), $day, 0, 4) . s232_stamp($list)
            . ($first ? '<section class="s232-focus">' . s232_ui_event($first) . s232_od_matrix($first) . '</section><div class="s232-guesses">' . implode('', array_map('s232_score_card', $items)) . '</div><p class="s232-notehint">Phần trăm quy đổi từ giá tỷ số chính xác. Tỷ số dễ xảy ra nhất thường cũng chỉ khoảng một trên tám.</p>' : s232_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Nguồn chưa có giá tỷ số cho ngày này.')) . s232_od_note(),
        'index' => (bool) $first, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán tỷ số ' . s232_weekday($day) . ' ' . s232_time('d/m/Y', s232_day_ts($day)), 'lead' => 'Các tỷ số có xác suất cao nhất của từng trận.') : array());
}

function s232_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s232_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s232_od_join($e);
    $sheet = s232_od_sheet($pre);
    return ($run ? s232_section('Giá trong trận', s232_od_live_card($run)) : '')
        . s232_section('Giá trước trận', $sheet === '' ? '' : s232_od_formats() . $sheet . ($pre['priced'] ? '<p class="s232-notehint">Giá đọc lúc ' . s232_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s232_section('Xác suất đổi theo giờ', s232_od_chart($pre))
        . s232_section('Các mốc chấp gần nhất', s232_od_ladder($pre, 'ah')) . s232_section('Các mốc tài xỉu gần nhất', s232_od_ladder($pre, 'ou'))
        . s232_section('Giá theo từng nguồn', s232_od_sources($pre)) . s232_section('Ma trận tỷ số', s232_od_matrix($pre));
}
