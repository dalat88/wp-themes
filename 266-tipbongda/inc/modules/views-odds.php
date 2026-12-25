<?php
defined('ABSPATH') || exit;

function s235_view_odds(array $args, string $tail): ?array
{
    $day = s235_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s235_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s235_view()['key'] ?: s235_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s235_day_nav($key, $day, 0, 4) . s235_live('odds', s235_stamp($list) . s235_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s235_small_first(S235_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s235-guideline">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s235_small_first(S235_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s235_day(), $day) . s235_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s235_weekday($day) . ' ' . s235_time('d/m/Y', s235_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s235_score_card(array $e): string
{
    $html = '';
    foreach (s235_od_scores($e['cs'], 5) as $score => $p) {
        $html .= '<li><b>' . esc_html((string) $score) . '</b><meter min="0" max="25" value="' . round($p, 1) . '">' . round($p, 1) . '%</meter><span>' . s235_number($p, 1) . '%</span></li>';
    }
    return '<article class="s235-guess" data-find="' . esc_attr(remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name']))) . '">' . s235_ui_event($e) . '<ol class="s235-guess-list">' . $html . '</ol></article>';
}

function s235_view_scores(array $args, string $tail): ?array
{
    $day = s235_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s235_od_day($day);
    $items = array_slice(array_values(array_filter($list['items'], fn ($e) => count($e['cs']) > 7)), 0, 30);
    $first = $items ? array_shift($items) : null;
    return array(
        'html' => s235_day_nav(s235_view()['key'] ?: s235_view_key('scores'), $day, 0, 4) . s235_stamp($list)
            . ($first ? '<section class="s235-focus">' . s235_ui_event($first) . s235_od_matrix($first) . '</section><div class="s235-guesses">' . implode('', array_map('s235_score_card', $items)) . '</div><p class="s235-guideline">Phần trăm quy đổi từ giá tỷ số chính xác. Tỷ số dễ xảy ra nhất thường cũng chỉ khoảng một trên tám.</p>' : s235_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Nguồn chưa có giá tỷ số cho ngày này.')) . s235_od_note(),
        'index' => (bool) $first, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán tỷ số ' . s235_weekday($day) . ' ' . s235_time('d/m/Y', s235_day_ts($day)), 'lead' => 'Các tỷ số có xác suất cao nhất của từng trận.') : array());
}

function s235_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s235_od_join($m['event']);
    $facts = s235_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s235-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s235_icon('go', 16) . '</a>' : '';
    return '<article class="s235-brief">' . s235_ui_event($e) . s235_od_sheet($e, $markets) . ($e['chance'] ? s235_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s235-guideline">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s235_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s235_focus(8);
    $rest = s235_od_next(30);
    return array(
        'html' => s235_stamp($list) . ($list['items'] ? '<div class="s235-briefs">' . implode('', array_map(fn ($m) => s235_tip($m), $list['items'])) . '</div>' : s235_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s235_section('Các trận khác có giá', $rest['items'] ? s235_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s235_url('odds'), 'Cả ngày') . s235_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s235_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s235_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s235_od_join($e);
    $sheet = s235_od_sheet($pre);
    return ($run ? s235_section('Giá trong trận', s235_od_live_card($run)) : '')
        . s235_section('Giá trước trận', $sheet === '' ? '' : s235_od_formats() . $sheet . ($pre['priced'] ? '<p class="s235-guideline">Giá đọc lúc ' . s235_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s235_section('Xác suất đổi theo giờ', s235_od_chart($pre))
        . s235_section('Các mốc chấp gần nhất', s235_od_ladder($pre, 'ah')) . s235_section('Các mốc tài xỉu gần nhất', s235_od_ladder($pre, 'ou'))
        . s235_section('Giá theo từng nguồn', s235_od_sources($pre)) . s235_section('Ma trận tỷ số', s235_od_matrix($pre));
}
