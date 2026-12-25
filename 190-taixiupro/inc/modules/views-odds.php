<?php
defined('ABSPATH') || exit;

function s225_view_odds(array $args, string $tail): ?array
{
    $day = s225_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s225_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s225_view()['key'] ?: s225_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s225_day_nav($key, $day, 0, 4) . s225_live('odds', s225_stamp($list) . s225_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s225_small_first(S225_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s225-pointer">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s225_small_first(S225_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s225_day(), $day) . s225_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s225_weekday($day) . ' ' . s225_time('d/m/Y', s225_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s225_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s225_od_live();
    $next = s225_od_next(12, 8);
    $html = $live['items'] ? '<div class="s225-ratesbox-tools">' . s225_od_formats() . '</div><div class="s225-runs">' . implode('', array_map('s225_od_live_card', $live['items'])) . '</div>' : s225_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s225_live('run', s225_stamp($live) . $html) . s225_section('Giá trước trận của các trận sắp đá', $next['items'] ? s225_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s225_url('odds'), 'Cả ngày') . s225_od_note(), 'ttl' => 20);
}

function s225_score_card(array $e): string
{
    $html = '';
    foreach (s225_od_scores($e['cs'], 5) as $score => $p) {
        $html .= '<li><b>' . esc_html((string) $score) . '</b><meter min="0" max="25" value="' . round($p, 1) . '">' . round($p, 1) . '%</meter><span>' . s225_number($p, 1) . '%</span></li>';
    }
    return '<article class="s225-guess" data-find="' . esc_attr(remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name']))) . '">' . s225_ui_event($e) . '<ol class="s225-guess-list">' . $html . '</ol></article>';
}

function s225_view_scores(array $args, string $tail): ?array
{
    $day = s225_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s225_od_day($day);
    $items = array_slice(array_values(array_filter($list['items'], fn ($e) => count($e['cs']) > 7)), 0, 30);
    $first = $items ? array_shift($items) : null;
    return array(
        'html' => s225_day_nav(s225_view()['key'] ?: s225_view_key('scores'), $day, 0, 4) . s225_stamp($list)
            . ($first ? '<section class="s225-focus">' . s225_ui_event($first) . s225_od_matrix($first) . '</section><div class="s225-guesses">' . implode('', array_map('s225_score_card', $items)) . '</div><p class="s225-pointer">Phần trăm quy đổi từ giá tỷ số chính xác. Tỷ số dễ xảy ra nhất thường cũng chỉ khoảng một trên tám.</p>' : s225_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Nguồn chưa có giá tỷ số cho ngày này.')) . s225_od_note(),
        'index' => (bool) $first, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán tỷ số ' . s225_weekday($day) . ' ' . s225_time('d/m/Y', s225_day_ts($day)), 'lead' => 'Các tỷ số có xác suất cao nhất của từng trận.') : array());
}

function s225_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s225_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s225_od_join($e);
    $sheet = s225_od_sheet($pre);
    return ($run ? s225_section('Giá trong trận', s225_od_live_card($run)) : '')
        . s225_section('Giá trước trận', $sheet === '' ? '' : s225_od_formats() . $sheet . ($pre['priced'] ? '<p class="s225-pointer">Giá đọc lúc ' . s225_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s225_section('Xác suất đổi theo giờ', s225_od_chart($pre))
        . s225_section('Các mốc chấp gần nhất', s225_od_ladder($pre, 'ah')) . s225_section('Các mốc tài xỉu gần nhất', s225_od_ladder($pre, 'ou'))
        . s225_section('Giá theo từng nguồn', s225_od_sources($pre)) . s225_section('Ma trận tỷ số', s225_od_matrix($pre));
}
