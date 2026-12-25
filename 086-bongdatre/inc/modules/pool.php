<?php
defined('ABSPATH') || exit;

function s296_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s296_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S296_SITE['pool'] ?? array());
    $days = array_map('s296_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S296_Feed::many(array_map(fn ($day) => s296_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s296_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s296_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s296_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s296_view_pool_next(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s296_pool(0, (int) ($args['days'] ?? 7));
    $items = array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true)));
    return array('html' => s296_live('next', s296_stamp($list) . ($items ? '<div data-board>' . s296_filters($items) . s296_by_day($items) . '<p class="s296-boardbox-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>' : s296_state(s296_list(array(), $list), 'Trong những ngày tới chưa có trận nào được xếp lịch.'))), 'ttl' => 120);
}

function s296_view_pool_done(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s296_pool(-1 * (int) ($args['days'] ?? 7), 0);
    $items = array_reverse(s296_event_pick($list['items'], 'ft'));
    $n = s296_fb_totals($items);
    $days = '';
    foreach (array_reverse(s296_event_days($items), true) as $set) {
        $days .= s296_by_day($set);
    }
    return array('html' => s296_stamp($list) . ($items ? s296_numbers(array(array('Trận', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s296_number($n['goals'] / max(1, $n['done']), 2)))) . $days : s296_state(s296_list(array(), $list), 'Những ngày qua không có trận nào kết thúc.')), 'ttl' => 300);
}

function s296_view_pool_tables(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    $ids = array_slice((array) ($args['leagues'] ?? S296_SITE['top_leagues']), 0, 8);
    S296_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    foreach ($ids as $id) {
        $table = s296_fb_table((int) $id);
        $html .= $table['items'] ? s296_section($table['league']['name'] . ' ' . s296_fb_season_name((int) $id, $table['season']), s296_rank_all($table)) : '';
    }
    return array('html' => $html !== '' ? $html : s296_gap('Chưa có bảng xếp hạng', 'Các giải trong nhóm này chưa có bảng điểm ở mùa hiện tại.'), 'index' => $html !== '', 'ttl' => 900);
}
