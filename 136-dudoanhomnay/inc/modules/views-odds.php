<?php
defined('ABSPATH') || exit;

function s237_view_odds(array $args, string $tail): ?array
{
    $day = s237_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s237_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s237_view()['key'] ?: s237_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s237_day_nav($key, $day, 0, 4) . s237_live('odds', s237_stamp($list) . s237_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s237_small_first(S237_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s237-notehint">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s237_small_first(S237_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s237_day(), $day) . s237_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s237_weekday($day) . ' ' . s237_time('d/m/Y', s237_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s237_score_card(array $e): string
{
    $html = '';
    foreach (s237_od_scores($e['cs'], 5) as $score => $p) {
        $html .= '<li><b>' . esc_html((string) $score) . '</b><meter min="0" max="25" value="' . round($p, 1) . '">' . round($p, 1) . '%</meter><span>' . s237_number($p, 1) . '%</span></li>';
    }
    return '<article class="s237-guess" data-find="' . esc_attr(remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name']))) . '">' . s237_ui_event($e) . '<ol class="s237-guess-list">' . $html . '</ol></article>';
}

function s237_view_scores(array $args, string $tail): ?array
{
    $day = s237_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s237_od_day($day);
    $items = array_slice(array_values(array_filter($list['items'], fn ($e) => count($e['cs']) > 7)), 0, 30);
    $first = $items ? array_shift($items) : null;
    return array(
        'html' => s237_day_nav(s237_view()['key'] ?: s237_view_key('scores'), $day, 0, 4) . s237_stamp($list)
            . ($first ? '<section class="s237-focus">' . s237_ui_event($first) . s237_od_matrix($first) . '</section><div class="s237-guesses">' . implode('', array_map('s237_score_card', $items)) . '</div><p class="s237-notehint">Phần trăm quy đổi từ giá tỷ số chính xác. Tỷ số dễ xảy ra nhất thường cũng chỉ khoảng một trên tám.</p>' : s237_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Nguồn chưa có giá tỷ số cho ngày này.')) . s237_od_note(),
        'index' => (bool) $first, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán tỷ số ' . s237_weekday($day) . ' ' . s237_time('d/m/Y', s237_day_ts($day)), 'lead' => 'Các tỷ số có xác suất cao nhất của từng trận.') : array());
}

function s237_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s237_od_join($m['event']);
    $facts = s237_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s237-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s237_icon('go', 16) . '</a>' : '';
    return '<article class="s237-brief">' . s237_ui_event($e) . s237_od_sheet($e, $markets) . ($e['chance'] ? s237_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s237-notehint">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s237_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s237_focus(8);
    $rest = s237_od_next(30);
    return array(
        'html' => s237_stamp($list) . ($list['items'] ? '<div class="s237-briefs">' . implode('', array_map(fn ($m) => s237_tip($m), $list['items'])) . '</div>' : s237_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s237_section('Các trận khác có giá', $rest['items'] ? s237_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s237_url('odds'), 'Cả ngày') . s237_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s237_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s237_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s237_od_join($e);
    $sheet = s237_od_sheet($pre);
    return ($run ? s237_section('Giá trong trận', s237_od_live_card($run)) : '')
        . s237_section('Giá trước trận', $sheet === '' ? '' : s237_od_formats() . $sheet . ($pre['priced'] ? '<p class="s237-notehint">Giá đọc lúc ' . s237_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s237_section('Xác suất đổi theo giờ', s237_od_chart($pre))
        . s237_section('Các mốc chấp gần nhất', s237_od_ladder($pre, 'ah')) . s237_section('Các mốc tài xỉu gần nhất', s237_od_ladder($pre, 'ou'))
        . s237_section('Giá theo từng nguồn', s237_od_sources($pre)) . s237_section('Ma trận tỷ số', s237_od_matrix($pre));
}
