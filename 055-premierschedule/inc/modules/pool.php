<?php
defined('ABSPATH') || exit;

function s216_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s216_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S216_SITE['pool'] ?? array());
    $days = array_map('s216_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S216_Feed::many(array_map(fn ($day) => s216_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s216_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s216_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s216_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s216_view_week(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $top = (array) ($args['leagues'] ?? S216_SITE['top_leagues']);
    $list = s216_pool(0, 6, array('leagues' => array_map('intval', $top)));
    $days = s216_event_days($list['items']);
    $html = '';
    foreach (range(0, 6) as $i) {
        $day = s216_day($i);
        $items = $days[$day] ?? array();
        $html .= '<section class="s216-week-day' . ($i === 0 ? ' s216-week-now' : '') . '"><h2><a href="' . esc_url(s216_view_link(s216_view_key('fixtures'), $i ? $day : '') ?: '#s216-prime') . '">' . esc_html(s216_weekday($day)) . ' <small>' . s216_time('d/m', s216_day_ts($day)) . '</small></a></h2>' . ($items ? implode('', array_map('s216_ui_event', $items)) : '<p class="s216-blankbox">Không có trận của các giải lớn</p>') . '</section>';
    }
    return array('html' => s216_stamp($list) . '<div class="s216-week-grid">' . $html . '</div>', 'ttl' => 600);
}
