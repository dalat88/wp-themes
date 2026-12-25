<?php
defined('ABSPATH') || exit;

const KZHO_LINES_BATCH = 40;

function kzho_lines(?array $set = null): array
{
    static $memo = null;
    if ($set !== null) {
        $memo = array_filter($set, fn ($r) => (int) $r[0] > time() - 3 * DAY_IN_SECONDS);
        update_option('kzho_lines', $memo, false);
    }
    return $memo ??= (array) get_option('kzho_lines', array());
}

function kzho_line_row(array $books, int $ts, array $old): array
{
    $ah = kzho_market_line($books, 'ah');
    $ou = kzho_market_line($books, 'ou');
    $row = array($ts, time(), $ah ?: ($old[2] ?? array()), $ou ?: ($old[3] ?? array()), ($old[4] ?? array()) ?: $ah, ($old[5] ?? array()) ?: $ou);
    return (array) apply_filters('kzho_line_row', $row, $books, $old);
}

function kzho_line_ttl(int $ts, int $rank): int
{
    $left = $ts - time();
    return match (true) {
        $left < 3 * HOUR_IN_SECONDS => 20 * MINUTE_IN_SECONDS,
        $left < DAY_IN_SECONDS => ($rank < 99 ? 1 : 3) * HOUR_IN_SECONDS,
        default => ($rank < 99 ? 6 : 12) * HOUR_IN_SECONDS,
    };
}

function kzho_lines_day(string $ymd): array
{
    $feed = KZHO_API::get('odds/' . $ymd . '.json');
    $j = is_wp_error($feed) ? array() : $feed['json'];
    return array_map(fn ($f) => array((int) $f['fid'], (int) $f['lg'], (int) $f['ts']), KZHO_API::rows($j['schema']['fixture_index'] ?? array(), $j['fixture_index'] ?? array()));
}

function kzho_lines_run(): int
{
    $lines = kzho_lines();
    $due = array();
    foreach (array(-1, 0, 1, 2, 3) as $day) {
        foreach (kzho_lines_day(kzho_today('Ymd', $day)) as [$id, $league, $ts]) {
            $old = $lines[$id] ?? null;
            $rank = kzho_series_rank($league);
            $over = $ts < time() - 15 * MINUTE_IN_SECONDS;
            if ($old && ($over || (int) $old[1] + kzho_line_ttl($ts, $rank) > time())) {
                continue;
            }
            $due[] = array($over ? 1 : ($ts - time() > DAY_IN_SECONDS ? 2 : 0), (int) (bool) $old, $rank, $ts, $id, $league);
        }
    }
    sort($due);
    $due = array_slice($due, 0, KZHO_LINES_BATCH);
    foreach (array_chunk($due, 8) as $chunk) {
        KZHO_API::prefetch(array_map(fn ($m) => 'match/' . $m[5] . '/' . $m[4] . '.json', $chunk));
        foreach ($chunk as [, , , $ts, $id, $league]) {
            $feed = KZHO_API::get('match/' . $league . '/' . $id . '.json');
            $lines[$id] = kzho_line_row(is_wp_error($feed) ? array() : kzho_odds_compare((array) ($feed['json']['odds'] ?? array())), $ts, $lines[$id] ?? array());
        }
    }
    if ($due) {
        kzho_lines($lines);
    }
    return count($due);
}

add_filter('cron_schedules', fn ($s) => $s + array('kzho_10min' => array('interval' => 10 * MINUTE_IN_SECONDS, 'display' => 'KQBD Hòa: 10 phút')));
add_action('init', function () {
    if (kzho_is_active() && !wp_next_scheduled('kzho_lines_run')) {
        wp_schedule_event(time() + 30, 'kzho_10min', 'kzho_lines_run');
    }
}, 99);
add_action('kzho_lines_run', function () {
    if (kzho_lines_run() === KZHO_LINES_BATCH && !wp_next_scheduled('kzho_lines_more')) {
        wp_schedule_single_event(time() + MINUTE_IN_SECONDS, 'kzho_lines_more');
    }
});
add_action('kzho_lines_more', fn () => do_action('kzho_lines_run'));

add_filter('kzho_odds_match', function (array $m): array {
    $row = kzho_lines()[$m['id']] ?? array();
    foreach (array('ah' => 2, 'ou' => 3) as $mk => $i) {
        $v = (array) ($m['odds'][$mk] ?? array());
        if (!empty($row[$i])) {
            $m['odds'][$mk] = array_slice($row[$i], 0, 3);
            $m['open'][$mk] = array_slice($row[$i + 2] ?? array(), 0, 3);
        } elseif (!kzho_pair_ok($v[1] ?? null, $v[2] ?? null) || ($mk === 'ah' && (float) $v[0] !== 0.0)) {
            $m['odds'][$mk] = $m['open'][$mk] = array();
        }
    }
    return $m;
});
