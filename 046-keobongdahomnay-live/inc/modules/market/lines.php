<?php
defined('ABSPATH') || exit;

const KBL_MK_LINES_BATCH = 48;

function kbl_mk_lines(?array $set = null): array
{
    static $memo = null;
    if ($set !== null) {
        $memo = array_filter($set, fn ($r) => (int) $r[0] > time() - 3 * DAY_IN_SECONDS);
        update_option('kbl_mk_lines', $memo, false);
    }
    return $memo ??= (array) get_option('kbl_mk_lines', array());
}

function kbl_mk_line_row(array $d, int $ts, array $old): array
{
    $now = array_filter(array(
        'ah' => array_slice(kbl_market_line($d['books'], 'ah'), 0, 3),
        'ou' => array_slice(kbl_market_line($d['books'], 'ou'), 0, 3),
        'h1_ah' => array_slice($d['extra']['h1_ah'] ?? array(), 0, 3),
        'h1_ou' => array_slice($d['extra']['h1_ou'] ?? array(), 0, 3),
    ));
    return array($ts, time(), $now + ($old[2] ?? array()), ($old[3] ?? array()) + $now);
}

function kbl_mk_line_ttl(int $ts, int $rank): int
{
    $left = $ts - time();
    return match (true) {
        $left < 3 * HOUR_IN_SECONDS => 15 * MINUTE_IN_SECONDS,
        $left < DAY_IN_SECONDS => ($rank < 99 ? 1 : 3) * HOUR_IN_SECONDS,
        default => ($rank < 99 ? 6 : 12) * HOUR_IN_SECONDS,
    };
}

function kbl_mk_lines_run(int $batch = KBL_MK_LINES_BATCH): int
{
    $lines = kbl_mk_lines();
    $due = array();
    foreach (array(0, 1, 2, 3) as $day) {
        foreach (kbl_mk_day(kbl_today('Ymd', $day)) as $m) {
            $old = $lines[$m['id']] ?? null;
            $rank = kbl_mk_rank($m);
            $over = $m['ts'] < time();
            if ($old && ($over || (int) $old[1] + kbl_mk_line_ttl($m['ts'], $rank) > time())) {
                continue;
            }
            $due[] = array($over ? 1 : ($day > 1 ? 2 : 0), (int) (bool) $old, $rank, $m['ts'], $m);
        }
    }
    usort($due, fn ($a, $b) => array_slice($a, 0, 4) <=> array_slice($b, 0, 4));
    $due = array_column(array_slice($due, 0, $batch), 4);
    foreach (array_chunk($due, 8) as $chunk) {
        KBL_API::prefetch(array_map(fn ($m) => 'match/' . $m['league'] . '/' . $m['id'] . '.json', $chunk));
        foreach ($chunk as $m) {
            $d = kbl_match_detail($m['league'], $m['id']);
            $old = $lines[$m['id']] ?? array();
            $lines[$m['id']] = is_wp_error($d) ? array($m['ts'], time(), $old[2] ?? array(), $old[3] ?? array()) : kbl_mk_line_row($d, $m['ts'], $old);
        }
    }
    if ($due) {
        kbl_mk_lines($lines);
    }
    return count($due);
}

add_filter('cron_schedules', fn ($s) => $s + array('kbl_10m' => array('interval' => 10 * MINUTE_IN_SECONDS, 'display' => 'Kèo Hôm Nay Live: 10 phút')));
add_action('init', function () {
    if (kbl_is_active() && !wp_next_scheduled('kbl_mk_lines_run')) {
        wp_schedule_event(time(), 'kbl_10m', 'kbl_mk_lines_run');
    }
}, 99);
add_action('kbl_mk_lines_run', function () {
    if (kbl_mk_lines_run() === KBL_MK_LINES_BATCH && !wp_next_scheduled('kbl_mk_lines_more')) {
        wp_schedule_single_event(time() + MINUTE_IN_SECONDS, 'kbl_mk_lines_more');
    }
});
add_action('kbl_mk_lines_more', fn () => do_action('kbl_mk_lines_run'));

add_filter('kbl_odds_match', function (array $m): array {
    [, , $now, $first] = (kbl_mk_lines()[$m['id']] ?? array()) + array(0, 0, array(), array());
    foreach (array('ah', 'ou', 'h1_ah', 'h1_ou') as $mk) {
        $v = $m['odds'][$mk];
        if (!empty($now[$mk])) {
            $m['odds'][$mk] = $now[$mk];
            $m['open'][$mk] = $first[$mk] ?? array();
        } elseif (!kbl_pair_ok($v[1] ?? null, $v[2] ?? null) || (str_ends_with($mk, 'ah') && (float) $v[0] !== 0.0)) {
            $m['odds'][$mk] = $m['open'][$mk] = array();
        }
    }
    return $m;
}, 20);

add_filter('kbl_match_detail', function (array $d, array $j): array {
    $d['extra'] = (array) ($j['extra'] ?? array());
    return $d;
}, 10, 2);
