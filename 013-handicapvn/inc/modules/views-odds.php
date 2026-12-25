<?php
defined('ABSPATH') || exit;

function s224_view_odds(array $args, string $tail): ?array
{
    $day = s224_day_tail($tail, 0, 4);
    if ($day === '') {
        return null;
    }
    $markets = (array) ($args['markets'] ?? array('ah', 'ou', 'mw'));
    $deep = array_diff($markets, array('mw', 'ou', 'btts', 'oe', 'h1_mw')) ? 24 : 0;
    $list = s224_od_day($day, $deep);
    $all = count($list['items']);
    $list['items'] = array_values(array_filter($list['items'], fn ($e) => !empty($e['od'][$markets[0]])));
    $list['state'] = $list['items'] || $list['state'] !== 'ok' ? $list['state'] : 'empty';
    $left = $all - count($list['items']);
    $key = s224_view()['key'] ?: s224_view_key('odds');
    $name = (string) ($args['name'] ?? 'Tỷ lệ kèo');
    return array(
        'html' => s224_day_nav($key, $day, 0, 4) . s224_live('odds', s224_stamp($list) . s224_od_board($list, $markets, $all ? 'Chưa trận nào trong ngày này có giá ' . s224_small_first(S224_MARKETS[$markets[0]][0]) . '. Nguồn hay mở loại này cho các giải lớn, thử chọn ngày khác ở trên.' : 'Nguồn chưa có giá cho ngày này.') . ($left && $list['items'] ? '<p class="s224-notehint">Còn ' . $left . ' trận trong ngày chưa có giá ' . esc_html(s224_small_first(S224_MARKETS[$markets[0]][0])) . '.</p>' : ''), $day === s224_day(), $day) . s224_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 120,
    ) + ($tail !== '' ? array('title' => $name . ' ' . s224_weekday($day) . ' ' . s224_time('d/m/Y', s224_day_ts($day)), 'lead' => count($list['items']) . ' trận có giá, giờ Việt Nam.') : array());
}

function s224_view_odds_live(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $live = s224_od_live();
    $next = s224_od_next(12, 8);
    $html = $live['items'] ? '<div class="s224-prices-tools">' . s224_od_formats() . '</div><div class="s224-runs">' . implode('', array_map('s224_od_live_card', $live['items'])) . '</div>' : s224_state($live, 'Lúc này nguồn không có giá trong trận nào. Giá xuất hiện khi bóng lăn và nguồn mở bảng cho trận đó.');
    return array('html' => s224_live('run', s224_stamp($live) . $html) . s224_section('Giá trước trận của các trận sắp đá', $next['items'] ? s224_od_board($next, array('ah', 'ou', 'mw'), '', 0, false) : '', s224_url('odds'), 'Cả ngày') . s224_od_note(), 'ttl' => 20);
}

function s224_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s224_od_join($m['event']);
    $facts = s224_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s224-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s224_icon('go', 16) . '</a>' : '';
    return '<article class="s224-brief">' . s224_ui_event($e) . s224_od_sheet($e, $markets) . ($e['chance'] ? s224_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s224-notehint">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s224_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s224_focus(8);
    $rest = s224_od_next(30);
    return array(
        'html' => s224_stamp($list) . ($list['items'] ? '<div class="s224-briefs">' . implode('', array_map(fn ($m) => s224_tip($m), $list['items'])) . '</div>' : s224_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s224_section('Các trận khác có giá', $rest['items'] ? s224_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s224_url('odds'), 'Cả ngày') . s224_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s224_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s224_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s224_od_join($e);
    $sheet = s224_od_sheet($pre);
    return ($run ? s224_section('Giá trong trận', s224_od_live_card($run)) : '')
        . s224_section('Giá trước trận', $sheet === '' ? '' : s224_od_formats() . $sheet . ($pre['priced'] ? '<p class="s224-notehint">Giá đọc lúc ' . s224_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s224_section('Xác suất đổi theo giờ', s224_od_chart($pre))
        . s224_section('Các mốc chấp gần nhất', s224_od_ladder($pre, 'ah')) . s224_section('Các mốc tài xỉu gần nhất', s224_od_ladder($pre, 'ou'))
        . s224_section('Giá theo từng nguồn', s224_od_sources($pre)) . s224_section('Ma trận tỷ số', s224_od_matrix($pre));
}
