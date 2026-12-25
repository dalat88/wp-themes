<?php
defined('ABSPATH') || exit;

function s227_view_odds(array $args, string $tail): ?array
{
    $day = s227_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s227_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s227_view()['key'] ?: s227_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s227_day_nav($key, $day, 0, 4) . s227_live('odds', s227_stamp($list) . s227_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s227_small_first(S227_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s227-clue">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s227_small_first(S227_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s227_day(), $day) . s227_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s227_weekday($day) . ' ' . s227_time('d/m/Y', s227_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s227_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s227_od_live();
    $next = s227_od_next(12, 8);
    $html = $live['items'] ? '<div class="s227-prices-tools">' . s227_od_formats() . '</div><div class="s227-runs">' . implode('', array_map('s227_od_live_card', $live['items'])) . '</div>' : s227_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s227_live('run', s227_stamp($live) . $html) . s227_section('Giá trước trận của các trận sắp đá', $next['items'] ? s227_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s227_url('odds'), 'Cả ngày') . s227_od_note(), 'ttl' => 20);
}

function s227_od_move_row(array $e): string
{
    $m = $e['move'];
    $who = array($e['home']['name'], 'Hoà', $e['away']['name'])[$m['side']];
    return '<article class="s227-shiftto"' . s227_event_attrs($e) . '>' . s227_od_teams($e) . '<p class="s227-shiftto-say"><b>' . esc_html($who) . '</b> từ ' . s227_number($m['was'][$m['side']], 1) . '% lên ' . s227_number($m['now'][$m['side']], 1) . '%</p><span class="s227-shiftto-points">+' . s227_number($m['points'], 1) . '</span>' . s227_od_cell('mw', $e) . '</article>';
}

function s227_view_odds_moves(array $args, string $tail): ?array
{
    $day = s227_day_tail($tail, 0, 2);
    if ($day === '') {
        return null;
    }
    $list = s227_od_day($day);
    $moves = s227_od_moves($list['items'], 30);
    return array(
        'html' => s227_day_nav(s227_view()['key'] ?: s227_view_key('odds-moves'), $day, 0, 2) . s227_live('moves', s227_stamp($list) . ($moves ? '<p class="s227-clue">Mỗi dòng so giá mở cửa với giá hiện tại, đổi ra xác suất đã bỏ phần lợi nhuận. Số bên phải là số điểm phần trăm tăng thêm.</p><div class="s227-moves">' . implode('', array_map('s227_od_move_row', $moves)) . '</div>' : s227_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Chưa có trận nào đổi giá đáng kể so với lúc mở cửa.')), $day === s227_day(), $day) . s227_od_note(),
        'index' => (bool) $moves, 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => 'Biến động giá ' . s227_weekday($day) . ' ' . s227_time('d/m/Y', s227_day_ts($day))) : array());
}

function s227_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s227_od_join($m['event']);
    $facts = s227_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s227-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s227_icon('go', 16) . '</a>' : '';
    return '<article class="s227-brief">' . s227_ui_event($e) . s227_od_sheet($e, $markets) . ($e['chance'] ? s227_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s227-clue">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s227_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s227_focus(8);
    $rest = s227_od_next(30);
    return array(
        'html' => s227_stamp($list) . ($list['items'] ? '<div class="s227-briefs">' . implode('', array_map(fn ($m) => s227_tip($m), $list['items'])) . '</div>' : s227_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s227_section('Các trận khác có giá', $rest['items'] ? s227_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s227_url('odds'), 'Cả ngày') . s227_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s227_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s227_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s227_od_join($e);
    $sheet = s227_od_sheet($pre);
    return ($run ? s227_section('Giá trong trận', s227_od_live_card($run)) : '')
        . s227_section('Giá trước trận', $sheet === '' ? '' : s227_od_formats() . $sheet . ($pre['priced'] ? '<p class="s227-clue">Giá đọc lúc ' . s227_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s227_section('Xác suất đổi theo giờ', s227_od_chart($pre))
        . s227_section('Các mốc chấp gần nhất', s227_od_ladder($pre, 'ah')) . s227_section('Các mốc tài xỉu gần nhất', s227_od_ladder($pre, 'ou'))
        . s227_section('Giá theo từng nguồn', s227_od_sources($pre)) . s227_section('Ma trận tỷ số', s227_od_matrix($pre));
}
