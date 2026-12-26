<?php
defined('ABSPATH') || exit;

function s180_sport_tabs(array $sports, array $events): string
{
    $n = array_count_values(array_column($events, 'sport'));
    $html = '';
    foreach ($sports as $s) {
        $html .= '<button type="button" data-kind="' . esc_attr($s) . '" aria-pressed="false"' . (empty($n[$s]) ? ' disabled' : '') . '>' . esc_html(S180_SPORTS[$s][0]) . ' <b>' . (int) ($n[$s] ?? 0) . '</b></button>';
    }
    return count($sports) > 1 ? '<div class="s180-kinds" role="group" aria-label="Chọn môn">' . $html . '</div>' : '';
}

function s180_sport_groups(array $events): string
{
    $sets = array();
    foreach ($events as $e) {
        $sets[$e['sport']][] = $e;
    }
    $html = '';
    foreach ($sets as $sport => $items) {
        $body = s180_groups($items);
        $html .= count($sets) > 1 ? '<section class="s180-sport" data-sport="' . esc_attr((string) $sport) . '"><h2 class="s180-sport-name">' . esc_html(S180_SPORTS[$sport][0]) . '</h2>' . $body . '</section>' : $body;
    }
    return $html;
}

function s180_view_sport_day(array $args, string $tail): ?array
{
    $want = (string) ($args['state'] ?? '');
    $day = s180_day_tail($tail, -3, 2);
    if ($day === '') {
        return null;
    }
    $sports = (array) ($args['sports'] ?? S180_SITE['sports']);
    $list = s180_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    if ($want === 'ft' && $tail === '' && !s180_event_pick($list['items'], 'ft')) {
        $day = s180_day(-1);
        $list = s180_sp_day($day, $sports, (string) ($args['league'] ?? ''));
    }
    if ($want !== '') {
        $list = s180_list(s180_event_pick($list['items'], $want), array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']));
    }
    $key = s180_view()['key'];
    $names = implode(', ', array_map(fn ($s) => s180_small_first(S180_SPORTS[$s][0]), $sports));
    $body = $list['items']
        ? '<div class="s180-panelboard" data-board>' . s180_sport_tabs($sports, $list['items']) . s180_filters($list['items']) . s180_state($list, '') . s180_sport_groups($list['items']) . '<p class="s180-panelboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>'
        : ($list['state'] === 'missing' ? s180_gap('Nguồn chưa có ngày này', 'Nguồn chỉ giữ lịch của vài ngày quanh hôm nay. Hãy chọn một ngày gần hơn.') : s180_none($list, 'Nguồn không có trận ' . $names . ' nào trong ' . mb_strtolower(s180_day_label($day)) . '.'));
    return array('html' => s180_day_nav($key, $day, $want === 'ft' ? -2 : -1, $want === 'ft' ? 0 : 1) . s180_live('sport', s180_stamp($list) . $body, $day === s180_day(), $day), 'index' => $tail === '' && (bool) $list['items'], 'ttl' => $day === s180_day() ? 60 : 900)
        + ($tail !== '' ? array('title' => (s180_view()['title'] ?: get_the_title()) . ' ' . s180_weekday($day) . ' ' . s180_time('d/m/Y', s180_day_ts($day)), 'lead' => s180_day_label($day) . ', giờ Việt Nam.') : array());
}

function s180_view_sport_wait(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sport = (string) $args['sport'];
    $day = isset($_GET['ngay']) && is_string($_GET['ngay']) ? wp_unslash($_GET['ngay']) : s180_day();
    if (!s180_day_ok($day)) {
        return null;
    }
    $feed = S180_Feed::get(s180_sp_path($day));
    $source = $feed['data'] ?? array();
    $rows = array();
    if (($source['ymd'] ?? '') === str_replace('-', '', $day)) {
        foreach ($source['data']['formula-1']['it'] ?? array() as $race) {
            $id = (int) ($race['i'] ?? 0);
            $ts = (int) ($race['ts'] ?? 0);
            $info = $race['x'] ?? array();
            if (!$id || ($race['k'] ?? '') !== 'formula-1' || empty($info['event']) || !$ts || s180_time('Y-m-d', $ts) !== $day) {
                continue;
            }
            $fields = array(s180_time('d/m/Y H:i', $ts), $info['event'], $info['session'] ?? '', $info['circuit'] ?? '', $race['ss'] ?? '');
            $rows[$id] = '<tr data-sport="formula-1" data-event="' . $id . '"><td>' . implode('</td><td>', array_map('esc_html', $fields)) . '</td></tr>';
        }
    }
    $html = $rows ? s180_state($feed, '') . '<div style="overflow-x:auto"><table><tbody>' . implode('', $rows) . '</tbody></table></div>' : s180_none($feed, 'Chưa có lịch F1 cho ngày đã chọn.');
    return array('html' => $html . (!empty($args['tool']) ? s180_tool((string) $args['tool']) : ''), 'index' => (bool) $rows || !empty($args['tool']), 'ttl' => 600);
}
