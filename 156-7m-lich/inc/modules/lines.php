<?php
defined('ABSPATH') || exit;

const SVLI_LINES_BATCH = 40;

function svli_lines(?array $set = null): array
{
    static $memo = null;
    if ($set !== null) {
        $memo = array_filter($set, fn ($r) => (int) $r[0] > time() - 3 * DAY_IN_SECONDS);
        update_option('svli_lines', $memo, false);
    }
    return $memo ??= (array) get_option('svli_lines', array());
}

function svli_line_row(array $books, int $ts, array $old): array
{
    $ah = svli_market_line($books, 'ah');
    $ou = svli_market_line($books, 'ou');
    $row = array($ts, time(), $ah ?: ($old[2] ?? array()), $ou ?: ($old[3] ?? array()), ($old[4] ?? array()) ?: $ah, ($old[5] ?? array()) ?: $ou);
    return (array) apply_filters('svli_line_row', $row, $books, $old);
}

function svli_line_ttl(int $ts, int $rank): int
{
    $left = $ts - time();
    return match (true) {
        $left < 3 * HOUR_IN_SECONDS => 20 * MINUTE_IN_SECONDS,
        $left < DAY_IN_SECONDS => ($rank < 99 ? 1 : 3) * HOUR_IN_SECONDS,
        default => ($rank < 99 ? 6 : 12) * HOUR_IN_SECONDS,
    };
}

function svli_lines_day(string $ymd): array
{
    $feed = SVLI_API::get('odds/' . $ymd . '.json');
    $j = is_wp_error($feed) ? array() : $feed['json'];
    return array_map(fn ($f) => array((int) $f['fid'], (int) $f['lg'], (int) $f['ts']), SVLI_API::rows($j['schema']['fixture_index'] ?? array(), $j['fixture_index'] ?? array()));
}

function svli_lines_run(): int
{
    $lines = svli_lines();
    $due = array();
    foreach (array(-1, 0, 1, 2, 3) as $day) {
        foreach (svli_lines_day(svli_today('Ymd', $day)) as [$id, $league, $ts]) {
            $old = $lines[$id] ?? null;
            $rank = svli_series_rank($league);
            $over = $ts < time() - 15 * MINUTE_IN_SECONDS;
            if ($old && ($over || (int) $old[1] + svli_line_ttl($ts, $rank) > time())) {
                continue;
            }
            $due[] = array($over ? 1 : ($ts - time() > DAY_IN_SECONDS ? 2 : 0), (int) (bool) $old, $rank, $ts, $id, $league);
        }
    }
    sort($due);
    $due = array_slice($due, 0, SVLI_LINES_BATCH);
    foreach (array_chunk($due, 8) as $chunk) {
        SVLI_API::prefetch(array_map(fn ($m) => 'match/' . $m[5] . '/' . $m[4] . '.json', $chunk));
        foreach ($chunk as [, , , $ts, $id, $league]) {
            $feed = SVLI_API::get('match/' . $league . '/' . $id . '.json');
            $lines[$id] = svli_line_row(is_wp_error($feed) ? array() : svli_odds_compare((array) ($feed['json']['odds'] ?? array())), $ts, $lines[$id] ?? array());
        }
    }
    if ($due) {
        svli_lines($lines);
    }
    return count($due);
}

add_filter('cron_schedules', fn ($s) => $s + array('svli_10min' => array('interval' => 10 * MINUTE_IN_SECONDS, 'display' => '7M Lịch: 10 phút')));
add_action('init', function () {
    if (svli_is_active() && !wp_next_scheduled('svli_lines_run')) {
        wp_schedule_event(time() + 30, 'svli_10min', 'svli_lines_run');
    }
}, 99);
add_action('svli_lines_run', function () {
    if (svli_lines_run() === SVLI_LINES_BATCH && !wp_next_scheduled('svli_lines_more')) {
        wp_schedule_single_event(time() + MINUTE_IN_SECONDS, 'svli_lines_more');
    }
});
add_action('svli_lines_more', fn () => do_action('svli_lines_run'));

add_filter('svli_odds_match', function (array $m): array {
    $row = svli_lines()[$m['id']] ?? array();
    foreach (array('ah' => 2, 'ou' => 3) as $mk => $i) {
        $v = (array) ($m['odds'][$mk] ?? array());
        if (!empty($row[$i])) {
            $m['odds'][$mk] = array_slice($row[$i], 0, 3);
            $m['open'][$mk] = array_slice($row[$i + 2] ?? array(), 0, 3);
        } elseif (!svli_pair_ok($v[1] ?? null, $v[2] ?? null) || ($mk === 'ah' && (float) $v[0] !== 0.0)) {
            $m['odds'][$mk] = $m['open'][$mk] = array();
        }
    }
    return $m;
});
