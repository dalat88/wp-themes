<?php
defined('ABSPATH') || exit;

function s223_view_odds(array $args, string $tail): ?array
{
    $day = s223_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s223_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s223_view()['key'] ?: s223_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s223_day_nav($key, $day, 0, 4) . s223_live('odds', s223_stamp($list) . s223_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s223_small_first(S223_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s223-pointer">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s223_small_first(S223_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s223_day(), $day) . s223_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s223_weekday($day) . ' ' . s223_time('d/m/Y', s223_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s223_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s223_od_live();
    $next = s223_od_next(12, 8);
    $html = $live['items'] ? '<div class="s223-prices-tools">' . s223_od_formats() . '</div><div class="s223-runs">' . implode('', array_map('s223_od_live_card', $live['items'])) . '</div>' : s223_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s223_live('run', s223_stamp($live) . $html) . s223_section('Giá trước trận của các trận sắp đá', $next['items'] ? s223_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s223_url('odds'), 'Cả ngày') . s223_od_note(), 'ttl' => 20);
}

function s223_od_move_row(array $e): string
{
    $m = $e['move'];
    $who = array($e['home']['name'], 'Hoà', $e['away']['name'])[$m['side']];
    return '<article class="s223-nudge"' . s223_event_attrs($e) . '>' . s223_od_teams($e) . '<p class="s223-nudge-say"><b>' . esc_html($who) . '</b> từ ' . s223_number($m['was'][$m['side']], 1) . '% lên ' . s223_number($m['now'][$m['side']], 1) . '%</p><span class="s223-nudge-points">+' . s223_number($m['points'], 1) . '</span>' . s223_od_cell('mw', $e) . '</article>';
}

function s223_view_odds_moves(array $args, string $tail): ?array
{
    $day = s223_day_tail($tail, 0, 2);
    if ($day === '') {
        return null;
    }
    $list = s223_od_day($day);
    $moves = s223_od_moves($list['items'], 30);
    return array(
        'html' => s223_day_nav(s223_view()['key'] ?: s223_view_key('odds-moves'), $day, 0, 2) . s223_live('moves', s223_stamp($list) . ($moves ? '<p class="s223-pointer">Mỗi dòng so giá mở cửa với giá hiện tại, đổi ra xác suất đã bỏ phần lợi nhuận. Số bên phải là số điểm phần trăm tăng thêm.</p><div class="s223-moves">' . implode('', array_map('s223_od_move_row', $moves)) . '</div>' : s223_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Chưa có trận nào đổi giá đáng kể so với lúc mở cửa.')), $day === s223_day(), $day) . s223_od_note(),
        'index' => (bool) $moves, 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => 'Biến động giá ' . s223_weekday($day) . ' ' . s223_time('d/m/Y', s223_day_ts($day))) : array());
}

function s223_score_card(array $e): string
{
    $html = '';
    foreach (s223_od_scores($e['cs'], 5) as $score => $p) {
        $html .= '<li><b>' . esc_html((string) $score) . '</b><meter min="0" max="25" value="' . round($p, 1) . '">' . round($p, 1) . '%</meter><span>' . s223_number($p, 1) . '%</span></li>';
    }
    return '<article class="s223-guess" data-find="' . esc_attr(remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name']))) . '">' . s223_ui_event($e) . '<ol class="s223-guess-list">' . $html . '</ol></article>';
}

function s223_view_scores(array $args, string $tail): ?array
{
    $day = s223_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s223_od_day($day);
    $items = array_slice(array_values(array_filter($list['items'], fn ($e) => count($e['cs']) > 7)), 0, 30);
    $first = $items ? array_shift($items) : null;
    return array(
        'html' => s223_day_nav(s223_view()['key'] ?: s223_view_key('scores'), $day, 0, 4) . s223_stamp($list)
            . ($first ? '<section class="s223-focus">' . s223_ui_event($first) . s223_od_matrix($first) . '</section><div class="s223-guesses">' . implode('', array_map('s223_score_card', $items)) . '</div><p class="s223-pointer">Phần trăm quy đổi từ giá tỷ số chính xác. Tỷ số dễ xảy ra nhất thường cũng chỉ khoảng một trên tám.</p>' : s223_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Nguồn chưa có giá tỷ số cho ngày này.')) . s223_od_note(),
        'index' => (bool) $first, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán tỷ số ' . s223_weekday($day) . ' ' . s223_time('d/m/Y', s223_day_ts($day)), 'lead' => 'Các tỷ số có xác suất cao nhất của từng trận.') : array());
}

function s223_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s223_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s223_od_join($e);
    $sheet = s223_od_sheet($pre);
    return ($run ? s223_section('Giá trong trận', s223_od_live_card($run)) : '')
        . s223_section('Giá trước trận', $sheet === '' ? '' : s223_od_formats() . $sheet . ($pre['priced'] ? '<p class="s223-pointer">Giá đọc lúc ' . s223_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s223_section('Xác suất đổi theo giờ', s223_od_chart($pre))
        . s223_section('Các mốc chấp gần nhất', s223_od_ladder($pre, 'ah')) . s223_section('Các mốc tài xỉu gần nhất', s223_od_ladder($pre, 'ou'))
        . s223_section('Giá theo từng nguồn', s223_od_sources($pre)) . s223_section('Ma trận tỷ số', s223_od_matrix($pre));
}
