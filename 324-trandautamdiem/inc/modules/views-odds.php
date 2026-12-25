<?php
defined('ABSPATH') || exit;

function s239_view_odds(array $args, string $tail): ?array
{
    $day = s239_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s239_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s239_view()['key'] ?: s239_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s239_day_nav($key, $day, 0, 4) . s239_live('odds', s239_stamp($list) . s239_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s239_small_first(S239_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s239-clue">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s239_small_first(S239_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s239_day(), $day) . s239_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s239_weekday($day) . ' ' . s239_time('d/m/Y', s239_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s239_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s239_od_join($m['event']);
    $facts = s239_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s239-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s239_icon('go', 16) . '</a>' : '';
    return '<article class="s239-brief">' . s239_ui_event($e) . s239_od_sheet($e, $markets) . ($e['chance'] ? s239_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s239-clue">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s239_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s239_focus(8);
    $rest = s239_od_next(30);
    return array(
        'html' => s239_stamp($list) . ($list['items'] ? '<div class="s239-briefs">' . implode('', array_map(fn ($m) => s239_tip($m), $list['items'])) . '</div>' : s239_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s239_section('Các trận khác có giá', $rest['items'] ? s239_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s239_url('odds'), 'Cả ngày') . s239_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s239_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s239_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s239_od_join($e);
    $sheet = s239_od_sheet($pre);
    return ($run ? s239_section('Giá trong trận', s239_od_live_card($run)) : '')
        . s239_section('Giá trước trận', $sheet === '' ? '' : s239_od_formats() . $sheet . ($pre['priced'] ? '<p class="s239-clue">Giá đọc lúc ' . s239_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s239_section('Xác suất đổi theo giờ', s239_od_chart($pre))
        . s239_section('Các mốc chấp gần nhất', s239_od_ladder($pre, 'ah')) . s239_section('Các mốc tài xỉu gần nhất', s239_od_ladder($pre, 'ou'))
        . s239_section('Giá theo từng nguồn', s239_od_sources($pre)) . s239_section('Ma trận tỷ số', s239_od_matrix($pre));
}
