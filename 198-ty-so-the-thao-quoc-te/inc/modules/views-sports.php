<?php
defined('ABSPATH') || exit;

function s200_sport_tabs(array $sports, array $events): string
{
    $n = array_count_values(array_column($events, 'sport'));
    $html = '';
    foreach ($sports as $s) {
        $html .= '<button type="button" data-kind="' . esc_attr($s) . '" aria-pressed="false"' . (empty($n[$s]) ? ' disabled' : '') . '>' . esc_html(S200_SPORTS[$s][0]) . ' <b>' . (int) ($n[$s] ?? 0) . '</b></button>';
    }
    return count($sports) > 1 ? '<div class="s200-kinds" role="group" aria-label="Chọn môn">' . $html . '</div>' : '';
}

function s200_view_sport_day(array $args, string $tail): ?array
{
    $want = (string) ($args['state'] ?? '');
    $day = s200_day_tail($tail, -3, 2);
    if ($day === '') {
        return null;
    }
    $sports = (array) ($args['sports'] ?? S200_SITE['sports']);
    $list = s200_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    if ($want === 'ft' && $tail === '' && !s200_event_pick($list['items'], 'ft')) {
        $day = s200_day(-1);
        $list = s200_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    }
    if ($want !== '') {
        $list = s200_list(s200_event_pick($list['items'], $want), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
    }
    $key = s200_view()['key'];
    $names = implode(', ', array_map(fn ($s) => s200_small_first(S200_SPORTS[$s][0]), $sports));
    $body = $list['items']
        ? '<div class="s200-boardbox" data-board>' . s200_sport_tabs($sports, $list['items']) . s200_filters($list['items']) . s200_state($list, '') . s200_sport_groups($list['items']) . '<p class="s200-boardbox-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : ($list['state'] === 'missing' ? s200_gap('Nguồn chưa có ngày này', 'Nguồn chỉ giữ lịch của vài ngày quanh hôm nay. Hãy chọn một ngày gần hơn.') : s200_none($list, 'Nguồn không có trận ' . $names . ' nào trong ' . mb_strtolower(s200_day_label($day)) . '.'));
    return array('html' => s200_day_nav($key, $day, $want === 'ft' ? -2 : -1, $want === 'ft' ? 0 : 1) . s200_live('sport', s200_stamp($list) . $body, $day === s200_day(), $day), 'index' => $tail === '' && (bool) $list['items'], 'ttl' => $day === s200_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => (s200_view()['title'] ?: get_the_title()) . ' ' . s200_weekday($day) . ' ' . s200_time('d/m/Y', s200_day_ts($day)), 'lead' => s200_day_label($day) . ', giờ Việt Nam.') : array());
}

function s200_view_sport_stats(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s200_sp_span(-2, 1, (array) ($args['sports'] ?? S200_SITE['sports']), (string) ($args['league'] ?? ''));
    $n = s200_event_counts($list['items']);
    return array('html' => s200_stamp($list) . ($list['items'] ? s200_numbers(array(array('Trận trong dữ liệu', $n['all']), array('Đã xong', $n['ft']), array('Đang đấu', $n['live']), array('Sắp đấu', $n['ns']))) . s200_section('Theo giải', s200_sport_league_table($list['items'])) . '<p class="s200-guideline">Số liệu tính trên các ngày nguồn đang giữ, từ hôm kia tới ngày mai, không phải cả mùa giải.</p>' : s200_state($list, 'Nguồn chưa có trận nào của môn này trong những ngày gần đây.')), 'index' => (bool) $list['items'], 'ttl' => 600);
}
