<?php
defined('ABSPATH') || exit;

function s198_sport_tabs(array $sports, array $events): string
{
    $n = array_count_values(array_column($events, 'sport'));
    $html = '';
    foreach ($sports as $s) {
        $html .= '<button type="button" data-kind="' . esc_attr($s) . '" aria-pressed="false"' . (empty($n[$s]) ? ' disabled' : '') . '>' . esc_html(S198_SPORTS[$s][0]) . ' <b>' . (int) ($n[$s] ?? 0) . '</b></button>';
    }
    return count($sports) > 1 ? '<div class="s198-kinds" role="group" aria-label="Chọn môn">' . $html . '</div>' : '';
}

function s198_view_sport_day(array $args, string $tail): ?array
{
    $want = (string) ($args['state'] ?? '');
    $day = s198_day_tail($tail, -3, 2);
    if ($day === '') {
        return null;
    }
    $sports = (array) ($args['sports'] ?? S198_SITE['sports']);
    $list = s198_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    if ($want === 'ft' && $tail === '' && !s198_event_pick($list['items'], 'ft')) {
        $day = s198_day(-1);
        $list = s198_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    }
    if ($want !== '') {
        $list = s198_list(s198_event_pick($list['items'], $want), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
    }
    $key = s198_view()['key'];
    $names = implode(', ', array_map(fn ($s) => s198_small_first(S198_SPORTS[$s][0]), $sports));
    $body = $list['items']
        ? '<div class="s198-scoreboard" data-board>' . s198_sport_tabs($sports, $list['items']) . s198_filters($list['items']) . s198_state($list, '') . s198_sport_groups($list['items']) . '<p class="s198-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : ($list['state'] === 'missing' ? s198_gap('Nguồn chưa có ngày này', 'Nguồn chỉ giữ lịch của vài ngày quanh hôm nay. Hãy chọn một ngày gần hơn.') : s198_none($list, 'Nguồn không có trận ' . $names . ' nào trong ' . mb_strtolower(s198_day_label($day)) . '.'));
    return array('html' => s198_day_nav($key, $day, $want === 'ft' ? -2 : -1, $want === 'ft' ? 0 : 1) . s198_live('sport', s198_stamp($list) . $body, $day === s198_day(), $day), 'index' => $tail === '' && (bool) $list['items'], 'ttl' => $day === s198_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => (s198_view()['title'] ?: get_the_title()) . ' ' . s198_weekday($day) . ' ' . s198_time('d/m/Y', s198_day_ts($day)), 'lead' => s198_day_label($day) . ', giờ Việt Nam.') : array());
}

function s198_view_sport_stats(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s198_sp_span(-2, 1, (array) ($args['sports'] ?? S198_SITE['sports']), (string) ($args['league'] ?? ''));
    $n = s198_event_counts($list['items']);
    return array('html' => s198_stamp($list) . ($list['items'] ? s198_numbers(array(array('Trận trong dữ liệu', $n['all']), array('Đã xong', $n['ft']), array('Đang đấu', $n['live']), array('Sắp đấu', $n['ns']))) . s198_section('Theo giải', s198_sport_league_table($list['items'])) . '<p class="s198-notehint">Số liệu tính trên các ngày nguồn đang giữ, từ hôm kia tới ngày mai, không phải cả mùa giải.</p>' : s198_state($list, 'Nguồn chưa có trận nào của môn này trong những ngày gần đây.')), 'index' => (bool) $list['items'], 'ttl' => 600);
}
