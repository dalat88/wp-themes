<?php
defined('ABSPATH') || exit;

function s226_view_odds(array $args, string $tail): ?array
{
    $day = s226_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s226_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s226_view()['key'] ?: s226_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s226_day_nav($key, $day, 0, 4) . s226_live('odds', s226_stamp($list) . s226_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s226_small_first(S226_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s226-notehint">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s226_small_first(S226_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s226_day(), $day) . s226_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s226_weekday($day) . ' ' . s226_time('d/m/Y', s226_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s226_od_move_row(array $e): string
{
    $m = $e['move'];
    $who = array($e['home']['name'], 'Hoà', $e['away']['name'])[$m['side']];
    return '<article class="s226-motion"' . s226_event_attrs($e) . '>' . s226_od_teams($e) . '<p class="s226-motion-say"><b>' . esc_html($who) . '</b> từ ' . s226_number($m['was'][$m['side']], 1) . '% lên ' . s226_number($m['now'][$m['side']], 1) . '%</p><span class="s226-motion-points">+' . s226_number($m['points'], 1) . '</span>' . s226_od_cell('mw', $e) . '</article>';
}

function s226_view_odds_moves(array $args, string $tail): ?array
{
    $day = s226_day_tail($tail, 0, 2);
    if ($day === '') {
        return null;
    }
    $list = s226_od_day($day);
    $moves = s226_od_moves($list['items'], 30);
    return array(
        'html' => s226_day_nav(s226_view()['key'] ?: s226_view_key('odds-moves'), $day, 0, 2) . s226_live('moves', s226_stamp($list) . ($moves ? '<p class="s226-notehint">Mỗi dòng so giá mở cửa với giá hiện tại, đổi ra xác suất đã bỏ phần lợi nhuận. Số bên phải là số điểm phần trăm tăng thêm.</p><div class="s226-moves">' . implode('', array_map('s226_od_move_row', $moves)) . '</div>' : s226_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Chưa có trận nào đổi giá đáng kể so với lúc mở cửa.')), $day === s226_day(), $day) . s226_od_note(),
        'index' => (bool) $moves, 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => 'Biến động giá ' . s226_weekday($day) . ' ' . s226_time('d/m/Y', s226_day_ts($day))) : array());
}

function s226_view_odds_compare(array $args, string $tail): ?array
{
    $day = s226_day_tail($tail, 0, 3);
    if ($day === '') {
        return null;
    }
    $list = s226_od_day($day, 12);
    $html = '';
    foreach (array_slice($list['items'], 0, 24) as $e) {
        $table = s226_od_sources($e);
        $html .= $table === '' ? '' : '<section class="s226-focus">' . s226_ui_event($e) . $table . '</section>';
    }
    return array(
        'html' => s226_day_nav(s226_view()['key'] ?: s226_view_key('odds-compare'), $day, 0, 3) . s226_stamp($list) . ($html !== '' ? '<div class="s226-chances-tools">' . s226_od_formats() . '</div><p class="s226-notehint">Ô được tô là giá cao nhất cho cửa đó. Tên nguồn được ẩn vì trang không giới thiệu nơi nhận cược.</p>' . $html : s226_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Chưa có trận nào có từ hai nguồn giá.')) . s226_od_note(),
        'index' => $html !== '', 'ttl' => 300,
    ) + ($tail !== '' ? array('title' => 'So sánh giá ' . s226_weekday($day) . ' ' . s226_time('d/m/Y', s226_day_ts($day))) : array());
}

function s226_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s226_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s226_od_join($e);
    $sheet = s226_od_sheet($pre);
    return ($run ? s226_section('Giá trong trận', s226_od_live_card($run)) : '')
        . s226_section('Giá trước trận', $sheet === '' ? '' : s226_od_formats() . $sheet . ($pre['priced'] ? '<p class="s226-notehint">Giá đọc lúc ' . s226_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s226_section('Xác suất đổi theo giờ', s226_od_chart($pre))
        . s226_section('Các mốc chấp gần nhất', s226_od_ladder($pre, 'ah')) . s226_section('Các mốc tài xỉu gần nhất', s226_od_ladder($pre, 'ou'))
        . s226_section('Giá theo từng nguồn', s226_od_sources($pre)) . s226_section('Ma trận tỷ số', s226_od_matrix($pre));
}
