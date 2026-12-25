<?php
defined('ABSPATH') || exit;

function s203_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s203_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S203_SITE['pool'] ?? array());
    $days = array_map('s203_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S203_Feed::many(array_map(fn ($day) => s203_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s203_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s203_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s203_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s203_tonight(int $shift = 0): array
{
    $day = $shift ?: ((int) s203_time('G') < 6 ? -1 : 0);
    $from = s203_day_ts(s203_day($day)) + 18 * HOUR_IN_SECONDS;
    $list = s203_pool($day, $day + 1, array('match' => '.'));
    $items = array_values(array_filter($list['items'], fn ($e) => $e['ts'] >= $from && $e['ts'] < $from + 12 * HOUR_IN_SECONDS));
    return s203_list($items, $list) + array('from' => $from, 'to' => $from + 12 * HOUR_IN_SECONDS);
}

function s203_view_tonight(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s203_tonight();
    $hours = array();
    foreach ($list['items'] as $e) {
        $hours[s203_time('H', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($hours as $hour => $items) {
        usort($items, fn ($a, $b) => array($a['ts'], -$a['hot']) <=> array($b['ts'], -$b['hot']));
        $html .= '<section class="s203-grouping" data-group><header class="s203-grouping-head">' . s203_icon('clock', 18) . '<h2 class="s203-grouping-name">' . (int) $hour . ' giờ</h2><span class="s203-grouping-count">' . count($items) . ' trận</span></header><div class="s203-grouping-list">' . implode('', array_map('s203_ui_event', $items)) . '</div></section>';
    }
    return array('html' => s203_live('tonight', s203_stamp($list) . ($html !== '' ? '<div data-board>' . s203_filters($list['items']) . $html . '<p class="s203-panelboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>' : s203_none($list, 'Từ 18 giờ tối tới 6 giờ sáng chưa có trận nào được xếp.')), true, s203_time('Y-m-d', $list['from'])), 'ttl' => 60);
}
