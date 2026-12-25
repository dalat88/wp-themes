<?php
defined('ABSPATH') || exit;

const GOXS_LINES_BATCH = 40;

function goxs_lines(?array $set = null): array
{
    static $memo = null;
    if ($set !== null) {
        $memo = array_filter($set, fn ($r) => (int) $r[0] > time() - 3 * DAY_IN_SECONDS);
        update_option('goxs_lines', $memo, false);
    }
    return $memo ??= (array) get_option('goxs_lines', array());
}

function goxs_line_row(array $books, int $ts, array $old): array
{
    $ah = goxs_market_line($books, 'ah');
    $ou = goxs_market_line($books, 'ou');
    $row = array($ts, time(), $ah ?: ($old[2] ?? array()), $ou ?: ($old[3] ?? array()), ($old[4] ?? array()) ?: $ah, ($old[5] ?? array()) ?: $ou);
    return (array) apply_filters('goxs_line_row', $row, $books, $old);
}

function goxs_line_ttl(int $ts, int $rank): int
{
    $left = $ts - time();
    return match (true) {
        $left < 3 * HOUR_IN_SECONDS => 20 * MINUTE_IN_SECONDS,
        $left < DAY_IN_SECONDS => ($rank < 99 ? 1 : 3) * HOUR_IN_SECONDS,
        default => ($rank < 99 ? 6 : 12) * HOUR_IN_SECONDS,
    };
}

function goxs_lines_day(string $ymd): array
{
    $feed = GOXS_API::get('odds/' . $ymd . '.json');
    $j = is_wp_error($feed) ? array() : $feed['json'];
    return array_map(fn ($f) => array((int) $f['fid'], (int) $f['lg'], (int) $f['ts']), GOXS_API::rows($j['schema']['fixture_index'] ?? array(), $j['fixture_index'] ?? array()));
}

function goxs_lines_run(): int
{
    $lines = goxs_lines();
    $due = array();
    foreach (array(-1, 0, 1, 2, 3) as $day) {
        foreach (goxs_lines_day(goxs_today('Ymd', $day)) as [$id, $league, $ts]) {
            $old = $lines[$id] ?? null;
            $rank = goxs_series_rank($league);
            $over = $ts < time() - 15 * MINUTE_IN_SECONDS;
            if ($old && ($over || (int) $old[1] + goxs_line_ttl($ts, $rank) > time())) {
                continue;
            }
            $due[] = array($over ? 1 : ($ts - time() > DAY_IN_SECONDS ? 2 : 0), (int) (bool) $old, $rank, $ts, $id, $league);
        }
    }
    sort($due);
    $due = array_slice($due, 0, GOXS_LINES_BATCH);
    foreach (array_chunk($due, 8) as $chunk) {
        GOXS_API::prefetch(array_map(fn ($m) => 'match/' . $m[5] . '/' . $m[4] . '.json', $chunk));
        foreach ($chunk as [, , , $ts, $id, $league]) {
            $feed = GOXS_API::get('match/' . $league . '/' . $id . '.json');
            $lines[$id] = goxs_line_row(is_wp_error($feed) ? array() : goxs_odds_compare((array) ($feed['json']['odds'] ?? array())), $ts, $lines[$id] ?? array());
        }
    }
    if ($due) {
        goxs_lines($lines);
    }
    return count($due);
}

add_filter('cron_schedules', fn ($s) => $s + array('goxs_10min' => array('interval' => 10 * MINUTE_IN_SECONDS, 'display' => '1GOM Xổ Số: 10 phút')));
add_action('init', function () {
    if (goxs_is_active() && !wp_next_scheduled('goxs_lines_run')) {
        wp_schedule_event(time() + 30, 'goxs_10min', 'goxs_lines_run');
    }
}, 99);
add_action('goxs_lines_run', function () {
    if (goxs_lines_run() === GOXS_LINES_BATCH && !wp_next_scheduled('goxs_lines_more')) {
        wp_schedule_single_event(time() + MINUTE_IN_SECONDS, 'goxs_lines_more');
    }
});
add_action('goxs_lines_more', fn () => do_action('goxs_lines_run'));

add_filter('goxs_odds_match', function (array $m): array {
    $row = goxs_lines()[$m['id']] ?? array();
    foreach (array('ah' => 2, 'ou' => 3) as $mk => $i) {
        $v = (array) ($m['odds'][$mk] ?? array());
        if (!empty($row[$i])) {
            $m['odds'][$mk] = array_slice($row[$i], 0, 3);
            $m['open'][$mk] = array_slice($row[$i + 2] ?? array(), 0, 3);
        } elseif (!goxs_pair_ok($v[1] ?? null, $v[2] ?? null) || ($mk === 'ah' && (float) $v[0] !== 0.0)) {
            $m['odds'][$mk] = $m['open'][$mk] = array();
        }
    }
    return $m;
});
