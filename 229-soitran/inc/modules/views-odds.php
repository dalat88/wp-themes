<?php
defined('ABSPATH') || exit;

function s236_view_odds(array $args, string $tail): ?array
{
    $day = s236_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s236_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s236_view()['key'] ?: s236_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s236_day_nav($key, $day, 0, 4) . s236_live('odds', s236_stamp($list) . s236_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s236_small_first(S236_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s236-clue">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s236_small_first(S236_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s236_day(), $day) . s236_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s236_weekday($day) . ' ' . s236_time('d/m/Y', s236_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s236_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s236_od_join($m['event']);
    $facts = s236_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s236-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s236_icon('go', 16) . '</a>' : '';
    return '<article class="s236-brief">' . s236_ui_event($e) . s236_od_sheet($e, $markets) . ($e['chance'] ? s236_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s236-clue">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s236_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s236_focus(8);
    $rest = s236_od_next(30);
    return array(
        'html' => s236_stamp($list) . ($list['items'] ? '<div class="s236-briefs">' . implode('', array_map(fn ($m) => s236_tip($m), $list['items'])) . '</div>' : s236_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s236_section('Các trận khác có giá', $rest['items'] ? s236_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s236_url('odds'), 'Cả ngày') . s236_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s236_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s236_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s236_od_join($e);
    $sheet = s236_od_sheet($pre);
    return ($run ? s236_section('Giá trong trận', s236_od_live_card($run)) : '')
        . s236_section('Giá trước trận', $sheet === '' ? '' : s236_od_formats() . $sheet . ($pre['priced'] ? '<p class="s236-clue">Giá đọc lúc ' . s236_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s236_section('Xác suất đổi theo giờ', s236_od_chart($pre))
        . s236_section('Các mốc chấp gần nhất', s236_od_ladder($pre, 'ah')) . s236_section('Các mốc tài xỉu gần nhất', s236_od_ladder($pre, 'ou'))
        . s236_section('Giá theo từng nguồn', s236_od_sources($pre)) . s236_section('Ma trận tỷ số', s236_od_matrix($pre));
}
