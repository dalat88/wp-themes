<?php
defined('ABSPATH') || exit;

function s171_sport_tabs(array $sports, array $events): string
{
    $n = array_count_values(array_column($events, 'sport'));
    $html = '';
    foreach ($sports as $s) {
        $html .= '<button type="button" data-kind="' . esc_attr($s) . '" aria-pressed="false"' . (empty($n[$s]) ? ' disabled' : '') . '>' . esc_html(S171_SPORTS[$s][0]) . ' <b>' . (int) ($n[$s] ?? 0) . '</b></button>';
    }
    return count($sports) > 1 ? '<div class="s171-kinds" role="group" aria-label="Chọn môn">' . $html . '</div>' : '';
}

function s171_sport_groups(array $events): string
{
    $sets = array();
    foreach ($events as $e) {
        $sets[$e['sport']][] = $e;
    }
    $html = '';
    foreach ($sets as $sport => $items) {
        $body = s171_groups($items);
        $html .= count($sets) > 1 ? '<section class="s171-sport" data-sport="' . esc_attr((string) $sport) . '"><h2 class="s171-sport-name">' . esc_html(S171_SPORTS[$sport][0]) . '</h2>' . $body . '</section>' : $body;
    }
    return $html;
}

function s171_view_sport_day(array $args, string $tail): ?array
{
    $want = (string) ($args['state'] ?? '');
    $day = s171_day_tail($tail, -3, 2);
    if ($day === '') {
        return null;
    }
    $sports = (array) ($args['sports'] ?? S171_SITE['sports']);
    $list = s171_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    if ($want === 'ft' && $tail === '' && !s171_event_pick($list['items'], 'ft')) {
        $day = s171_day(-1);
        $list = s171_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    }
    if ($want !== '') {
        $list = s171_list(s171_event_pick($list['items'], $want), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
    }
    $key = s171_view()['key'];
    $names = implode(', ', array_map(fn ($s) => s171_small_first(S171_SPORTS[$s][0]), $sports));
    $body = $list['items']
        ? '<div class="s171-scoreboard" data-board>' . s171_sport_tabs($sports, $list['items']) . s171_filters($list['items']) . s171_state($list, '') . s171_sport_groups($list['items']) . '<p class="s171-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : ($list['state'] === 'missing' ? s171_gap('Nguồn chưa có ngày này', 'Nguồn chỉ giữ lịch của vài ngày quanh hôm nay. Hãy chọn một ngày gần hơn.') : s171_none($list, 'Nguồn không có trận ' . $names . ' nào trong ' . mb_strtolower(s171_day_label($day)) . '.'));
    return array('html' => s171_day_nav($key, $day, $want === 'ft' ? -2 : -1, $want === 'ft' ? 0 : 1) . s171_live('sport', s171_stamp($list) . $body, $day === s171_day(), $day), 'index' => $tail === '' && (bool) $list['items'], 'ttl' => $day === s171_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => (s171_view()['title'] ?: get_the_title()) . ' ' . s171_weekday($day) . ' ' . s171_time('d/m/Y', s171_day_ts($day)), 'lead' => s171_day_label($day) . ', giờ Việt Nam.') : array());
}

function s171_sport_league_table(array $events): string
{
    $rows = array();
    foreach (s171_sp_leagues($events) as $l) {
        $d = $l['done'];
        $unit = S171_SPORTS[$l['sport']][1];
        $rows[] = array('<span class="s171-ratecell-name"><b>' . esc_html($l['league']['name']) . '</b><small>' . esc_html(trim(S171_SPORTS[$l['sport']][0] . ', ' . $l['league']['country'], ', ')) . '</small></span>', (string) $l['games'], (string) $d, $d ? s171_number($l['points'] / $d, 1) . ' ' . $unit : '–', $d ? s171_number($l['margin'] / $d, 1) : '–', $d ? round(100 * $l['home'] / $d) . '%' : '–');
    }
    return $rows ? s171_table(array('Giải', 'Trận', 'Đã xong', 'Tổng mỗi trận', 'Cách biệt', 'Chủ nhà thắng'), $rows) : '';
}

function s171_view_sport_stats(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s171_sp_span(-2, 1, (array) ($args['sports'] ?? S171_SITE['sports']), (string) ($args['league'] ?? ''));
    $n = s171_event_counts($list['items']);
    return array('html' => s171_stamp($list) . ($list['items'] ? s171_numbers(array(array('Trận trong dữ liệu', $n['all']), array('Đã xong', $n['ft']), array('Đang đấu', $n['live']), array('Sắp đấu', $n['ns']))) . s171_section('Theo giải', s171_sport_league_table($list['items'])) . '<p class="s171-clue">Số liệu tính trên các ngày nguồn đang giữ, từ hôm kia tới ngày mai, không phải cả mùa giải.</p>' : s171_state($list, 'Nguồn chưa có trận nào của môn này trong những ngày gần đây.')), 'index' => (bool) $list['items'], 'ttl' => 600);
}
