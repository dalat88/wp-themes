<?php
defined('ABSPATH') || exit;

function s197_sport_tabs(array $sports, array $events): string
{
    $n = array_count_values(array_column($events, 'sport'));
    $html = '';
    foreach ($sports as $s) {
        $html .= '<button type="button" data-kind="' . esc_attr($s) . '" aria-pressed="false"' . (empty($n[$s]) ? ' disabled' : '') . '>' . esc_html(S197_SPORTS[$s][0]) . ' <b>' . (int) ($n[$s] ?? 0) . '</b></button>';
    }
    return count($sports) > 1 ? '<div class="s197-kinds" role="group" aria-label="Chọn môn">' . $html . '</div>' : '';
}

function s197_view_sport_day(array $args, string $tail): ?array
{
    $want = (string) ($args['state'] ?? '');
    $day = s197_day_tail($tail, -3, 2);
    if ($day === '') {
        return null;
    }
    $sports = (array) ($args['sports'] ?? S197_SITE['sports']);
    $list = s197_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    if ($want === 'ft' && $tail === '' && !s197_event_pick($list['items'], 'ft')) {
        $day = s197_day(-1);
        $list = s197_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    }
    if ($want !== '') {
        $list = s197_list(s197_event_pick($list['items'], $want), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
    }
    $key = s197_view()['key'];
    $names = implode(', ', array_map(fn ($s) => s197_small_first(S197_SPORTS[$s][0]), $sports));
    $body = $list['items']
        ? '<div class="s197-scoreboard" data-board>' . s197_sport_tabs($sports, $list['items']) . s197_filters($list['items']) . s197_state($list, '') . s197_sport_groups($list['items']) . '<p class="s197-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : ($list['state'] === 'missing' ? s197_gap('Nguồn chưa có ngày này', 'Nguồn chỉ giữ lịch của vài ngày quanh hôm nay. Hãy chọn một ngày gần hơn.') : s197_none($list, 'Nguồn không có trận ' . $names . ' nào trong ' . mb_strtolower(s197_day_label($day)) . '.'));
    return array('html' => s197_day_nav($key, $day, $want === 'ft' ? -2 : -1, $want === 'ft' ? 0 : 1) . s197_live('sport', s197_stamp($list) . $body, $day === s197_day(), $day), 'index' => $tail === '' && (bool) $list['items'], 'ttl' => $day === s197_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => (s197_view()['title'] ?: get_the_title()) . ' ' . s197_weekday($day) . ' ' . s197_time('d/m/Y', s197_day_ts($day)), 'lead' => s197_day_label($day) . ', giờ Việt Nam.') : array());
}

function s197_view_sport_stats(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s197_sp_span(-2, 1, (array) ($args['sports'] ?? S197_SITE['sports']), (string) ($args['league'] ?? ''));
    $n = s197_event_counts($list['items']);
    return array('html' => s197_stamp($list) . ($list['items'] ? s197_numbers(array(array('Trận trong dữ liệu', $n['all']), array('Đã xong', $n['ft']), array('Đang đấu', $n['live']), array('Sắp đấu', $n['ns']))) . s197_section('Theo giải', s197_sport_league_table($list['items'])) . '<p class="s197-guideline">Số liệu tính trên các ngày nguồn đang giữ, từ hôm kia tới ngày mai, không phải cả mùa giải.</p>' : s197_state($list, 'Nguồn chưa có trận nào của môn này trong những ngày gần đây.')), 'index' => (bool) $list['items'], 'ttl' => 600);
}
