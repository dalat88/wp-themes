<?php
defined('ABSPATH') || exit;

function s217_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s217_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S217_SITE['pool'] ?? array());
    $days = array_map('s217_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S217_Feed::many(array_map(fn ($day) => s217_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s217_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s217_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s217_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s217_view_pool_done(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s217_pool(-1 * (int) ($args['days'] ?? 7), 0);
    $items = array_reverse(s217_event_pick($list['items'], 'ft'));
    $n = s217_fb_totals($items);
    $days = '';
    foreach (array_reverse(s217_event_days($items), true) as $set) {
        $days .= s217_by_day($set);
    }
    return array('html' => s217_stamp($list) . ($items ? s217_numbers(array(array('Trận', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s217_number($n['goals'] / max(1, $n['done']), 2)))) . $days : s217_state(s217_list(array(), $list), 'Những ngày qua không có trận nào kết thúc.')), 'ttl' => 300);
}

function s217_view_pool_tables(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    $ids = array_slice((array) ($args['leagues'] ?? S217_SITE['top_leagues']), 0, 8);
    S217_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    foreach ($ids as $id) {
        $table = s217_fb_table((int) $id);
        $html .= $table['items'] ? s217_section($table['league']['name'] . ' ' . s217_fb_season_name((int) $id, $table['season']), s217_rank_all($table)) : '';
    }
    return array('html' => $html !== '' ? $html : s217_gap('Chưa có bảng xếp hạng', 'Các giải trong nhóm này chưa có bảng điểm ở mùa hiện tại.'), 'index' => $html !== '', 'ttl' => 900);
}

function s217_tonight(int $shift = 0): array
{
    $day = $shift ?: ((int) s217_time('G') < 6 ? -1 : 0);
    $from = s217_day_ts(s217_day($day)) + 18 * HOUR_IN_SECONDS;
    $list = s217_pool($day, $day + 1, array('match' => '.'));
    $items = array_values(array_filter($list['items'], fn ($e) => $e['ts'] >= $from && $e['ts'] < $from + 12 * HOUR_IN_SECONDS));
    return s217_list($items, $list) + array('from' => $from, 'to' => $from + 12 * HOUR_IN_SECONDS);
}

function s217_view_tonight(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s217_tonight();
    $hours = array();
    foreach ($list['items'] as $e) {
        $hours[s217_time('H', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($hours as $hour => $items) {
        usort($items, fn ($a, $b) => array($a['ts'], -$a['hot']) <=> array($b['ts'], -$b['hot']));
        $html .= '<section class="s217-family" data-group><header class="s217-family-head">' . s217_icon('clock', 18) . '<h2 class="s217-family-name">' . (int) $hour . ' giờ</h2><span class="s217-family-count">' . count($items) . ' trận</span></header><div class="s217-family-list">' . implode('', array_map('s217_ui_event', $items)) . '</div></section>';
    }
    return array('html' => s217_live('tonight', s217_stamp($list) . ($html !== '' ? '<div data-board>' . s217_filters($list['items']) . $html . '<p class="s217-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>' : s217_none($list, 'Từ 18 giờ tối tới 6 giờ sáng chưa có trận nào được xếp.')), true, s217_time('Y-m-d', $list['from'])), 'ttl' => 60);
}
