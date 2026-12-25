<?php
defined('ABSPATH') || exit;

function s230_view_odds(array $args, string $tail): ?array
{
    $day = s230_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s230_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s230_view()['key'] ?: s230_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s230_day_nav($key, $day, 0, 4) . s230_live('odds', s230_stamp($list) . s230_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s230_small_first(S230_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s230-helpline">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s230_small_first(S230_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s230_day(), $day) . s230_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s230_weekday($day) . ' ' . s230_time('d/m/Y', s230_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s230_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s230_od_live();
    $next = s230_od_next(12, 8);
    $html = $live['items'] ? '<div class="s230-pricebox-tools">' . s230_od_formats() . '</div><div class="s230-runs">' . implode('', array_map('s230_od_live_card', $live['items'])) . '</div>' : s230_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s230_live('run', s230_stamp($live) . $html) . s230_section('Giá trước trận của các trận sắp đá', $next['items'] ? s230_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s230_url('odds'), 'Cả ngày') . s230_od_note(), 'ttl' => 20);
}

function s230_score_card(array $e): string
{
    $html = '';
    foreach (s230_od_scores($e['cs'], 5) as $score => $p) {
        $html .= '<li><b>' . esc_html((string) $score) . '</b><meter min="0" max="25" value="' . round($p, 1) . '">' . round($p, 1) . '%</meter><span>' . s230_number($p, 1) . '%</span></li>';
    }
    return '<article class="s230-guess" data-find="' . esc_attr(remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name']))) . '">' . s230_ui_event($e) . '<ol class="s230-guess-list">' . $html . '</ol></article>';
}

function s230_view_scores(array $args, string $tail): ?array
{
    $day = s230_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s230_od_day($day);
    $items = array_slice(array_values(array_filter($list['items'], fn ($e) => count($e['cs']) > 7)), 0, 30);
    $first = $items ? array_shift($items) : null;
    return array(
        'html' => s230_day_nav(s230_view()['key'] ?: s230_view_key('scores'), $day, 0, 4) . s230_stamp($list)
            . ($first ? '<section class="s230-focus">' . s230_ui_event($first) . s230_od_matrix($first) . '</section><div class="s230-guesses">' . implode('', array_map('s230_score_card', $items)) . '</div><p class="s230-helpline">Phần trăm quy đổi từ giá tỷ số chính xác. Tỷ số dễ xảy ra nhất thường cũng chỉ khoảng một trên tám.</p>' : s230_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Nguồn chưa có giá tỷ số cho ngày này.')) . s230_od_note(),
        'index' => (bool) $first, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán tỷ số ' . s230_weekday($day) . ' ' . s230_time('d/m/Y', s230_day_ts($day)), 'lead' => 'Các tỷ số có xác suất cao nhất của từng trận.') : array());
}

function s230_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s230_od_join($m['event']);
    $facts = s230_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s230-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s230_icon('go', 16) . '</a>' : '';
    return '<article class="s230-brief">' . s230_ui_event($e) . s230_od_sheet($e, $markets) . ($e['chance'] ? s230_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s230-helpline">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s230_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s230_focus(8);
    $rest = s230_od_next(30);
    return array(
        'html' => s230_stamp($list) . ($list['items'] ? '<div class="s230-briefs">' . implode('', array_map(fn ($m) => s230_tip($m), $list['items'])) . '</div>' : s230_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s230_section('Các trận khác có giá', $rest['items'] ? s230_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s230_url('odds'), 'Cả ngày') . s230_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s230_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s230_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s230_od_join($e);
    $sheet = s230_od_sheet($pre);
    return ($run ? s230_section('Giá trong trận', s230_od_live_card($run)) : '')
        . s230_section('Giá trước trận', $sheet === '' ? '' : s230_od_formats() . $sheet . ($pre['priced'] ? '<p class="s230-helpline">Giá đọc lúc ' . s230_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s230_section('Xác suất đổi theo giờ', s230_od_chart($pre))
        . s230_section('Các mốc chấp gần nhất', s230_od_ladder($pre, 'ah')) . s230_section('Các mốc tài xỉu gần nhất', s230_od_ladder($pre, 'ou'))
        . s230_section('Giá theo từng nguồn', s230_od_sources($pre)) . s230_section('Ma trận tỷ số', s230_od_matrix($pre));
}
