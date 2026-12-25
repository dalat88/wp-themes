<?php
defined('ABSPATH') || exit;

function s222_view_odds(array $args, string $tail): ?array
{
    $day = s222_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s222_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s222_view()['key'] ?: s222_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s222_day_nav($key, $day, 0, 4) . s222_live('odds', s222_stamp($list) . s222_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s222_small_first(S222_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s222-clue">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s222_small_first(S222_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s222_day(), $day) . s222_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s222_weekday($day) . ' ' . s222_time('d/m/Y', s222_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s222_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s222_od_live();
    $next = s222_od_next(12, 8);
    $html = $live['items'] ? '<div class="s222-prices-tools">' . s222_od_formats() . '</div><div class="s222-runs">' . implode('', array_map('s222_od_live_card', $live['items'])) . '</div>' : s222_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s222_live('run', s222_stamp($live) . $html) . s222_section('Giá trước trận của các trận sắp đá', $next['items'] ? s222_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s222_url('odds'), 'Cả ngày') . s222_od_note(), 'ttl' => 20);
}

function s222_od_move_row(array $e): string
{
    $m = $e['move'];
    $who = array($e['home']['name'], 'Hoà', $e['away']['name'])[$m['side']];
    return '<article class="s222-nudge"' . s222_event_attrs($e) . '>' . s222_od_teams($e) . '<p class="s222-nudge-say"><b>' . esc_html($who) . '</b> từ ' . s222_number($m['was'][$m['side']], 1) . '% lên ' . s222_number($m['now'][$m['side']], 1) . '%</p><span class="s222-nudge-points">+' . s222_number($m['points'], 1) . '</span>' . s222_od_cell('mw', $e) . '</article>';
}

function s222_view_odds_moves(array $args, string $tail): ?array
{
    $day = s222_day_tail($tail, 0, 2);
    if ($day === '') {
        return null;
    }
    $list = s222_od_day($day);
    $moves = s222_od_moves($list['items'], 30);
    return array(
        'html' => s222_day_nav(s222_view()['key'] ?: s222_view_key('odds-moves'), $day, 0, 2) . s222_live('moves', s222_stamp($list) . ($moves ? '<p class="s222-clue">Mỗi dòng so giá mở cửa với giá hiện tại, đổi ra xác suất đã bỏ phần lợi nhuận. Số bên phải là số điểm phần trăm tăng thêm.</p><div class="s222-moves">' . implode('', array_map('s222_od_move_row', $moves)) . '</div>' : s222_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Chưa có trận nào đổi giá đáng kể so với lúc mở cửa.')), $day === s222_day(), $day) . s222_od_note(),
        'index' => (bool) $moves, 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => 'Biến động giá ' . s222_weekday($day) . ' ' . s222_time('d/m/Y', s222_day_ts($day))) : array());
}

function s222_view_odds_compare(array $args, string $tail): ?array
{
    $day = s222_day_tail($tail, 0, 3);
    if ($day === '') {
        return null;
    }
    $list = s222_od_day($day, 12);
    $html = '';
    foreach (array_slice($list['items'], 0, 24) as $e) {
        $table = s222_od_sources($e);
        $html .= $table === '' ? '' : '<section class="s222-focus">' . s222_ui_event($e) . $table . '</section>';
    }
    return array(
        'html' => s222_day_nav(s222_view()['key'] ?: s222_view_key('odds-compare'), $day, 0, 3) . s222_stamp($list) . ($html !== '' ? '<div class="s222-prices-tools">' . s222_od_formats() . '</div><p class="s222-clue">Ô được tô là giá cao nhất cho cửa đó. Tên nguồn được ẩn vì trang không giới thiệu nơi nhận cược.</p>' . $html : s222_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Chưa có trận nào có từ hai nguồn giá.')) . s222_od_note(),
        'index' => $html !== '', 'ttl' => 300,
    ) + ($tail !== '' ? array('title' => 'So sánh giá ' . s222_weekday($day) . ' ' . s222_time('d/m/Y', s222_day_ts($day))) : array());
}

function s222_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s222_od_join($m['event']);
    $facts = s222_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s222-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s222_icon('go', 16) . '</a>' : '';
    return '<article class="s222-brief">' . s222_ui_event($e) . s222_od_sheet($e, $markets) . ($e['chance'] ? s222_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s222-clue">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s222_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s222_focus(8);
    $rest = s222_od_next(30);
    return array(
        'html' => s222_stamp($list) . ($list['items'] ? '<div class="s222-briefs">' . implode('', array_map(fn ($m) => s222_tip($m), $list['items'])) . '</div>' : s222_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s222_section('Các trận khác có giá', $rest['items'] ? s222_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s222_url('odds'), 'Cả ngày') . s222_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s222_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s222_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s222_od_join($e);
    $sheet = s222_od_sheet($pre);
    return ($run ? s222_section('Giá trong trận', s222_od_live_card($run)) : '')
        . s222_section('Giá trước trận', $sheet === '' ? '' : s222_od_formats() . $sheet . ($pre['priced'] ? '<p class="s222-clue">Giá đọc lúc ' . s222_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s222_section('Xác suất đổi theo giờ', s222_od_chart($pre))
        . s222_section('Các mốc chấp gần nhất', s222_od_ladder($pre, 'ah')) . s222_section('Các mốc tài xỉu gần nhất', s222_od_ladder($pre, 'ou'))
        . s222_section('Giá theo từng nguồn', s222_od_sources($pre)) . s222_section('Ma trận tỷ số', s222_od_matrix($pre));
}
