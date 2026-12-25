<?php
defined('ABSPATH') || exit;

function s177_sport_tabs(array $sports, array $events): string
{
    $n = array_count_values(array_column($events, 'sport'));
    $html = '';
    foreach ($sports as $s) {
        $html .= '<button type="button" data-kind="' . esc_attr($s) . '" aria-pressed="false"' . (empty($n[$s]) ? ' disabled' : '') . '>' . esc_html(S177_SPORTS[$s][0]) . ' <b>' . (int) ($n[$s] ?? 0) . '</b></button>';
    }
    return count($sports) > 1 ? '<div class="s177-kinds" role="group" aria-label="Chọn môn">' . $html . '</div>' : '';
}

function s177_sport_groups(array $events): string
{
    $sets = array();
    foreach ($events as $e) {
        $sets[$e['sport']][] = $e;
    }
    $html = '';
    foreach ($sets as $sport => $items) {
        $body = s177_groups($items);
        $html .= count($sets) > 1 ? '<section class="s177-sport" data-sport="' . esc_attr((string) $sport) . '"><h2 class="s177-sport-name">' . esc_html(S177_SPORTS[$sport][0]) . '</h2>' . $body . '</section>' : $body;
    }
    return $html;
}

function s177_view_sport_day(array $args, string $tail): ?array
{
    $want = (string) ($args['state'] ?? '');
    $day = s177_day_tail($tail, -3, 2);
    if ($day === '') {
        return null;
    }
    $sports = (array) ($args['sports'] ?? S177_SITE['sports']);
    $list = s177_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    if ($want === 'ft' && $tail === '' && !s177_event_pick($list['items'], 'ft')) {
        $day = s177_day(-1);
        $list = s177_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    }
    if ($want !== '') {
        $list = s177_list(s177_event_pick($list['items'], $want), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
    }
    $key = s177_view()['key'];
    $names = implode(', ', array_map(fn ($s) => s177_small_first(S177_SPORTS[$s][0]), $sports));
    $body = $list['items']
        ? '<div class="s177-listing" data-board>' . s177_sport_tabs($sports, $list['items']) . s177_filters($list['items']) . s177_state($list, '') . s177_sport_groups($list['items']) . '<p class="s177-listing-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : ($list['state'] === 'missing' ? s177_gap('Nguồn chưa có ngày này', 'Nguồn chỉ giữ lịch của vài ngày quanh hôm nay. Hãy chọn một ngày gần hơn.') : s177_none($list, 'Nguồn không có trận ' . $names . ' nào trong ' . mb_strtolower(s177_day_label($day)) . '.'));
    return array('html' => s177_day_nav($key, $day, $want === 'ft' ? -2 : -1, $want === 'ft' ? 0 : 1) . s177_live('sport', s177_stamp($list) . $body, $day === s177_day(), $day), 'index' => $tail === '' && (bool) $list['items'], 'ttl' => $day === s177_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => (s177_view()['title'] ?: get_the_title()) . ' ' . s177_weekday($day) . ' ' . s177_time('d/m/Y', s177_day_ts($day)), 'lead' => s177_day_label($day) . ', giờ Việt Nam.') : array());
}

function s177_sport_league_table(array $events): string
{
    $rows = array();
    foreach (s177_sp_leagues($events) as $l) {
        $d = $l['done'];
        $unit = S177_SPORTS[$l['sport']][1];
        $rows[] = array('<span class="s177-quoteone-name"><b>' . esc_html($l['league']['name']) . '</b><small>' . esc_html(trim(S177_SPORTS[$l['sport']][0] . ', ' . $l['league']['country'], ', ')) . '</small></span>', (string) $l['games'], (string) $d, $d ? s177_number($l['points'] / $d, 1) . ' ' . $unit : '–', $d ? s177_number($l['margin'] / $d, 1) : '–', $d ? round(100 * $l['home'] / $d) . '%' : '–');
    }
    return $rows ? s177_table(array('Giải', 'Trận', 'Đã xong', 'Tổng mỗi trận', 'Cách biệt', 'Chủ nhà thắng'), $rows) : '';
}

function s177_view_sport_stats(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s177_sp_span(-2, 1, (array) ($args['sports'] ?? S177_SITE['sports']), (string) ($args['league'] ?? ''));
    $n = s177_event_counts($list['items']);
    return array('html' => s177_stamp($list) . ($list['items'] ? s177_numbers(array(array('Trận trong dữ liệu', $n['all']), array('Đã xong', $n['ft']), array('Đang đấu', $n['live']), array('Sắp đấu', $n['ns']))) . s177_section('Theo giải', s177_sport_league_table($list['items'])) . '<p class="s177-guideline">Số liệu tính trên các ngày nguồn đang giữ, từ hôm kia tới ngày mai, không phải cả mùa giải.</p>' : s177_state($list, 'Nguồn chưa có trận nào của môn này trong những ngày gần đây.')), 'index' => (bool) $list['items'], 'ttl' => 600);
}
