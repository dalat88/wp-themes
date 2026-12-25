<?php
defined('ABSPATH') || exit;

function s229_view_odds(array $args, string $tail): ?array
{
    $day = s229_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s229_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s229_view()['key'] ?: s229_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s229_day_nav($key, $day, 0, 4) . s229_live('odds', s229_stamp($list) . s229_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s229_small_first(S229_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s229-guideline">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s229_small_first(S229_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s229_day(), $day) . s229_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s229_weekday($day) . ' ' . s229_time('d/m/Y', s229_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s229_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s229_od_live();
    $next = s229_od_next(12, 8);
    $html = $live['items'] ? '<div class="s229-pricebox-tools">' . s229_od_formats() . '</div><div class="s229-runs">' . implode('', array_map('s229_od_live_card', $live['items'])) . '</div>' : s229_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s229_live('run', s229_stamp($live) . $html) . s229_section('Giá trước trận của các trận sắp đá', $next['items'] ? s229_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s229_url('odds'), 'Cả ngày') . s229_od_note(), 'ttl' => 20);
}

function s229_od_move_row(array $e): string
{
    $m = $e['move'];
    $who = array($e['home']['name'], 'Hoà', $e['away']['name'])[$m['side']];
    return '<article class="s229-travel"' . s229_event_attrs($e) . '>' . s229_od_teams($e) . '<p class="s229-travel-say"><b>' . esc_html($who) . '</b> từ ' . s229_number($m['was'][$m['side']], 1) . '% lên ' . s229_number($m['now'][$m['side']], 1) . '%</p><span class="s229-travel-points">+' . s229_number($m['points'], 1) . '</span>' . s229_od_cell('mw', $e) . '</article>';
}

function s229_view_odds_moves(array $args, string $tail): ?array
{
    $day = s229_day_tail($tail, 0, 2);
    if ($day === '') {
        return null;
    }
    $list = s229_od_day($day);
    $moves = s229_od_moves($list['items'], 30);
    return array(
        'html' => s229_day_nav(s229_view()['key'] ?: s229_view_key('odds-moves'), $day, 0, 2) . s229_live('moves', s229_stamp($list) . ($moves ? '<p class="s229-guideline">Mỗi dòng so giá mở cửa với giá hiện tại, đổi ra xác suất đã bỏ phần lợi nhuận. Số bên phải là số điểm phần trăm tăng thêm.</p><div class="s229-moves">' . implode('', array_map('s229_od_move_row', $moves)) . '</div>' : s229_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Chưa có trận nào đổi giá đáng kể so với lúc mở cửa.')), $day === s229_day(), $day) . s229_od_note(),
        'index' => (bool) $moves, 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => 'Biến động giá ' . s229_weekday($day) . ' ' . s229_time('d/m/Y', s229_day_ts($day))) : array());
}

function s229_view_odds_compare(array $args, string $tail): ?array
{
    $day = s229_day_tail($tail, 0, 3);
    if ($day === '') {
        return null;
    }
    $list = s229_od_day($day, 12);
    $html = '';
    foreach (array_slice($list['items'], 0, 24) as $e) {
        $table = s229_od_sources($e);
        $html .= $table === '' ? '' : '<section class="s229-focus">' . s229_ui_event($e) . $table . '</section>';
    }
    return array(
        'html' => s229_day_nav(s229_view()['key'] ?: s229_view_key('odds-compare'), $day, 0, 3) . s229_stamp($list) . ($html !== '' ? '<div class="s229-pricebox-tools">' . s229_od_formats() . '</div><p class="s229-guideline">Ô được tô là giá cao nhất cho cửa đó. Tên nguồn được ẩn vì trang không giới thiệu nơi nhận cược.</p>' . $html : s229_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Chưa có trận nào có từ hai nguồn giá.')) . s229_od_note(),
        'index' => $html !== '', 'ttl' => 300,
    ) + ($tail !== '' ? array('title' => 'So sánh giá ' . s229_weekday($day) . ' ' . s229_time('d/m/Y', s229_day_ts($day))) : array());
}

function s229_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s229_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s229_od_join($e);
    $sheet = s229_od_sheet($pre);
    return ($run ? s229_section('Giá trong trận', s229_od_live_card($run)) : '')
        . s229_section('Giá trước trận', $sheet === '' ? '' : s229_od_formats() . $sheet . ($pre['priced'] ? '<p class="s229-guideline">Giá đọc lúc ' . s229_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s229_section('Xác suất đổi theo giờ', s229_od_chart($pre))
        . s229_section('Các mốc chấp gần nhất', s229_od_ladder($pre, 'ah')) . s229_section('Các mốc tài xỉu gần nhất', s229_od_ladder($pre, 'ou'))
        . s229_section('Giá theo từng nguồn', s229_od_sources($pre)) . s229_section('Ma trận tỷ số', s229_od_matrix($pre));
}
