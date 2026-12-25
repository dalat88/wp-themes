<?php
defined('ABSPATH') || exit;

function bdlv_fields($schema, array $full): array
{
    return is_array($schema) && count($schema) >= count($full) ? $schema : $full;
}

function bdlv_odds_compare(array $block, string $main_book = ''): array
{
    $fields = bdlv_fields($block['schema']['odds'] ?? null, array('bk', 'bt', 'value', 'odd', 'handicap', 'suspended', 'open'));
    $names = array_map('strval', (array) ($block['bookmakers'] ?? array()));
    $by = array();
    foreach (BDLV_API::rows($fields, $block['odds'] ?? array()) as $r) {
        if (!empty($r['suspended']) || !is_numeric($r['odd'])) {
            continue;
        }
        $bk = (string) $r['bk'];
        $cell = array((string) (float) $r['odd'], is_numeric($r['open']) ? (string) (float) $r['open'] : '');
        $value = trim((string) $r['value']);
        switch ((string) $r['bt']) {
            case '1':
                $i = array('Home' => 0, 'Draw' => 1, 'Away' => 2)[$value] ?? null;
                if ($i !== null) {
                    $by[$bk]['mw'][$i] = $cell;
                }
                break;
            case '4':
            case '19':
                if (preg_match('/^(Home|Away)\s*([+-]?\d+(?:\.\d+)?)$/', $value, $m)) {
                    $by[$bk][$r['bt'] == 4 ? 'ah' : 'h1_ah'][(string) (float) $m[2]][$m[1] === 'Home' ? 0 : 1] = $cell;
                }
                break;
            case '5':
            case '6':
                if (preg_match('/^(Over|Under)\s*(\d+(?:\.\d+)?)$/', $value, $m)) {
                    $by[$bk][$r['bt'] == 5 ? 'ou' : 'h1_ou'][(string) (float) $m[2]][$m[1] === 'Over' ? 0 : 1] = $cell;
                }
                break;
        }
    }
    $main_line = function (array $lines): array {
        $best = null;
        foreach ($lines as $line => $sides) {
            if (!isset($sides[0], $sides[1])) {
                continue;
            }
            $gap = abs((float) $sides[0][0] - (float) $sides[1][0]);
            if ($best === null || $gap < $best[0]) {
                $best = array($gap, (string) $line, $sides[0], $sides[1]);
            }
        }
        return $best ? array_slice($best, 1) : array();
    };
    $rows = array();
    foreach ($by as $bk => $m) {
        $mw = $m['mw'] ?? array();
        ksort($mw);
        $row = array(
            'book' => $names[$bk] ?? ('#' . $bk),
            'mw' => count($mw) === 3 ? array_values($mw) : array(),
            'ah' => $main_line($m['ah'] ?? array()),
            'ou' => $main_line($m['ou'] ?? array()),
            'h1_ah' => $main_line($m['h1_ah'] ?? array()),
            'h1_ou' => $main_line($m['h1_ou'] ?? array()),
        );
        if ($row['mw'] || $row['ah'] || $row['ou']) {
            $rows[] = $row;
        }
    }
    usort($rows, fn ($a, $b) => array($a['book'] !== $main_book, $a['book']) <=> array($b['book'] !== $main_book, $b['book']));
    return $rows;
}

function bdlv_open_price($now, $open, $old_now, $old_open)
{
    $empty = array(null, '', array());
    if (in_array($now, $empty, true) || (!in_array($open, $empty, true) && $open !== $now)) {
        return $open;
    }
    foreach (array($old_open, $old_now, $open) as $price) {
        if (!in_array($price, $empty, true)) {
            return $price;
        }
    }
    return $now;
}

function bdlv_open_row(array $now, array $open, array $old_now, array $old_open, ?array $same = null): array
{
    foreach ($now as $i => $price) {
        $was = $same === null || !empty($same[$i]);
        $open[$i] = bdlv_open_price($price, $open[$i] ?? null, $was ? $old_now[$i] ?? null : null, $was ? $old_open[$i] ?? null : null);
    }
    ksort($open);
    return $open;
}

function bdlv_feed_open(array $j, string $path, array $old): array
{
    if (!$old) {
        return $j;
    }
    if (preg_match('~^odds/\d~', $path)) {
        foreach ((array) ($j['odds'] ?? array()) as $fid => $m) {
            $was = $old['odds'][$fid] ?? null;
            if (!$was || empty($m['v'])) {
                continue;
            }
            $same = array_map(fn ($a, $b) => $a !== null && $a === $b, $m['s'] ?? array(), $was['s'] ?? array());
            $j['odds'][$fid]['o'] = bdlv_open_row($m['v'], $m['o'] ?? array(), $was['v'] ?? array(), $was['o'] ?? array(), $same);
            foreach ($m['b'] ?? array() as $bk => $row) {
                $j['odds'][$fid]['bo'][$bk] = bdlv_open_row($row, $m['bo'][$bk] ?? array(), $was['b'][$bk] ?? array(), $was['bo'][$bk] ?? array());
            }
        }
        return $j;
    }
    if (!str_starts_with($path, 'match/')) {
        return $j;
    }
    $at = array_flip(bdlv_fields($j['odds']['schema']['odds'] ?? null, array('bk', 'bt', 'value', 'odd', 'handicap', 'suspended', 'open')));
    $key = fn (array $r) => ($r[$at['bk']] ?? '') . '|' . ($r[$at['bt']] ?? '') . '|' . ($r[$at['value']] ?? '');
    $was = array();
    foreach ((array) ($old['odds']['odds'] ?? array()) as $r) {
        $was[$key($r)] = $r;
    }
    foreach ((array) ($j['odds']['odds'] ?? array()) as $n => $r) {
        $o = $was[$key($r)] ?? array();
        $j['odds']['odds'][$n][$at['open']] = bdlv_open_price($r[$at['odd']] ?? null, $r[$at['open']] ?? null, $o[$at['odd']] ?? null, $o[$at['open']] ?? null);
    }
    foreach ((array) ($j['odds_best']['row']['b'] ?? array()) as $bk => $row) {
        $o = $old['odds_best']['row'] ?? array();
        $j['odds_best']['row']['bo'][$bk] = bdlv_open_row((array) $row, (array) ($j['odds_best']['row']['bo'][$bk] ?? array()), (array) ($o['b'][$bk] ?? array()), (array) ($o['bo'][$bk] ?? array()));
    }
    $fields = (array) ($j['main_odds']['schema']['main_odds'] ?? array());
    $names = (array) ($j['main_odds']['schema']['src'] ?? array());
    $now = BDLV_API::row($fields, $j['main_odds']['row'] ?? array());
    $was = BDLV_API::row($fields, $old['main_odds']['row'] ?? array());
    if ($now && $was && $names) {
        $list = fn (array $row) => array_map(fn ($name) => $row[$name] ?? null, $names);
        $same = array_map(fn ($a, $b) => $a !== null && $a === $b, (array) ($now['src'] ?? array()), (array) ($was['src'] ?? array()));
        $j['main_odds']['row'][array_search('open', $fields, true)] = bdlv_open_row($list($now), (array) ($now['open'] ?? array()), $list($was), (array) ($was['open'] ?? array()), $same);
    }
    return $j;
}
add_filter('bdlv_feed_slim', 'bdlv_feed_open', 20, 3);

function bdlv_pair_ok($a, $b): bool
{
    if (!is_numeric($a) || !is_numeric($b) || (float) $a <= 1 || (float) $b <= 1) {
        return false;
    }
    $sum = 1 / (float) $a + 1 / (float) $b;
    return $sum > .98 && $sum < 1.2;
}

function bdlv_median(array $values): float
{
    sort($values);
    $n = count($values);
    return $n ? ($values[intdiv($n - 1, 2)] + $values[intdiv($n, 2)]) / 2 : 0.0;
}

function bdlv_price(float $v): string
{
    return (string) round($v, 2);
}

function bdlv_market_line(array $books, string $mk): array
{
    $by = array();
    $all = array();
    foreach ($books as $b) {
        $row = $b[$mk] ?? array();
        if (count($row) === 3 && bdlv_pair_ok($row[1][0], $row[2][0])) {
            $by[(string) $row[0]][] = array((float) $row[1][0], (float) $row[2][0]);
            $all[] = (float) $row[0];
        }
    }
    if (!$all) {
        return array();
    }
    $mid = bdlv_median($all);
    uksort($by, fn ($a, $b) => array(-count($by[$a]), abs((float) $a - $mid)) <=> array(-count($by[$b]), abs((float) $b - $mid)));
    $line = (string) array_key_first($by);
    return array($line, bdlv_price(bdlv_median(array_column($by[$line], 0))), bdlv_price(bdlv_median(array_column($by[$line], 1))), count($by[$line]), count($all));
}

function bdlv_market_open(array $books, string $mk): array
{
    $line = $mk === 'mw' ? '' : (bdlv_market_line($books, $mk)[0] ?? '');
    $by = array();
    foreach ($books as $b) {
        $row = $b[$mk] ?? array();
        if (count($row) !== 3 || ($mk !== 'mw' && ((string) $row[0] !== $line || !bdlv_pair_ok($row[1][0], $row[2][0])))) {
            continue;
        }
        foreach ($mk === 'mw' ? $row : array_slice($row, 1) as $i => $cell) {
            if (!is_numeric($cell[1])) {
                return array();
            }
            $by[$i][] = (float) $cell[1];
        }
    }
    return array_map(fn ($prices) => bdlv_price(bdlv_median($prices)), $by);
}

function bdlv_market_1x2(array $books): array
{
    $rows = array_values(array_filter(array_column($books, 'mw')));
    if (!$rows) {
        return array();
    }
    $at = fn (int $i) => bdlv_price(bdlv_median(array_map(fn ($r) => (float) $r[$i][0], $rows)));
    return array($at(0), $at(1), $at(2), count($rows));
}

function bdlv_fair(array $prices): array
{
    $raw = array_map(fn ($p) => 1 / (float) $p, $prices);
    $sum = array_sum($raw);
    return array_map(fn ($p) => $p / $sum, $raw);
}

function bdlv_grid(float $h, float $a): array
{
    $p = function (float $mean): array {
        $row = array(exp(-$mean));
        for ($k = 1; $k <= 10; $k++) {
            $row[$k] = $row[$k - 1] * $mean / $k;
        }
        return $row;
    };
    [$ph, $pa] = array($p($h), $p($a));
    $grid = array();
    foreach ($ph as $i => $x) {
        foreach ($pa as $j => $y) {
            $grid[$i][$j] = $x * $y;
        }
    }
    return $grid;
}

function bdlv_settle(float $diff): float
{
    $diff = round($diff, 2);
    return match (true) {
        $diff >= .5 => 1.0,
        $diff > 0 => .5,
        $diff === 0.0 => 0.0,
        $diff > -.5 => -.5,
        default => -1.0,
    };
}

function bdlv_grid_side(array $grid, callable $value): float
{
    $win = $lose = 0.0;
    foreach ($grid as $h => $row) {
        foreach ($row as $a => $p) {
            $s = bdlv_settle($value($h, $a));
            $s > 0 ? $win += $p * $s : $lose -= $p * $s;
        }
    }
    return $win + $lose > 0 ? $win / ($win + $lose) : .5;
}

function bdlv_grid_1x2(array $grid): array
{
    $out = array(0.0, 0.0, 0.0);
    foreach ($grid as $h => $row) {
        foreach ($row as $a => $p) {
            $out[1 - ($h <=> $a)] += $p;
        }
    }
    $sum = array_sum($out);
    return array_map(fn ($p) => $p / $sum, $out);
}

function bdlv_market_goals(array $mw, array $ou): array
{
    [$ph, , $pa] = bdlv_fair($mw);
    $over = bdlv_fair(array($ou[1], $ou[2]))[0];
    $total = (float) $ou[0];
    $gap = 0.0;
    $means = fn ($t, $g) => array(max(.1, ($t + $g) / 2), max(.1, ($t - $g) / 2));
    for ($round = 0; $round < 5; $round++) {
        for ([$lo, $hi, $i] = array(.6, 8.0, 0); $i < 18; $i++) {
            $total = ($lo + $hi) / 2;
            bdlv_grid_side(bdlv_grid(...$means($total, $gap)), fn ($h, $a) => $h + $a - (float) $ou[0]) < $over ? $lo = $total : $hi = $total;
        }
        for ([$lo, $hi, $i] = array(-$total, $total, 0); $i < 18; $i++) {
            $gap = ($lo + $hi) / 2;
            $x = bdlv_grid_1x2(bdlv_grid(...$means($total, $gap)));
            $x[0] - $x[2] < $ph - $pa ? $lo = $gap : $hi = $gap;
        }
    }
    return $means($total, $gap);
}

function bdlv_live_line(array $rows, string $a, string $b): array
{
    foreach ($rows as $r) {
        if ($r[0] !== $a || empty($r[3]) || !empty($r[4])) {
            continue;
        }
        foreach ($rows as $x) {
            $same = (float) $x[2] === ($a === 'Home' ? -1 : 1) * (float) $r[2];
            if ($x[0] === $b && $same && empty($x[4]) && bdlv_pair_ok($r[1], $x[1])) {
                return array((string) (float) $r[2], bdlv_price((float) $r[1]), bdlv_price((float) $x[1]));
            }
        }
    }
    return array();
}
