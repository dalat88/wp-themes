<?php
defined('ABSPATH') || exit;

const BDS_SERIES_DAYS = 60;
const BDS_SERIES_AHEAD = 3;
const BDS_SERIES_KEEP = 30;
const BDS_SERIES_FORM = 3;
const BDS_SERIES_SLOTS = array(
    1 => array('soi-keo', 9, array('soi-keo', 'nhan-dinh', 'nhan-dinh-bong-da')),
    2 => array('nhan-dinh', 15, array('nhan-dinh-bong-da', 'nhan-dinh', 'soi-keo')),
);
const BDS_SERIES_LEAGUES = array(39, 140, 135, 78, 61, 2, 340, 1, 3, 848, 45, 48, 143, 137, 81, 66, 88, 94, 40, 203, 144, 307, 17, 1129, 71, 128, 253);
const BDS_SERIES_MORE = array(7, 12, 141, 79, 136, 62, 41, 179, 296, 292, 98, 188, 89, 106, 119, 197, 218, 207, 274, 278, 323, 305, 301, 262, 239, 180, 333, 210, 283, 383, 286, 147, 181, 42, 290, 233, 200, 202, 288, 43);

function bds_series(): array
{
    $s = (array) get_option('bds_series', array());
    return array('per_day' => min(2, max(1, (int) ($s['per_day'] ?? BDS_SITE['series_per_day'] ?? 1)))) + $s + array('start' => '', 'slots' => array());
}

function bds_series_set(array $keys): void
{
    update_option('bds_series', $keys + (array) get_option('bds_series', array()), false);
}

function bds_series_slot(string $slot, int $id): void
{
    $slots = bds_series()['slots'];
    unset($slots[$slot]);
    bds_series_set(array('slots' => $slots + ($id ? array($slot => $id) : array())));
}

function bds_series_count(array $s): int
{
    $today = bds_today('Ymd');
    return count(array_filter(array_keys($s['slots']), fn ($slot) => substr((string) $slot, 0, 8) >= $today));
}

function bds_day_start(string $ymd): int
{
    return (new DateTimeImmutable($ymd, new DateTimeZone(BDS_TZ)))->getTimestamp();
}

function bds_series_used(array $slots): array
{
    $used = array();
    foreach ($slots as $id) {
        if ($ref = bds_post_match_ref((int) $id)) {
            $used[$ref[1]] = true;
        }
    }
    return $used;
}

function bds_series_rank(int $league): int
{
    $at = array_search($league, BDS_SERIES_LEAGUES, true);
    return $at === false ? 99 : $at;
}

function bds_series_hours(string $ymd, int $publish): array
{
    return array(max(bds_day_start($ymd) + 17 * HOUR_IN_SECONDS, $publish + 90 * MINUTE_IN_SECONDS), bds_day_start($ymd) + 32 * HOUR_IN_SECONDS);
}

function bds_series_days(string $ymd): array
{
    return array($ymd, gmdate('Ymd', strtotime($ymd . ' +1 day UTC')));
}

function bds_series_plan(string $ymd, int $publish, array $used, array $recent): ?array
{
    [$from, $to] = bds_series_hours($ymd, $publish);
    $leagues = array_column(array_slice($recent, -2), 0);
    $teams = array_merge(...array_map(fn ($r) => array($r[1], $r[2]), array_slice($recent, -8)));
    $order = array_flip(array_merge(BDS_SERIES_LEAGUES, BDS_SERIES_MORE));
    $rows = array();
    foreach (bds_series_days($ymd) as $day) {
        $feed = BDS_API::get('fixtures/' . $day . '.json');
        $j = is_wp_error($feed) ? array() : $feed['json'];
        $at = array_flip((array) ($j['schema']['matches'] ?? array()));
        foreach ($at ? (array) ($j['matches'] ?? array()) : array() as $r) {
            [$ts, $mid, $lid, $h, $a] = array((int) $r[$at['ts']], (int) $r[$at['id']], (int) $r[$at['lg']], (int) $r[$at['h']], (int) $r[$at['a']]);
            if ($ts < $from || $ts > $to || !$h || !$a || isset($used[$mid]) || $r[$at['sts']] !== 'NS') {
                continue;
            }
            $name = ($j['leagues'][$lid][1] ?? '') . '|' . ($j['teams'][$h][1] ?? '') . '|' . ($j['teams'][$a][1] ?? '');
            $score = ($order[$lid] ?? 100) + (in_array($lid, $leagues, true) ? 4 : 0) + 3 * count(array_intersect(array($h, $a), $teams))
                + crc32(BDS_STORE . '|' . $mid) % 5 + (preg_match('/\bU\s?-?\d{2}\b|\bII\b|\bW\b|\bB(?:\||$)|women|youth|reserve|friendl/i', $name) ? 200 : 0);
            $rows[] = array($score, $ts, $mid, $day);
        }
    }
    sort($rows);
    foreach (array_slice($rows, 0, 3) as [, , $mid, $day]) {
        if ($f = bds_article_fixture($day, $mid)) {
            return bds_brief_plain($f);
        }
    }
    return null;
}

function bds_series_match(string $ymd, int $publish, array $used, int $other_league): ?array
{
    [$from, $to] = bds_series_hours($ymd, $publish);
    $rows = array();
    foreach (bds_series_days($ymd) as $day) {
        foreach (bds_article_day($day) as [$mid, $lid, $ts]) {
            if ($ts >= $from && $ts <= $to && !isset($used[$mid])) {
                $rows[] = array(bds_series_rank($lid) + ($lid === $other_league ? 6 : 0) + crc32(BDS_STORE . '|' . $mid) % 4, $ts, $lid, $mid);
            }
        }
    }
    sort($rows);
    $rows = array_slice($rows, 0, 16);
    BDS_API::prefetch(array_map(fn ($r) => 'match/' . $r[2] . '/' . $r[3] . '.json', $rows));
    $best = null;
    foreach ($rows as [$rank, , $lid, $mid]) {
        $f = bds_article_facts($lid, $mid);
        if (!$f || $f['state'] !== 'ns') {
            continue;
        }
        $n = max(1, count($f['table']));
        $place = fn ($s) => ($f['table'][$f[$s]['id']]['rk'] ?? $n) / $n;
        $score = $rank + 6 * ($place('home') + $place('away')) + (crc32(BDS_STORE . '#' . $mid) % 100) / 25;
        if ($best && $score >= $best[0]) {
            continue;
        }
        $b = bds_brief($f);
        if (!is_wp_error($b)) {
            $best = array($score, $b);
        }
    }
    return $best[1] ?? null;
}

function bds_series_untouched(WP_Post $p): bool
{
    return get_post_meta($p->ID, '_bds_auto', true) === bds_content_sum($p->post_title, $p->post_content, $p->post_excerpt);
}

function bds_verdict(float $s): array
{
    return match (true) {
        $s >= 1 => array('Đúng', 'win'),
        $s > 0 => array('Đúng nửa', 'win'),
        $s === 0.0 => array('Hòa kèo', 'push'),
        $s > -1 => array('Sai nửa', 'lose'),
        default => array('Sai', 'lose'),
    };
}

function bds_series_check(array $pick, array $result): array
{
    [$h, $a, $code] = $result;
    $rows = array(array('Tỷ số', $pick['score'], $pick['score'] === $h . '-' . $a ? array('Đúng', 'win') : array('Sai', 'lose')));
    if ($code !== 'FT') {
        return $rows;
    }
    if ($pick['ah'][1] !== '') {
        $home = $pick['ah'][1] === 'home';
        $line = (float) $pick['ah'][0];
        $rows[] = array('Châu Á', ($home ? 'Chủ ' : 'Khách ') . bds_signed($home ? $line : -$line), bds_verdict(bds_settle(($h - $a + $line) * ($home ? 1 : -1))));
    }
    if ($pick['ou'][1] !== '') {
        $over = $pick['ou'][1] === 'over';
        $rows[] = array('Tài xỉu', ($over ? 'Tài ' : 'Xỉu ') . $pick['ou'][0], bds_verdict(bds_settle(($h + $a - (float) $pick['ou'][0]) * ($over ? 1 : -1))));
    }
    return $rows;
}

function bds_series_review(int $id): string
{
    $pick = get_post_meta($id, '_bds_pick', true);
    if (!is_array($pick) || (int) $pick['ts'] > time()) {
        return '';
    }
    $result = get_post_meta($id, '_bds_result', true);
    if (!is_array($result)) {
        $ref = bds_post_match_ref($id);
        $f = $ref ? bds_article_facts($ref[0], $ref[1]) : null;
        if (!$f || $f['state'] !== 'done' || !$f['score']) {
            return '';
        }
        $result = $f['score'];
    }
    $li = '';
    foreach (bds_series_check($pick, $result) as [$label, $said, $v]) {
        $li .= '<li><span>' . esc_html($label) . '</span><b>' . esc_html($said) . '</b><span class="bds-badge bds-be-' . $v[1] . '">' . esc_html($v[0]) . '</span></li>';
    }
    return '<aside class="bds-lookback" aria-label="Đối chiếu sau trận"><p class="bds-lookback-hx"><b>Đối chiếu sau trận</b><span>Kết quả ' . (int) $result[0] . '-' . (int) $result[1]
        . ($result[2] === 'FT' ? '' : ' (có hiệp phụ)') . '</span></p><ul>' . $li . '</ul><p>Dự đoán được giữ nguyên như lúc đăng. Mục này so dự đoán với kết quả thật, đúng hay sai đều hiện.</p></aside>';
}

add_filter('the_content', function ($html) {
    return bds_post_is_main() && get_post_meta((int) get_the_ID(), '_bds_slot', true) !== '' ? bds_series_review((int) get_the_ID()) . $html : $html;
}, 40);
