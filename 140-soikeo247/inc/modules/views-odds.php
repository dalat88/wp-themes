<?php
defined('ABSPATH') || exit;

function s221_view_odds(array $args, string $tail): ?array
{
    $day = s221_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s221_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s221_view()['key'] ?: s221_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s221_day_nav($key, $day, 0, 4) . s221_live('odds', s221_stamp($list) . s221_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s221_small_first(S221_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s221-notehint">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s221_small_first(S221_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s221_day(), $day) . s221_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s221_weekday($day) . ' ' . s221_time('d/m/Y', s221_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s221_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s221_od_live();
    $next = s221_od_next(12, 8);
    $html = $live['items'] ? '<div class="s221-pricebox-tools">' . s221_od_formats() . '</div><div class="s221-runs">' . implode('', array_map('s221_od_live_card', $live['items'])) . '</div>' : s221_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s221_live('run', s221_stamp($live) . $html) . s221_section('Giá trước trận của các trận sắp đá', $next['items'] ? s221_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s221_url('odds'), 'Cả ngày') . s221_od_note(), 'ttl' => 20);
}

function s221_score_card(array $e): string
{
    $html = '';
    foreach (s221_od_scores($e['cs'], 5) as $score => $p) {
        $html .= '<li><b>' . esc_html((string) $score) . '</b><meter min="0" max="25" value="' . round($p, 1) . '">' . round($p, 1) . '%</meter><span>' . s221_number($p, 1) . '%</span></li>';
    }
    return '<article class="s221-guess" data-find="' . esc_attr(remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name']))) . '">' . s221_ui_event($e) . '<ol class="s221-guess-list">' . $html . '</ol></article>';
}

function s221_view_scores(array $args, string $tail): ?array
{
    $day = s221_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s221_od_day($day);
    $items = array_slice(array_values(array_filter($list['items'], fn ($e) => count($e['cs']) > 7)), 0, 30);
    $first = $items ? array_shift($items) : null;
    return array(
        'html' => s221_day_nav(s221_view()['key'] ?: s221_view_key('scores'), $day, 0, 4) . s221_stamp($list)
            . ($first ? '<section class="s221-focus">' . s221_ui_event($first) . s221_od_matrix($first) . '</section><div class="s221-guesses">' . implode('', array_map('s221_score_card', $items)) . '</div><p class="s221-notehint">Phần trăm quy đổi từ giá tỷ số chính xác. Tỷ số dễ xảy ra nhất thường cũng chỉ khoảng một trên tám.</p>' : s221_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Nguồn chưa có giá tỷ số cho ngày này.')) . s221_od_note(),
        'index' => (bool) $first, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán tỷ số ' . s221_weekday($day) . ' ' . s221_time('d/m/Y', s221_day_ts($day)), 'lead' => 'Các tỷ số có xác suất cao nhất của từng trận.') : array());
}

function s221_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s221_focus(8);
    $rest = s221_od_next(30);
    return array(
        'html' => s221_stamp($list) . ($list['items'] ? '<div class="s221-briefs">' . implode('', array_map(fn ($m) => s221_tip($m), $list['items'])) . '</div>' : s221_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s221_section('Các trận khác có giá', $rest['items'] ? s221_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s221_url('odds'), 'Cả ngày') . s221_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s221_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s221_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s221_od_join($e);
    $sheet = s221_od_sheet($pre);
    return ($run ? s221_section('Giá trong trận', s221_od_live_card($run)) : '')
        . s221_section('Giá trước trận', $sheet === '' ? '' : s221_od_formats() . $sheet . ($pre['priced'] ? '<p class="s221-notehint">Giá đọc lúc ' . s221_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s221_section('Xác suất đổi theo giờ', s221_od_chart($pre))
        . s221_section('Các mốc chấp gần nhất', s221_od_ladder($pre, 'ah')) . s221_section('Các mốc tài xỉu gần nhất', s221_od_ladder($pre, 'ou'))
        . s221_section('Giá theo từng nguồn', s221_od_sources($pre)) . s221_section('Ma trận tỷ số', s221_od_matrix($pre));
}
