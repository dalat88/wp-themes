<?php
defined('ABSPATH') || exit;

function s247_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s247_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S247_SITE['pool'] ?? array());
    $days = array_map('s247_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S247_Feed::many(array_map(fn ($day) => s247_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s247_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s247_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s247_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s247_tonight(int $shift = 0): array
{
    $day = $shift ?: ((int) s247_time('G') < 6 ? -1 : 0);
    $from = s247_day_ts(s247_day($day)) + 18 * HOUR_IN_SECONDS;
    $list = s247_pool($day, $day + 1, array('match' => '.'));
    $items = array_values(array_filter($list['items'], fn ($e) => $e['ts'] >= $from && $e['ts'] < $from + 12 * HOUR_IN_SECONDS));
    return s247_list($items, $list) + array('from' => $from, 'to' => $from + 12 * HOUR_IN_SECONDS);
}

function s247_view_tonight(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s247_tonight();
    $hours = array();
    foreach ($list['items'] as $e) {
        $hours[s247_time('H', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($hours as $hour => $items) {
        usort($items, fn ($a, $b) => array($a['ts'], -$a['hot']) <=> array($b['ts'], -$b['hot']));
        $html .= '<section class="s247-pool" data-group><header class="s247-pool-head">' . s247_icon('clock', 18) . '<h2 class="s247-pool-name">' . (int) $hour . ' giờ</h2><span class="s247-pool-count">' . count($items) . ' trận</span></header><div class="s247-pool-list">' . implode('', array_map('s247_ui_event', $items)) . '</div></section>';
    }
    return array('html' => s247_live('tonight', s247_stamp($list) . ($html !== '' ? '<div data-board>' . s247_filters($list['items']) . $html . '<p class="s247-listing-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>' : s247_none($list, 'Từ 18 giờ tối tới 6 giờ sáng chưa có trận nào được xếp.')), true, s247_time('Y-m-d', $list['from'])), 'ttl' => 60);
}

function s247_view_week(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $top = (array) ($args['leagues'] ?? S247_SITE['top_leagues']);
    $list = s247_pool(0, 6, array('leagues' => array_map('intval', $top)));
    $days = s247_event_days($list['items']);
    $html = '';
    foreach (range(0, 6) as $i) {
        $day = s247_day($i);
        $items = $days[$day] ?? array();
        $html .= '<section class="s247-week-day' . ($i === 0 ? ' s247-week-now' : '') . '"><h2><a href="' . esc_url(s247_view_link(s247_view_key('fixtures'), $i ? $day : '') ?: '#s247-central') . '">' . esc_html(s247_weekday($day)) . ' <small>' . s247_time('d/m', s247_day_ts($day)) . '</small></a></h2>' . ($items ? implode('', array_map('s247_ui_event', $items)) : '<p class="s247-vacant">Không có trận của các giải lớn</p>') . '</section>';
    }
    return array('html' => s247_stamp($list) . '<div class="s247-week-grid">' . $html . '</div>', 'ttl' => 600);
}
