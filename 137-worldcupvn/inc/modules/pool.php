<?php
defined('ABSPATH') || exit;

function s268_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s268_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S268_SITE['pool'] ?? array());
    $days = array_map('s268_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S268_Feed::many(array_map(fn ($day) => s268_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s268_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s268_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s268_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s268_view_pool_next(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s268_pool(0, (int) ($args['days'] ?? 7));
    $items = array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true)));
    return array('html' => s268_live('next', s268_stamp($list) . ($items ? '<div data-board>' . s268_filters($items) . s268_by_day($items) . '<p class="s268-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>' : s268_state(s268_list(array(), $list), 'Trong những ngày tới chưa có trận nào được xếp lịch.'))), 'ttl' => 120);
}
