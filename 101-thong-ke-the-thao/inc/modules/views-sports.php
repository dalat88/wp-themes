<?php
defined('ABSPATH') || exit;

function s199_sport_tabs(array $sports, array $events): string
{
    $n = array_count_values(array_column($events, 'sport'));
    $html = '';
    foreach ($sports as $s) {
        $html .= '<button type="button" data-kind="' . esc_attr($s) . '" aria-pressed="false"' . (empty($n[$s]) ? ' disabled' : '') . '>' . esc_html(S199_SPORTS[$s][0]) . ' <b>' . (int) ($n[$s] ?? 0) . '</b></button>';
    }
    return count($sports) > 1 ? '<div class="s199-kinds" role="group" aria-label="Chọn môn">' . $html . '</div>' : '';
}

function s199_view_sport_day(array $args, string $tail): ?array
{
    $want = (string) ($args['state'] ?? '');
    $day = s199_day_tail($tail, -3, 2);
    if ($day === '') {
        return null;
    }
    $sports = (array) ($args['sports'] ?? S199_SITE['sports']);
    $list = s199_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    if ($want === 'ft' && $tail === '' && !s199_event_pick($list['items'], 'ft')) {
        $day = s199_day(-1);
        $list = s199_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    }
    if ($want !== '') {
        $list = s199_list(s199_event_pick($list['items'], $want), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
    }
    $key = s199_view()['key'];
    $names = implode(', ', array_map(fn ($s) => s199_small_first(S199_SPORTS[$s][0]), $sports));
    $body = $list['items']
        ? '<div class="s199-scoreboard" data-board>' . s199_sport_tabs($sports, $list['items']) . s199_filters($list['items']) . s199_state($list, '') . s199_sport_groups($list['items']) . '<p class="s199-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : ($list['state'] === 'missing' ? s199_gap('Nguồn chưa có ngày này', 'Nguồn chỉ giữ lịch của vài ngày quanh hôm nay. Hãy chọn một ngày gần hơn.') : s199_none($list, 'Nguồn không có trận ' . $names . ' nào trong ' . mb_strtolower(s199_day_label($day)) . '.'));
    return array('html' => s199_day_nav($key, $day, $want === 'ft' ? -2 : -1, $want === 'ft' ? 0 : 1) . s199_live('sport', s199_stamp($list) . $body, $day === s199_day(), $day), 'index' => $tail === '' && (bool) $list['items'], 'ttl' => $day === s199_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => (s199_view()['title'] ?: get_the_title()) . ' ' . s199_weekday($day) . ' ' . s199_time('d/m/Y', s199_day_ts($day)), 'lead' => s199_day_label($day) . ', giờ Việt Nam.') : array());
}

function s199_view_sport_stats(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s199_sp_span(-2, 1, (array) ($args['sports'] ?? S199_SITE['sports']), (string) ($args['league'] ?? ''));
    $n = s199_event_counts($list['items']);
    return array('html' => s199_stamp($list) . ($list['items'] ? s199_numbers(array(array('Trận trong dữ liệu', $n['all']), array('Đã xong', $n['ft']), array('Đang đấu', $n['live']), array('Sắp đấu', $n['ns']))) . s199_section('Theo giải', s199_sport_league_table($list['items'])) . '<p class="s199-guideline">Số liệu tính trên các ngày nguồn đang giữ, từ hôm kia tới ngày mai, không phải cả mùa giải.</p>' : s199_state($list, 'Nguồn chưa có trận nào của môn này trong những ngày gần đây.')), 'index' => (bool) $list['items'], 'ttl' => 600);
}
