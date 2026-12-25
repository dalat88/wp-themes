<?php
defined('ABSPATH') || exit;

const S255_PRICE_LINES = array('4' => array('ah', 'Home', 'Away'), '5' => array('ou', 'Over', 'Under'), '19' => array('h1_ah', 'Home', 'Away'), '6' => array('h1_ou', 'Over', 'Under'), '45' => array('corner', 'Over', 'Under'), '77' => array('h1_corner', 'Over', 'Under'), '56' => array('corner_ah', 'Home', 'Away'), '80' => array('card', 'Over', 'Under'), '16' => array('home_ou', 'Over', 'Under'), '17' => array('away_ou', 'Over', 'Under'));
const S255_PRICE_LISTS = array('1' => array('mw', array('Home', 'Draw', 'Away')), '13' => array('h1_mw', array('Home', 'Draw', 'Away')), '8' => array('btts', array('Yes', 'No')), '21' => array('oe', array('Odd', 'Even')), '12' => array('dc', array('Home/Draw', 'Home/Away', 'Draw/Away')), '55' => array('corner_mw', array('Home', 'Draw', 'Away')));

function s255_price($v): string
{
    return is_numeric($v) && (float) $v > 1 ? number_format((float) $v, 2, '.', '') : '';
}

function s255_price_fair(array $prices): bool
{
    $sum = 0;
    foreach ($prices as $p) {
        if (!is_numeric($p) || (float) $p <= 1) {
            return false;
        }
        $sum += 1 / (float) $p;
    }
    return count($prices) > 1 && $sum > .97 && $sum < 1.28;
}

function s255_price_mid(array $set): float
{
    sort($set);
    $n = count($set);
    return $n ? ($set[intdiv($n - 1, 2)] + $set[intdiv($n, 2)]) / 2 : 0.0;
}

function s255_price_main(array $by): array
{
    $by = array_filter($by, fn ($l) => isset($l[0], $l[1]));
    $most = $by ? max(array_map(fn ($l) => min(count($l[0]), count($l[1])), $by)) : 0;
    $best = array();
    $gap = INF;
    foreach ($by as $line => $l) {
        $a = s255_price_mid($l[0]);
        $b = s255_price_mid($l[1]);
        if (min(count($l[0]), count($l[1])) * 2 >= $most && abs($a - $b) < $gap && s255_price_fair(array($a, $b))) {
            $gap = abs($a - $b);
            $best = array((string) $line, s255_price($a), s255_price($b));
        }
    }
    return $best;
}

function s255_price_book(array $data): array
{
    $odds = (array) ($data['odds'] ?? array());
    if (array_keys((array) ($odds['bookmakers'] ?? array())) === array('live') || empty($odds['odds'])) {
        $odds = (array) ($data['odds_prematch'] ?? array());
    }
    $lines = $lists = $scores = $sources = array();
    foreach (s255_rows($odds['schema']['odds'] ?? array('bk', 'bt', 'value', 'odd', 'handicap', 'suspended', 'open'), $odds['odds'] ?? array()) as $r) {
        $bt = (string) $r['bt'];
        $price = (float) $r['odd'];
        if (!empty($r['suspended']) || $price <= 1) {
            continue;
        }
        if (isset(S255_PRICE_LINES[$bt]) && preg_match('~^(\w+) ([+-]?[\d.]+)$~', (string) $r['value'], $m)) {
            [$key, $one, $two] = S255_PRICE_LINES[$bt];
            $side = $m[1] === $one ? 0 : ($m[1] === $two ? 1 : -1);
            if ($side >= 0) {
                $lines[$key][(string) (float) $m[2]][$side][] = $price;
                in_array($key, array('ah', 'ou'), true) && $sources[$r['bk']][$key][(string) (float) $m[2]][$side][] = $price;
            }
        } elseif (isset(S255_PRICE_LISTS[$bt])) {
            $at = array_search((string) $r['value'], S255_PRICE_LISTS[$bt][1], true);
            if ($at !== false) {
                $lists[S255_PRICE_LISTS[$bt][0]][$at][] = $price;
                $bt === '1' && $sources[$r['bk']]['mw'][$at] = s255_price($price);
            }
        } elseif ($bt === '10' && preg_match('~^(\d+)[:-](\d+)$~', (string) $r['value'], $m)) {
            $scores["$m[1]-$m[2]"][] = $price;
        }
    }
    $book = array();
    foreach ($lists as $key => $sides) {
        ksort($sides);
        $row = array_map(fn ($set) => s255_price(s255_price_mid($set)), $sides);
        $full = count($row) === ($key === 'btts' || $key === 'oe' ? 2 : 3);
        if ($full && ($key === 'dc' || s255_price_fair($row))) {
            $book[$key] = array_values($row);
        }
    }
    foreach ($lines as $key => $by) {
        $book[$key] = s255_price_main($by);
    }
    foreach (array('ah', 'ou') as $key) {
        if (!empty($book[$key])) {
            $near = array();
            foreach ($lines[$key] as $line => $l) {
                $pair = isset($l[0], $l[1]) ? array(s255_price(s255_price_mid($l[0])), s255_price(s255_price_mid($l[1]))) : array();
                if ($pair && s255_price_fair($pair) && abs((float) $line - (float) $book[$key][0]) <= 1) {
                    $near[] = array((string) $line, $pair[0], $pair[1]);
                }
            }
            usort($near, fn ($a, $b) => (float) $a[0] <=> (float) $b[0]);
            $book[$key . '_all'] = $near;
        }
    }
    $book['cs'] = array_map(fn ($set) => s255_price(s255_price_mid($set)), $scores);
    uasort($book['cs'], fn ($a, $b) => (float) $a <=> (float) $b);
    $book['cs'] = array_slice($book['cs'], 0, 30, true);
    ksort($sources);
    $book['src'] = array_values(array_filter(array_map(function (array $s): array {
        $mw = $s['mw'] ?? array();
        ksort($mw);
        return array_filter(array('mw' => count($mw) === 3 && s255_price_fair($mw) ? array_values($mw) : array(), 'ah' => s255_price_main($s['ah'] ?? array()), 'ou' => s255_price_main($s['ou'] ?? array())));
    }, $sources)));
    return array_filter($book);
}

function s255_price_file(int $id): string
{
    return s255_cache_dir('data/football/price') . '/' . $id . '.json';
}

function s255_price_kept(int $id): array
{
    static $memo = array();
    if (!isset($memo[$id])) {
        $data = json_decode((string) @file_get_contents(s255_price_file($id)), true);
        if (!is_array($data)) {
            return array();
        }
        $memo[$id] = $data;
    }
    return $memo[$id];
}

function s255_price_keep(int $id, int $ts, array $book): void
{
    $old = s255_price_kept($id);
    if (!$book || ($old && time() > $ts)) {
        return;
    }
    $now = array_intersect_key($book, array('mw' => 1, 'ah' => 1, 'ou' => 1));
    $trail = (array) ($old['trail'] ?? array());
    $last = end($trail) ?: array();
    if (($last['p'] ?? null) !== $now) {
        $trail[] = array('t' => time(), 'p' => $now);
    }
    if (count($trail) > 40) {
        array_splice($trail, 1, 1);
    }
    $tmp = s255_price_file($id) . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($tmp, (string) wp_json_encode(array('ts' => $ts, 'at' => time(), 'book' => $book, 'trail' => $trail))) !== false) {
        @rename($tmp, s255_price_file($id));
    }
}

function s255_price_rows(string $body): Generator
{
    $at = strrpos($body, '"odds":{"');
    if ($at === false) {
        return;
    }
    $at += 7;
    while (preg_match('/\G[,{]"(\d+)":(\{(?:[^{}]++|(?2))*+\})/', $body, $row, 0, $at)) {
        $at += strlen($row[0]);
        yield (int) $row[1] => (array) json_decode($row[2], true);
    }
}

function s255_price_day(string $body): array
{
    $names = array('mw', 'ah', 'ou', 'oe', 'btts', 'h1_mw', 'h1_ah', 'h1_ou', 'h1_oe', 'cs');
    $read = function ($row) use ($names): array {
        $out = array();
        foreach ($names as $i => $key) {
            $cell = array_values((array) ($row[$i] ?? array()));
            if (str_ends_with($key, 'ah') || $key === 'cs' || !$cell) {
                continue;
            }
            $line = str_ends_with($key, 'ou');
            $prices = array_map('s255_price', $line ? array_slice($cell, 1, 2) : $cell);
            if (s255_price_fair($prices)) {
                $out[$key] = $line ? array((string) (float) $cell[0], ...$prices) : $prices;
            }
        }
        return $out;
    };
    $odds = array();
    foreach (s255_price_rows($body) as $id => $row) {
        $now = $read($row['v'] ?? array());
        $cs = array();
        foreach ((array) ($row['v'][array_search('cs', $names, true)] ?? array()) as $cell) {
            if (is_array($cell) && s255_price($cell[1] ?? '') !== '') {
                $cs[str_replace(':', '-', (string) $cell[0])] = s255_price($cell[1]);
            }
        }
        uasort($cs, fn ($a, $b) => (float) $a <=> (float) $b);
        $src = array();
        $books = (array) ($row['b'] ?? array());
        ksort($books);
        foreach ($books as $book) {
            $src[] = array_intersect_key($read($book), array('mw' => 1, 'ou' => 1, 'btts' => 1));
        }
        $odds[$id] = array('now' => $now, 'open' => array_intersect_key($read($row['o'] ?? array()), $now), 'cs' => array_slice($cs, 0, 24, true), 'src' => array_values(array_filter($src)));
    }
    return array('odds' => $odds);
}

function s255_price_live_line(array $rows, string $one, string $two): array
{
    $best = array();
    foreach ($rows as $r) {
        foreach ($r[0] === $one && empty($r[4]) ? $rows : array() as $x) {
            $same = (float) $x[2] === ($one === 'Home' ? -1 : 1) * (float) $r[2];
            if ($x[0] === $two && $same && empty($x[4]) && s255_price_fair(array($r[1], $x[1]))) {
                $rank = array(empty($r[3]) ? 1 : 0, abs((float) $r[1] - (float) $x[1]));
                if (!$best || $rank < $best[0]) {
                    $best = array($rank, array((string) (float) $r[2], s255_price($r[1]), s255_price($x[1])));
                }
            }
        }
    }
    return $best[1] ?? array();
}

function s255_price_live(array $data, array $old): array
{
    $at = array_flip((array) ($data['schema']['odds']['v'] ?? array('mw', 'ah', 'ou', 'btts')));
    $clock = array();
    foreach (s255_rows((array) ($data['schema']['fixture_index'] ?? array()), $data['fixture_index'] ?? array()) as $f) {
        $clock[(string) $f['fid']] = (int) $f['elapsed'];
    }
    $odds = array();
    foreach ((array) ($data['odds'] ?? array()) as $id => $row) {
        $list = function (string $key) use ($row, $at): array {
            $cells = array_map('s255_price', array_values((array) ($row['v'][$at[$key] ?? -1] ?? array())));
            return s255_price_fair($cells) ? $cells : array();
        };
        $now = array_filter(array(
            'mw' => $list('mw'),
            'ah' => s255_price_live_line((array) ($row['b']['33'] ?? array()), 'Home', 'Away'),
            'ou' => s255_price_live_line((array) ($row['b']['36'] ?? array()), 'Over', 'Under'),
            'btts' => $list('btts'),
        ));
        $trail = (array) ($old['odds'][$id]['trail'] ?? array());
        $last = end($trail) ?: array();
        if ($now && ($last['p'] ?? null) !== $now) {
            $trail[] = array('m' => $clock[(string) $id] ?? 0, 'p' => $now);
        }
        $odds[$id] = array('now' => $now, 'trail' => array_slice($trail, -60));
    }
    $data['odds'] = $odds;
    unset($data['market_index'], $data['meta']);
    return $data;
}
