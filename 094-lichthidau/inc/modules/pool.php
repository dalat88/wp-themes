<?php
defined('ABSPATH') || exit;

function s212_pool_has(array $e, array $args): bool
{
    $ids = $args['leagues'] ?? array();
    $teams = $args['teams'] ?? array();
    if (in_array((int) $e['league']['id'], $ids, true) || in_array($e['home']['id'], $teams, true) || in_array($e['away']['id'], $teams, true)) {
        return true;
    }
    $words = (string) ($args['match'] ?? '');
    return $words !== '' && (bool) preg_match('~' . $words . '~iu', $e['league']['name'] . ' ' . $e['home']['name'] . ' ' . $e['away']['name']);
}

function s212_seasons_ready(array $ids): void
{
    $ids = array_map('intval', $ids);
    S212_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    foreach (array_chunk($ids, 3) as $set) {
        S212_Feed::many(array_map(fn ($id) => "football/leagues/$id/" . s212_fb_season($id) . '.json', $set));
    }
}

function s212_pool(int $from, int $to, array $args = array()): array
{
    $args = $args ?: (S212_SITE['pool'] ?? array());
    $days = array_map('s212_day', range($from, $to));
    $items = array();
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array_chunk($days, 8) as $set) {
        S212_Feed::many(array_map(fn ($day) => s212_fb_path('fixtures', $day), $set));
        foreach ($set as $day) {
            $feed = s212_fb_day($day);
            $list = $feed['state'] === 'ok' || $list['state'] === 'empty' ? $feed : $list;
            foreach ($feed['items'] as $e) {
                if (!$args || s212_pool_has($e, $args)) {
                    $items[$e['id']] = $e;
                }
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s212_list($items, $list['state'] === 'empty' ? array('state' => 'ok') + $list : $list);
}

function s212_tonight(int $shift = 0): array
{
    $day = $shift ?: ((int) s212_time('G') < 6 ? -1 : 0);
    $from = s212_day_ts(s212_day($day)) + 18 * HOUR_IN_SECONDS;
    $list = s212_pool($day, $day + 1, array('match' => '.'));
    $items = array_values(array_filter($list['items'], fn ($e) => $e['ts'] >= $from && $e['ts'] < $from + 12 * HOUR_IN_SECONDS));
    return s212_list($items, $list) + array('from' => $from, 'to' => $from + 12 * HOUR_IN_SECONDS);
}

function s212_view_tonight(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s212_tonight();
    $hours = array();
    foreach ($list['items'] as $e) {
        $hours[s212_time('H', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($hours as $hour => $items) {
        usort($items, fn ($a, $b) => array($a['ts'], -$a['hot']) <=> array($b['ts'], -$b['hot']));
        $html .= '<section class="s212-assembly" data-group><header class="s212-assembly-head">' . s212_icon('clock', 18) . '<h2 class="s212-assembly-name">' . (int) $hour . ' giờ</h2><span class="s212-assembly-count">' . count($items) . ' trận</span></header><div class="s212-assembly-list">' . implode('', array_map('s212_ui_event', $items)) . '</div></section>';
    }
    return array('html' => s212_live('tonight', s212_stamp($list) . ($html !== '' ? '<div data-board>' . s212_filters($list['items']) . $html . '<p class="s212-matchboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>' : s212_none($list, 'Từ 18 giờ tối tới 6 giờ sáng chưa có trận nào được xếp.')), true, s212_time('Y-m-d', $list['from'])), 'ttl' => 60);
}

function s212_view_month(array $args, string $tail): ?array
{
    $month = $tail === '' ? s212_time('Y-m') : $tail;
    if (!preg_match('/^\d{4}-(?:0[1-9]|1[0-2])$/D', $month) || abs((int) substr($month, 0, 4) * 12 + (int) substr($month, 5) - (int) s212_time('Y') * 12 - (int) s212_time('n')) > 3) {
        return null;
    }
    $counts = array();
    $state = array('state' => 'empty', 'at' => 0);
    $ids = (array) ($args['leagues'] ?? S212_SITE['top_leagues']);
    s212_seasons_ready($ids);
    foreach ($ids as $id) {
        $season = s212_fb_league((int) $id);
        $state = $season['state'] === 'ok' ? $season : $state;
        foreach ($season['items'] as $e) {
            if (s212_time('Y-m', $e['ts']) === $month) {
                $counts[s212_time('Y-m-d', $e['ts'])][$season['league']['name']] = ($counts[s212_time('Y-m-d', $e['ts'])][$season['league']['name']] ?? 0) + 1;
            }
        }
    }
    $first = new DateTimeImmutable($month . '-01', s212_zone());
    $link = s212_view()['key'] ?: s212_view_key('month');
    $near = fn (string $step) => $first->modify($step)->format('Y-m');
    $cells = str_repeat('<li class="s212-month-blank" aria-hidden="true"></li>', (int) $first->format('N') - 1);
    for ($i = 1; $i <= (int) $first->format('t'); $i++) {
        $day = sprintf('%s-%02d', $month, $i);
        $set = $counts[$day] ?? array();
        arsort($set);
        $open = $day >= s212_day(-1) && $day <= s212_day(13) ? s212_view_link(s212_view_key('fixtures'), $day === s212_day() ? '' : $day) : '';
        $names = '';
        foreach (array_slice($set, 0, 3, true) as $name => $n) {
            $names .= '<small>' . esc_html((string) $name) . ' <i>' . $n . '</i></small>';
        }
        $body = '<b>' . $i . '</b>' . $names;
        $cells .= '<li class="s212-month-day' . ($day === s212_day() ? ' s212-month-now' : '') . ($set ? '' : ' s212-month-off') . '">' . ($open !== '' ? '<a href="' . esc_url($open) . '">' . $body . '</a>' : '<div>' . $body . '</div>') . '</li>';
    }
    $heads = implode('', array_map(fn ($d) => "<li>$d</li>", array('T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN')));
    $side = array(array('Tháng trước', s212_view_link($link, $near('-1 month')), false), array('Tháng ' . $first->format('m/Y'), s212_view_link($link, $month === s212_time('Y-m') ? '' : $month), true), array('Tháng sau', s212_view_link($link, $near('+1 month')), false));
    $edge = fn (string $m) => abs((int) substr($m, 0, 4) * 12 + (int) substr($m, 5) - (int) s212_time('Y') * 12 - (int) s212_time('n')) <= 3;
    $side = array_values(array_filter($side, fn ($s, $i) => $i === 1 || $edge($near($i ? '+1 month' : '-1 month')), ARRAY_FILTER_USE_BOTH));
    return array('html' => s212_tabs($side, 'Chọn tháng') . ($counts ? '' : s212_none($state, 'Các giải lớn chưa có lịch trong tháng này.')) . '<ul class="s212-month-heads" aria-hidden="true">' . $heads . '</ul><ol class="s212-month">' . $cells . '</ol>', 'ttl' => 3600, 'index' => (bool) $counts)
        + ($tail !== '' ? array('title' => 'Lịch bóng đá tháng ' . $first->format('m/Y')) : array());
}
