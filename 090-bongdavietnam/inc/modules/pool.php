<?php
defined('ABSPATH') || exit;

function s291_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s291_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S291_SITE['pool'] ?? array());
    $days = array_map('s291_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S291_Feed::many(array_map(fn ($day) => s291_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s291_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s291_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s291_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s291_view_pool_next(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s291_pool(0, (int) ($args['days'] ?? 7));
    $items = array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true)));
    return array('html' => s291_live('next', s291_stamp($list) . ($items ? '<div data-board>' . s291_filters($items) . s291_by_day($items) . '<p class="s291-matchboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>' : s291_state(s291_list(array(), $list), 'Trong những ngày tới chưa có trận nào được xếp lịch.'))), 'ttl' => 120);
}

function s291_view_pool_done(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s291_pool(-1 * (int) ($args['days'] ?? 7), 0);
    $items = array_reverse(s291_event_pick($list['items'], 'ft'));
    $n = s291_fb_totals($items);
    $days = '';
    foreach (array_reverse(s291_event_days($items), true) as $set) {
        $days .= s291_by_day($set);
    }
    return array('html' => s291_stamp($list) . ($items ? s291_numbers(array(array('Trận', $n['done']), array('Bàn thắng', $n['goals']), array('Bàn mỗi trận', s291_number($n['goals'] / max(1, $n['done']), 2)))) . $days : s291_state(s291_list(array(), $list), 'Những ngày qua không có trận nào kết thúc.')), 'ttl' => 300);
}
