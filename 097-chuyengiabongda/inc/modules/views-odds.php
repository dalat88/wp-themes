<?php
defined('ABSPATH') || exit;

function s233_score_card(array $e): string
{
    $html = '';
    foreach (s233_od_scores($e['cs'], 5) as $score => $p) {
        $html .= '<li><b>' . esc_html((string) $score) . '</b><meter min="0" max="25" value="' . round($p, 1) . '">' . round($p, 1) . '%</meter><span>' . s233_number($p, 1) . '%</span></li>';
    }
    return '<article class="s233-guess" data-find="' . esc_attr(remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name']))) . '">' . s233_ui_event($e) . '<ol class="s233-guess-list">' . $html . '</ol></article>';
}

function s233_view_scores(array $args, string $tail): ?array
{
    $day = s233_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $list = s233_od_day($day);
    $items = array_slice(array_values(array_filter($list['items'], fn ($e) => count($e['cs']) > 7)), 0, 30);
    $first = $items ? array_shift($items) : null;
    return array(
        'html' => s233_day_nav(s233_view()['key'] ?: s233_view_key('scores'), $day, 0, 4) . s233_stamp($list)
            . ($first ? '<section class="s233-focus">' . s233_ui_event($first) . s233_od_matrix($first) . '</section><div class="s233-guesses">' . implode('', array_map('s233_score_card', $items)) . '</div><p class="s233-clue">Phần trăm quy đổi từ giá tỷ số chính xác. Tỷ số dễ xảy ra nhất thường cũng chỉ khoảng một trên tám.</p>' : s233_state(array('state' => $list['state'] === 'ok' ? 'empty' : $list['state'], 'at' => $list['at']), 'Nguồn chưa có giá tỷ số cho ngày này.')) . s233_od_note(),
        'index' => (bool) $first, 'ttl' => 600,
    ) + ($tail !== '' ? array('title' => 'Dự đoán tỷ số ' . s233_weekday($day) . ' ' . s233_time('d/m/Y', s233_day_ts($day)), 'lead' => 'Các tỷ số có xác suất cao nhất của từng trận.') : array());
}

function s233_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s233_od_join($m['event']);
    $facts = s233_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s233-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s233_icon('go', 16) . '</a>' : '';
    return '<article class="s233-brief">' . s233_ui_event($e) . s233_od_sheet($e, $markets) . ($e['chance'] ? s233_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s233-clue">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s233_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s233_focus(8);
    $rest = s233_od_next(30);
    return array(
        'html' => s233_stamp($list) . ($list['items'] ? '<div class="s233-briefs">' . implode('', array_map(fn ($m) => s233_tip($m), $list['items'])) . '</div>' : s233_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s233_section('Các trận khác có giá', $rest['items'] ? s233_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s233_url('odds'), 'Cả ngày') . s233_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s233_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s233_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s233_od_join($e);
    $sheet = s233_od_sheet($pre);
    return ($run ? s233_section('Giá trong trận', s233_od_live_card($run)) : '')
        . s233_section('Giá trước trận', $sheet === '' ? '' : s233_od_formats() . $sheet . ($pre['priced'] ? '<p class="s233-clue">Giá đọc lúc ' . s233_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s233_section('Xác suất đổi theo giờ', s233_od_chart($pre))
        . s233_section('Các mốc chấp gần nhất', s233_od_ladder($pre, 'ah')) . s233_section('Các mốc tài xỉu gần nhất', s233_od_ladder($pre, 'ou'))
        . s233_section('Giá theo từng nguồn', s233_od_sources($pre)) . s233_section('Ma trận tỷ số', s233_od_matrix($pre));
}
