<?php
defined('ABSPATH') || exit;

function s214_view_odds(array $args, string $tail): ?array
{
    $day = s214_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s214_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s214_view()['key'] ?: s214_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s214_day_nav($key, $day, 0, 4) . s214_live('odds', s214_stamp($list) . s214_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s214_small_first(S214_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s214-pointer">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s214_small_first(S214_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s214_day(), $day) . s214_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s214_weekday($day) . ' ' . s214_time('d/m/Y', s214_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s214_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s214_od_join($m['event']);
    $facts = s214_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s214-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s214_icon('go', 16) . '</a>' : '';
    return '<article class="s214-brief">' . s214_ui_event($e) . s214_od_sheet($e, $markets) . ($e['chance'] ? s214_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s214-pointer">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s214_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s214_focus(8);
    $rest = s214_od_next(30);
    return array(
        'html' => s214_stamp($list) . ($list['items'] ? '<div class="s214-briefs">' . implode('', array_map(fn ($m) => s214_tip($m), $list['items'])) . '</div>' : s214_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s214_section('Các trận khác có giá', $rest['items'] ? s214_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s214_url('odds'), 'Cả ngày') . s214_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s214_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s214_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s214_od_join($e);
    $sheet = s214_od_sheet($pre);
    return ($run ? s214_section('Giá trong trận', s214_od_live_card($run)) : '')
        . s214_section('Giá trước trận', $sheet === '' ? '' : s214_od_formats() . $sheet . ($pre['priced'] ? '<p class="s214-pointer">Giá đọc lúc ' . s214_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s214_section('Xác suất đổi theo giờ', s214_od_chart($pre))
        . s214_section('Các mốc chấp gần nhất', s214_od_ladder($pre, 'ah')) . s214_section('Các mốc tài xỉu gần nhất', s214_od_ladder($pre, 'ou'))
        . s214_section('Giá theo từng nguồn', s214_od_sources($pre)) . s214_section('Ma trận tỷ số', s214_od_matrix($pre));
}
