<?php
defined('ABSPATH') || exit;

function s277_against(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s277_jitter(string $key): float
{
    return crc32('gach' . $key) % 1000 / 1000 - 0.5;
}

function s277_corner(int $c, int $r, int $cols, int $rows): array
{
    $x = $c === 0 ? -4 : ($c === $cols ? $cols * 100 + 4 : $c * 100 + s277_jitter("x$c-$r") * 34);
    $y = $r * 100 + s277_jitter("y$c-$r") * ($r === 0 || $r === $rows ? 12 : 30);
    return array($x, $y);
}

function s277_shard(array $box, int $cols, int $rows): array
{
    [$c, $r, $w, $h] = $box;
    $ring = array();
    for ($i = 0; $i < $w; $i++) {
        $ring[] = array($c + $i, $r, 1, 0);
    }
    for ($i = 0; $i < $h; $i++) {
        $ring[] = array($c + $w, $r + $i, 0, 1);
    }
    for ($i = $w; $i > 0; $i--) {
        $ring[] = array($c + $i, $r + $h, -1, 0);
    }
    for ($i = $h; $i > 0; $i--) {
        $ring[] = array($c, $r + $i, 0, -1);
    }
    $points = array();
    foreach ($ring as [$a, $b, $dx, $dy]) {
        $from = s277_corner($a, $b, $cols, $rows);
        $to = s277_corner($a + $dx, $b + $dy, $cols, $rows);
        $key = min($a, $a + $dx) . '-' . min($b, $b + $dy) . ($dx ? 'h' : 'v');
        $points[] = $from;
        $points[] = array(($from[0] + $to[0]) / 2 + ($dx || ($a > 0 && $a < $cols) ? s277_jitter("p$key") * 18 : 0), ($from[1] + $to[1]) / 2 + s277_jitter("q$key") * 16);
    }
    return $points;
}

function s277_path_of(array $points): string
{
    return 'M' . implode(' ', array_map(fn ($p) => round($p[0], 1) . ' ' . round($p[1], 1), $points)) . 'z';
}

function s277_tessera(array $boxes, int $cols, int $rows, string $class): string
{
    $html = '';
    foreach ($boxes as $n => [$box, $kind]) {
        $points = s277_shard($box, $cols, $rows);
        $html .= '<path class="s277-glaze-' . $kind . '" d="' . s277_path_of($points) . '"/>';
        $big = $box[2] > 1;
        $heart = array(($box[0] + $box[2] / 2) * 100 + s277_jitter("m$n") * 30, ($box[1] + $box[3] / 2) * 100 + s277_jitter("n$n") * 30);
        $count = count($points);
        $turn = crc32((string) $n) % 8;
        foreach ($big ? array(array(0, 5), array(9, 14)) : array(array(0, 3), array(5, 7)) as $i => [$a, $b]) {
            $cut = array($heart);
            for ($k = $a; $k <= $b; $k++) {
                $cut[] = $points[($k + $turn) % $count];
            }
            $html .= '<path class="s277-chip-' . $i . '" d="' . s277_path_of($cut) . '"/>';
        }
    }
    return '<svg class="s277-tessera ' . $class . '" viewBox="0 0 ' . $cols * 100 . ' ' . $rows * 100 . '" preserveAspectRatio="none" aria-hidden="true">' . $html . '</svg>';
}

function s277_boxes(array $kinds, int $cols, array $big): array
{
    $taken = $boxes = array();
    foreach ($big as $box) {
        $boxes[] = $box;
        for ($i = 0; $i < $box[0][2]; $i++) {
            for ($j = 0; $j < $box[0][3]; $j++) {
                $taken[$box[0][1] + $j][$box[0][0] + $i] = true;
            }
        }
    }
    $at = 0;
    while ($kinds || $at % $cols || isset($taken[intdiv($at, $cols)])) {
        $c = $at % $cols;
        $r = intdiv($at, $cols);
        if (!isset($taken[$r][$c])) {
            $boxes[] = array(array($c, $r, 1, 1), $kinds ? array_shift($kinds) : 'blank');
        }
        $at++;
    }
    return array($boxes, intdiv($at, $cols));
}

function s277_medals(array $set): string
{
    $rows = array();
    foreach ($set['xi'] as $r) {
        [$line, $spot] = array_map('intval', explode(':', ($r['grid'] ?? '') ?: (array('G' => '1:1', 'D' => '2:1', 'F' => '4:1')[$r['pos'] ?? ''] ?? '3:1')));
        $rows[$line][$spot * 20 + count($rows[$line] ?? array())] = $r;
    }
    krsort($rows);
    $html = '';
    foreach ($rows as $row) {
        ksort($row);
        $html .= '<li><ul>' . implode('', array_map(fn ($r) => '<li class="s277-medal"><b>' . esc_html((string) ($r['num'] ?? '')) . '</b><span>' . esc_html((string) $r['name']) . '</span></li>', $row)) . '</ul></li>';
    }
    return '<ol class="s277-medals">' . $html . '</ol>';
}

function s277_ui_event(array $e): string
{
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $name = fn (array $t) => '<span class="s277-tile-team' . ($t['win'] ? ' s277-tile-won' : '') . '">' . s277_logo($t, 28) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s277_event_open($e, 's277-tile')
        . '<span class="s277-tile-score">' . ($open ? '<b>' . esc_html($e['state'] === 'ns' ? s277_time('H:i', $e['ts']) : $e['label']) . '</b>' : '<b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b>') . '</span>'
        . '<span class="s277-tile-body">' . $name($e['home']) . $name($e['away']) . '<small>' . esc_html(s277_weekday(s277_time('Y-m-d', $e['ts']), true) . ' ' . s277_time('d/m', $e['ts']) . ($e['state'] === 'live' ? ', ' . $e['label'] : '') . ', ' . $e['league']['name']) . '</small></span>'
        . s277_event_close($e);
}

function s277_ui_post(array $p): string
{
    return '<article class="s277-slab"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s277_time('c', $p['ts'])) . '">' . esc_html(s277_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s277_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s277-sheetpage-head"><div class="s277-broken">' . s277_crumbs() . '<h1 class="s277-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s277-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s277_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s277_time('n/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        [$month, $year] = explode('/', (string) $name);
        $html .= '<section class="s277-patch" data-group><h2><small>Tháng</small>' . (int) $month . '<small>' . (int) $year . '</small></h2><div class="s277-patch-tiles">' . implode('', array_map('s277_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s277_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $side = fn (array $t) => '<div class="s277-shelf-team">' . s277_logo($t, 76) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($open ? '' : '<strong>' . esc_html((string) $t['score']) . '</strong>') . '</div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s277-shelf s277-is-' . $e['state'] . '">' . s277_tessera(array(array(array(0, 0, 2, 2), 'w'), array(array(2, 0, 2, 2), 'l')), 4, 2, 's277-shelf-tiles') . $side($e['home']) . $side($e['away']) . '<div class="s277-shelf-note"><p><b>' . esc_html($e['state'] === 'ns' ? s277_time('H:i', $e['ts']) : $e['label']) . '</b> ' . esc_html($e['state'] === 'ns' ? s277_day_label(s277_time('Y-m-d', $e['ts'])) : s277_time('d/m/Y', $e['ts'])) . '</p><p>' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . esc_html($meta ? ', ' . s277_small_first(implode(', ', $meta)) : '') . '</p></div></div>';
}
