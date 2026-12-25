<?php
defined('ABSPATH') || exit;

function s242_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s242_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S242_SITE['pool'] ?? array());
    $days = array_map('s242_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S242_Feed::many(array_map(fn ($day) => s242_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s242_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s242_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s242_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s242_tonight(int $shift = 0): array
{
    $day = $shift ?: ((int) s242_time('G') < 6 ? -1 : 0);
    $from = s242_day_ts(s242_day($day)) + 18 * HOUR_IN_SECONDS;
    $list = s242_pool($day, $day + 1, array('match' => '.'));
    $items = array_values(array_filter($list['items'], fn ($e) => $e['ts'] >= $from && $e['ts'] < $from + 12 * HOUR_IN_SECONDS));
    return s242_list($items, $list) + array('from' => $from, 'to' => $from + 12 * HOUR_IN_SECONDS);
}

function s242_view_tonight(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s242_tonight();
    $hours = array();
    foreach ($list['items'] as $e) {
        $hours[s242_time('H', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($hours as $hour => $items) {
        usort($items, fn ($a, $b) => array($a['ts'], -$a['hot']) <=> array($b['ts'], -$b['hot']));
        $html .= '<section class="s242-pool" data-group><header class="s242-pool-head">' . s242_icon('clock', 18) . '<h2 class="s242-pool-name">' . (int) $hour . ' giờ</h2><span class="s242-pool-count">' . count($items) . ' trận</span></header><div class="s242-pool-list">' . implode('', array_map('s242_ui_event', $items)) . '</div></section>';
    }
    return array('html' => s242_live('tonight', s242_stamp($list) . ($html !== '' ? '<div data-board>' . s242_filters($list['items']) . $html . '<p class="s242-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>' : s242_none($list, 'Từ 18 giờ tối tới 6 giờ sáng chưa có trận nào được xếp.')), true, s242_time('Y-m-d', $list['from'])), 'ttl' => 60);
}
