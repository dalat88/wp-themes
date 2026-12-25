<?php
defined('ABSPATH') || exit;

const KNBD_LINES_BATCH = 40;

function knbd_lines(?array $set = null): array
{
    static $memo = null;
    if ($set !== null) {
        $memo = array_filter($set, fn ($r) => (int) $r[0] > time() - 3 * DAY_IN_SECONDS);
        update_option('knbd_lines', $memo, false);
    }
    return $memo ??= (array) get_option('knbd_lines', array());
}

function knbd_line_row(array $books, int $ts, array $old): array
{
    $ah = knbd_market_line($books, 'ah');
    $ou = knbd_market_line($books, 'ou');
    $row = array($ts, time(), $ah ?: ($old[2] ?? array()), $ou ?: ($old[3] ?? array()), ($old[4] ?? array()) ?: $ah, ($old[5] ?? array()) ?: $ou);
    return (array) apply_filters('knbd_line_row', $row, $books, $old);
}

function knbd_line_ttl(int $ts, int $rank): int
{
    $left = $ts - time();
    return match (true) {
        $left < 3 * HOUR_IN_SECONDS => 20 * MINUTE_IN_SECONDS,
        $left < DAY_IN_SECONDS => ($rank < 99 ? 1 : 3) * HOUR_IN_SECONDS,
        default => ($rank < 99 ? 6 : 12) * HOUR_IN_SECONDS,
    };
}

function knbd_lines_day(string $ymd): array
{
    $feed = KNBD_API::get('odds/' . $ymd . '.json');
    $j = is_wp_error($feed) ? array() : $feed['json'];
    return array_map(fn ($f) => array((int) $f['fid'], (int) $f['lg'], (int) $f['ts']), KNBD_API::rows($j['schema']['fixture_index'] ?? array(), $j['fixture_index'] ?? array()));
}

function knbd_lines_run(): int
{
    $lines = knbd_lines();
    $due = array();
    foreach (array(-1, 0, 1, 2, 3) as $day) {
        foreach (knbd_lines_day(knbd_today('Ymd', $day)) as [$id, $league, $ts]) {
            $old = $lines[$id] ?? null;
            $rank = knbd_series_rank($league);
            $over = $ts < time() - 15 * MINUTE_IN_SECONDS;
            if ($old && ($over || (int) $old[1] + knbd_line_ttl($ts, $rank) > time())) {
                continue;
            }
            $due[] = array($over ? 1 : ($ts - time() > DAY_IN_SECONDS ? 2 : 0), (int) (bool) $old, $rank, $ts, $id, $league);
        }
    }
    sort($due);
    $due = array_slice($due, 0, KNBD_LINES_BATCH);
    foreach (array_chunk($due, 8) as $chunk) {
        KNBD_API::prefetch(array_map(fn ($m) => 'match/' . $m[5] . '/' . $m[4] . '.json', $chunk));
        foreach ($chunk as [, , , $ts, $id, $league]) {
            $feed = KNBD_API::get('match/' . $league . '/' . $id . '.json');
            $lines[$id] = knbd_line_row(is_wp_error($feed) ? array() : knbd_odds_compare((array) ($feed['json']['odds'] ?? array())), $ts, $lines[$id] ?? array());
        }
    }
    if ($due) {
        knbd_lines($lines);
    }
    return count($due);
}

add_filter('cron_schedules', fn ($s) => $s + array('knbd_10min' => array('interval' => 10 * MINUTE_IN_SECONDS, 'display' => 'Kèo Nhà Cái Radar: 10 phút')));
add_action('init', function () {
    if (knbd_is_active() && !wp_next_scheduled('knbd_lines_run')) {
        wp_schedule_event(time() + 30, 'knbd_10min', 'knbd_lines_run');
    }
}, 99);
add_action('knbd_lines_run', function () {
    if (knbd_lines_run() === KNBD_LINES_BATCH && !wp_next_scheduled('knbd_lines_more')) {
        wp_schedule_single_event(time() + MINUTE_IN_SECONDS, 'knbd_lines_more');
    }
});
add_action('knbd_lines_more', fn () => do_action('knbd_lines_run'));

add_filter('knbd_odds_match', function (array $m): array {
    $row = knbd_lines()[$m['id']] ?? array();
    foreach (array('ah' => 2, 'ou' => 3) as $mk => $i) {
        $v = (array) ($m['odds'][$mk] ?? array());
        if (!empty($row[$i])) {
            $m['odds'][$mk] = array_slice($row[$i], 0, 3);
            $m['open'][$mk] = array_slice($row[$i + 2] ?? array(), 0, 3);
        } elseif (!knbd_pair_ok($v[1] ?? null, $v[2] ?? null) || ($mk === 'ah' && (float) $v[0] !== 0.0)) {
            $m['odds'][$mk] = $m['open'][$mk] = array();
        }
    }
    return $m;
});
