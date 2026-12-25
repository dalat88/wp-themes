<?php
defined('ABSPATH') || exit;

function s213_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s213_seasons_ready(array $ids): void
{
    $ids = array_map('intval', $ids);
    S213_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    foreach (array_chunk($ids, 3) as $set) {
        S213_Feed::many(array_map(fn ($id) => "football/leagues/$id/" . s213_fb_season($id) . '.json', $set));
    }
}

function s213_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S213_SITE['pool'] ?? array());
    $days = array_map('s213_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S213_Feed::many(array_map(fn ($day) => s213_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s213_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s213_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s213_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s213_view_week(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $top = (array) ($args['leagues'] ?? S213_SITE['top_leagues']);
    $list = s213_pool(0, 6, array('leagues' => array_map('intval', $top)));
    $days = s213_event_days($list['items']);
    $html = '';
    foreach (range(0, 6) as $i) {
        $day = s213_day($i);
        $items = $days[$day] ?? array();
        $html .= '<section class="s213-week-day' . ($i === 0 ? ' s213-week-now' : '') . '"><h2><a href="' . esc_url(s213_view_link(s213_view_key('fixtures'), $i ? $day : '') ?: '#s213-primary') . '">' . esc_html(s213_weekday($day)) . ' <small>' . s213_time('d/m', s213_day_ts($day)) . '</small></a></h2>' . ($items ? implode('', array_map('s213_ui_event', $items)) : '<p class="s213-void">Không có trận của các giải lớn</p>') . '</section>';
    }
    return array('html' => s213_stamp($list) . '<div class="s213-week-grid">' . $html . '</div>', 'ttl' => 600);
}

function s213_view_month(array $args, string $tail): ?array
{
    $month = $tail === '' ? s213_time('Y-m') : $tail;
    if (!preg_match('/^\d{4}-(?:0[1-9]|1[0-2])$/D', $month) || abs((int) substr($month, 0, 4) * 12 + (int) substr($month, 5) - (int) s213_time('Y') * 12 - (int) s213_time('n')) > 3) {
        return null;
    }
    $counts = array();
    $state = array('state' => 'empty', 'at' => 0);
    $ids = (array) ($args['leagues'] ?? S213_SITE['top_leagues']);
    s213_seasons_ready($ids);
    foreach ($ids as $id) {
        $season = s213_fb_league((int) $id);
        $state = $season['state'] === 'ok' ? $season : $state;
        foreach ($season['items'] as $e) {
            if (s213_time('Y-m', $e['ts']) === $month) {
                $counts[s213_time('Y-m-d', $e['ts'])][$season['league']['name']] = ($counts[s213_time('Y-m-d', $e['ts'])][$season['league']['name']] ?? 0) + 1;
            }
        }
    }
    $first = new DateTimeImmutable($month . '-01', s213_zone());
    $link = s213_view()['key'] ?: s213_view_key('month');
    $near = fn (string $step) => $first->modify($step)->format('Y-m');
    $cells = str_repeat('<li class="s213-month-blank" aria-hidden="true"></li>', (int) $first->format('N') - 1);
    for ($i = 1; $i <= (int) $first->format('t'); $i++) {
        $day = sprintf('%s-%02d', $month, $i);
        $set = $counts[$day] ?? array();
        arsort($set);
        $open = $day >= s213_day(-1) && $day <= s213_day(13) ? s213_view_link(s213_view_key('fixtures'), $day === s213_day() ? '' : $day) : '';
        $names = '';
        foreach (array_slice($set, 0, 3, true) as $name => $n) {
            $names .= '<small>' . esc_html((string) $name) . ' <i>' . $n . '</i></small>';
        }
        $body = '<b>' . $i . '</b>' . $names;
        $cells .= '<li class="s213-month-day' . ($day === s213_day() ? ' s213-month-now' : '') . ($set ? '' : ' s213-month-off') . '">' . ($open !== '' ? '<a href="' . esc_url($open) . '">' . $body . '</a>' : '<div>' . $body . '</div>') . '</li>';
    }
    $heads = implode('', array_map(fn ($d) => "<li>$d</li>", array('T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN')));
    $side = array(array('Tháng trước', s213_view_link($link, $near('-1 month')), false), array('Tháng ' . $first->format('m/Y'), s213_view_link($link, $month === s213_time('Y-m') ? '' : $month), true), array('Tháng sau', s213_view_link($link, $near('+1 month')), false));
    $edge = fn (string $m) => abs((int) substr($m, 0, 4) * 12 + (int) substr($m, 5) - (int) s213_time('Y') * 12 - (int) s213_time('n')) <= 3;
    $side = array_values(array_filter($side, fn ($s, $i) => $i === 1 || $edge($near($i ? '+1 month' : '-1 month')), ARRAY_FILTER_USE_BOTH));
    return array('html' => s213_tabs($side, 'Chọn tháng') . ($counts ? '' : s213_none($state, 'Các giải lớn chưa có lịch trong tháng này.')) . '<ul class="s213-month-heads" aria-hidden="true">' . $heads . '</ul><ol class="s213-month">' . $cells . '</ol>', 'ttl' => 3600, 'index' => (bool) $counts)
        + ($tail !== '' ? array('title' => 'Lịch bóng đá tháng ' . $first->format('m/Y')) : array());
}
