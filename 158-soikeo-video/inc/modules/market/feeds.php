<?php
defined('ABSPATH') || exit;

const SKVD_MK_MARKETS = array(
    'ah' => array('Chấp', array('Chủ', 'Khách'), true),
    'ou' => array('Tài xỉu', array('Tài', 'Xỉu'), true),
    'mw' => array('1X2', array('1', 'X', '2'), false),
    'h1_ah' => array('Chấp hiệp 1', array('Chủ', 'Khách'), true),
    'h1_ou' => array('Tài xỉu hiệp 1', array('Tài', 'Xỉu'), true),
    'h1_mw' => array('1X2 hiệp 1', array('1', 'X', '2'), false),
    'btts' => array('Hai đội ghi bàn', array('Có', 'Không'), false),
    'oe' => array('Lẻ / chẵn', array('Lẻ', 'Chẵn'), false),
);

add_filter('skvd_feed_odds_keep', fn () => array('v', 'o', 'b', 'bo'));
add_filter('skvd_feed_odds_markets', fn ($markets, $row) => array_merge(array_keys(SKVD_MK_MARKETS), $row === 'v' || $row === 's' ? array('cs') : array()), 10, 2);

const SKVD_SOURCES = array(8, 11, 4, 2, 3, 5, 7, 9, 32, 36);

function skvd_source_names(array $add = array()): array
{
    $names = (array) get_option('skvd_source_names', array());
    if (array_diff_assoc($add, $names)) {
        $names = $add + $names;
        update_option('skvd_source_names', $names, false);
    }
    return $names;
}

function skvd_source_name(int $id): string
{
    return (string) (skvd_source_names()[$id] ?? '');
}

function skvd_source_sort(array $by_name): array
{
    $order = array_flip(array_map('skvd_source_name', SKVD_SOURCES));
    uksort($by_name, fn ($a, $b) => ($order[$a] ?? 99) <=> ($order[$b] ?? 99) ?: strcmp((string) $a, (string) $b));
    return $by_name;
}

function skvd_feed_sources(array $j): array
{
    $add = array();
    foreach (array_merge((array) ($j['bookmaker_index'] ?? array()), (array) ($j['main_odds']['bookmakers'] ?? array()), (array) ($j['odds_best']['bookmakers'] ?? array())) as $b) {
        if (is_array($b) && isset($b[0], $b[1]) && is_string($b[1]) && trim($b[1]) !== '') {
            $add[(int) $b[0]] = trim($b[1]);
        }
    }
    foreach ((array) ($j['odds']['bookmakers'] ?? array()) as $id => $name) {
        if (is_string($name) && trim($name) !== '') {
            $add[(int) $id] = trim($name);
        }
    }
    skvd_source_names($add);
    return $j;
}
add_filter('skvd_feed_slim', 'skvd_feed_sources', 1);

function skvd_mk_main_line(array $rows, array $sides): array
{
    $by = array();
    foreach ($rows as [$side, $line, $price, $open]) {
        $i = array_search($side, $sides, true);
        if ($i !== false && is_numeric($line) && is_numeric($price)) {
            $by[(string) (float) $line][$i][] = array((float) $price, is_numeric($open) ? (float) $open : (float) $price);
        }
    }
    $by = array_filter($by, fn ($l) => isset($l[0], $l[1]));
    $most = $by ? max(array_map(fn ($l) => min(count($l[0]), count($l[1])), $by)) : 0;
    $best = array();
    $gap = INF;
    foreach ($by as $line => $l) {
        $p = array_map(fn ($side) => array(skvd_median(array_column($side, 0)), skvd_median(array_column($side, 1))), array($l[0], $l[1]));
        $diff = abs($p[0][0] - $p[1][0]);
        if (min(count($l[0]), count($l[1])) * 2 >= $most && $diff < $gap && skvd_pair_ok($p[0][0], $p[1][0])) {
            $gap = $diff;
            $best = array((string) $line, skvd_price($p[0][0]), skvd_price($p[1][0]), skvd_price($p[0][1]), skvd_price($p[1][1]));
        }
    }
    return $best;
}

function skvd_mk_extra(array $block): array
{
    $lines = array('19' => 'h1_ah', '6' => 'h1_ou', '45' => 'corner', '16' => 'home', '17' => 'away');
    $lists = array('13' => 'h1_mw', '8' => 'btts', '21' => 'oe', '12' => 'dc', '7' => 'htft', '10' => 'cs');
    $rows = $prices = array();
    foreach (SKVD_API::rows(skvd_fields($block['schema']['odds'] ?? null, array('bk', 'bt', 'value', 'odd', 'handicap', 'suspended', 'open')), $block['odds'] ?? array()) as $r) {
        $bt = (string) $r['bt'];
        if (!empty($r['suspended']) || !is_numeric($r['odd'])) {
            continue;
        }
        if (isset($lines[$bt]) && preg_match('~^(\w+) ([+-]?[\d.]+)$~', (string) $r['value'], $m)) {
            $rows[$lines[$bt]][] = array($m[1], $m[2], $r['odd'], $r['open']);
        } elseif (isset($lists[$bt])) {
            $prices[$lists[$bt]][(string) $r['value']][] = array((float) $r['odd'], is_numeric($r['open']) ? (float) $r['open'] : (float) $r['odd']);
        }
    }
    $out = array();
    foreach ($rows as $mk => $list) {
        $out[$mk] = skvd_mk_main_line($list, $mk === 'h1_ah' ? array('Home', 'Away') : array('Over', 'Under'));
    }
    foreach ($prices as $mk => $values) {
        $out[$mk] = array_map(fn ($p) => array(skvd_price(skvd_median(array_column($p, 0))), skvd_price(skvd_median(array_column($p, 1)))), $values);
        uasort($out[$mk], fn ($a, $b) => (float) $a[0] <=> (float) $b[0]);
        $out[$mk] = array_slice($out[$mk], 0, 12, true);
    }
    return array_filter($out);
}

add_filter('skvd_feed_slim', function (array $j, string $path, array $old): array {
    if (str_starts_with($path, 'match/')) {
        if (array_keys((array) ($j['odds']['bookmakers'] ?? array())) === array('live') && !empty($j['odds_prematch']['odds'])) {
            $j['odds'] = $j['odds_prematch'];
        }
        $j['extra'] = skvd_mk_extra((array) ($j['odds'] ?? array()));
    } elseif ($path === 'video/playlists.json') {
        $lists = array();
        foreach ((array) ($j['items'] ?? array()) as $p) {
            $videos = array_values(array_filter((array) ($p['videos'] ?? array()), fn ($v) => !empty($v['video_id']) && ($v['embeddable'] ?? true)));
            usort($videos, fn ($a, $b) => strcmp((string) $b['published_at'], (string) $a['published_at']));
            if (count($videos) > 2) {
                $lists[] = array('title' => (string) $p['title'], 'at' => (string) $videos[0]['published_at'], 'videos' => array_slice($videos, 0, 8));
            }
        }
        usort($lists, fn ($a, $b) => strcmp($b['at'], $a['at']));
        $j['items'] = array_slice($lists, 0, 16);
    }
    return $j;
}, 5, 3);

add_filter('skvd_feed_slim', function (array $j, string $path): array {
    $at = preg_match('~^odds/\d~', $path) ? array_search('cs', (array) ($j['schema']['odds']['v'] ?? array()), true) : false;
    foreach ($at === false ? array() : array_keys((array) $j['odds']) as $fid) {
        $o = &$j['odds'][$fid];
        $cs = (array) ($o['v'][$at] ?? array());
        usort($cs, fn ($a, $b) => (float) $a[1] <=> (float) $b[1]);
        $o['v'][$at] = array_slice($cs, 0, 8);
        $o['o'][$at] = null;
        foreach (array('b', 'bo') as $row) {
            foreach (array_keys((array) ($o[$row] ?? array())) as $bk) {
                $o[$row][$bk][$at] = null;
            }
        }
        unset($o);
    }
    return $j;
}, 15, 2);

function skvd_mk_home_feeds(): array
{
    $odds = array_map(fn ($day) => 'odds/' . skvd_today('Ymd', $day) . '.json', array(-1, 0, 1, 2));
    return array_merge($odds, array('odds/live.json', 'fixtures/' . skvd_today('Ymd') . '.json', 'sidebar.json', 'leagues.json', 'video/livestream.json', 'video/all.json', 'video/live.json', 'video/news.json', 'video/playlists.json'));
}
add_filter('skvd_api_first_feeds', fn ($feeds) => array_merge($feeds, skvd_mk_home_feeds()));
add_filter('skvd_api_page_feeds', fn ($feeds, $page) => $page === '' ? array_merge($feeds, skvd_mk_home_feeds()) : $feeds, 10, 2);

add_filter('skvd_odds_match', function (array $m, array $raw, array $markets): array {
    $m['src'] = array();
    foreach ((array) ($raw['b'] ?? array()) as $id => $row) {
        $now = SKVD_API::row($markets, $row);
        $open = SKVD_API::row($markets, $raw['bo'][$id] ?? array());
        $cells = array();
        foreach (array('mw', 'ou', 'btts') as $mk) {
            $v = (array) ($now[$mk] ?? array());
            if (count(array_filter($v, 'is_numeric')) === count($v) && count($v) > 1 && ($mk !== 'ou' || skvd_pair_ok($v[1], $v[2]))) {
                $cells[$mk] = array($v, (array) ($open[$mk] ?? array()));
            }
        }
        if ($cells && in_array((int) $id, SKVD_SOURCES, true) && skvd_source_name((int) $id) !== '') {
            $m['src'][skvd_source_name((int) $id)] = $cells;
        }
    }
    $m['src'] = skvd_source_sort($m['src']);
    return $m;
}, 10, 3);

function skvd_mk_rank(array $m): int
{
    return skvd_series_rank((int) $m['league']);
}

function skvd_mk_day(string $ymd): array
{
    static $memo = array();
    if (!isset($memo[$ymd])) {
        $day = skvd_odds($ymd);
        $memo[$ymd] = array();
        foreach (is_wp_error($day) ? array() : $day['groups'] as $g) {
            foreach ($g['matches'] as $m) {
                $memo[$ymd][] = $m + array('league_rec' => $g['league']);
            }
        }
    }
    return $memo[$ymd];
}

function skvd_mk_next(int $hours = 24, int $limit = 0): array
{
    $now = time();
    $rows = array();
    for ($d = 0; $d <= (int) ceil($hours / 24); $d++) {
        $rows = array_merge($rows, skvd_mk_day(skvd_today('Ymd', $d)));
    }
    $rows = array_filter($rows, fn ($m) => $m['ts'] > $now && $m['ts'] <= $now + $hours * HOUR_IN_SECONDS);
    usort($rows, fn ($a, $b) => array(skvd_mk_rank($a), $a['ts'], $a['id']) <=> array(skvd_mk_rank($b), $b['ts'], $b['id']));
    return $limit ? array_slice($rows, 0, $limit) : $rows;
}

function skvd_mk_inplay(): array
{
    static $rows = null;
    if ($rows !== null) {
        return $rows;
    }
    $rows = array();
    $feed = SKVD_API::get('odds/live.json');
    if (is_wp_error($feed)) {
        return $rows;
    }
    $j = $feed['json'];
    $s = $j['schema'] ?? array();
    $teams = skvd_teams($s['teams'] ?? array(), $j['teams'] ?? array());
    $leagues = array();
    foreach ((array) ($j['leagues'] ?? array()) as $row) {
        $l = skvd_league_record(SKVD_API::row($s['leagues'] ?? array(), $row));
        $leagues[$l['id']] = $l;
    }
    $before = array_column(skvd_mk_day(skvd_today('Ymd')), null, 'id') + array_column(skvd_mk_day(skvd_today('Ymd', -1)), null, 'id');
    $codes = array('First Half' => '1H', 'Second Half' => '2H', 'Halftime' => 'HT', 'Extra Time' => 'ET', 'Break Time' => 'BT', 'Penalty In Progress' => 'P');
    foreach (SKVD_API::rows($s['fixture_index'] ?? array(), $j['fixture_index'] ?? array()) as $f) {
        $was = $before[(int) $f['fid']] ?? null;
        $line = skvd_mk_lines()[(int) $f['fid']] ?? array();
        $odds = $j['odds'][(string) $f['fid']] ?? array();
        $m = skvd_match_row(array(
            'id' => $f['fid'], 'ts' => $was['ts'] ?? $line[0] ?? time(), 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a'],
            'gh' => $f['hg'], 'ga' => $f['ag'], 'sts' => $codes[$f['status']] ?? 'LIVE', 'el' => $f['elapsed'],
        ), $teams);
        if (!$m || !empty($f['finished']) || !array_filter((array) ($odds['v'] ?? array()))) {
            continue;
        }
        $rows[] = $m + array(
            'league_rec' => $leagues[$m['league']] ?? skvd_league_record(array('id' => $m['league'])),
            'odds' => $odds['v'],
            'prev' => $odds['p'] ?? array(),
            'open' => array_filter($was['pre'] ?? $was['odds'] ?? $line[2] ?? array()),
            'locked' => !empty($f['blocked']) || !empty($f['stopped']),
        );
    }
    usort($rows, fn ($a, $b) => array(skvd_mk_rank($a), -(int) $a['el'], $a['id']) <=> array(skvd_mk_rank($b), -(int) $b['el'], $b['id']));
    return $rows;
}

function skvd_mk_videos(): array
{
    SKVD_API::prefetch(array('video/live.json', 'video/news.json', 'video/playlists.json'));
    $items = array();
    foreach (array('video/live.json', 'video/news.json') as $path) {
        $feed = SKVD_API::get($path);
        foreach (is_wp_error($feed) ? array() : (array) ($feed['json']['items'] ?? array()) as $v) {
            if (!empty($v['id']) && !empty($v['duration']) && ($v['embeddable'] ?? true) && ($v['status'] ?? 'replay') === 'replay') {
                $items[$v['id']] = $v;
            }
        }
    }
    $lists = SKVD_API::get('video/playlists.json');
    usort($items, fn ($a, $b) => strcmp((string) $b['published_at'], (string) $a['published_at']));
    return array('news' => $items, 'lists' => is_wp_error($lists) ? array() : (array) ($lists['json']['items'] ?? array()));
}
