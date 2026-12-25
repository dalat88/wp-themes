<?php
defined('ABSPATH') || exit;

function s266_nut(array $t, int $size = 30): string
{
    return '<span class="s266-nut"><span>' . s266_logo($t, $size) . '</span></span>';
}

function s266_ui_event(array $e): string
{
    $score = s266_event_score($e, '-');
    $mid = $score !== '-' ? '<b>' . esc_html($score) . '</b><small>' . esc_html($e['state'] === 'live' ? $e['label'] : s266_time('d/m', $e['ts'])) . '</small>' : '<b>' . esc_html($e['state'] === 'ns' ? s266_time('H:i', $e['ts']) : '') . '</b><small>' . esc_html($e['state'] === 'ns' ? s266_time('d/m', $e['ts']) : $e['label']) . '</small>';
    $side = fn (array $t, string $end) => '<span class="s266-joint-' . $end . ($t['win'] ? ' s266-joint-won' : '') . '">' . s266_nut($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s266_event_open($e, 's266-joint') . $side($e['home'], 'left') . '<span class="s266-joint-axis"><time datetime="' . esc_attr(s266_time('c', $e['ts'])) . '">' . $mid . '</time></span>' . $side($e['away'], 'right') . s266_event_close($e);
}

function s266_ui_post(array $p): string
{
    return '<article class="s266-memo"><time datetime="' . esc_attr(s266_time('c', $p['ts'])) . '">' . esc_html(s266_time('d.m.Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s266_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s266-document-head s266-sheet-head"><div>' . s266_crumbs() . '<h1 class="s266-document-title">' . esc_html($title) . '</h1></div>' . ($lead !== '' || $side !== '' ? '<div>' . ($lead !== '' ? '<p class="s266-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' : '') . '</header>';
}

function s266_by_day(array $events, bool $back = false): string
{
    $html = '';
    foreach (s266_event_days($events, $back) as $day => $items) {
        $html .= '<section class="s266-assembly s266-tray" data-group><header class="s266-assembly-head"><h3 class="s266-assembly-name">' . esc_html(s266_day_label($day)) . '</h3><span class="s266-assembly-count">' . count($items) . ' trận</span></header><div class="s266-assembly-list">' . implode('', array_map('s266_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s266_size_line(float $part, string $text): string
{
    $x = round(max(8, min(100, $part)), 1) . '%';
    return '<span class="s266-size"><svg width="100%" height="22" aria-hidden="true"><path d="M1 2v18"/><line x1="1" y1="11" x2="' . $x . '" y2="11"/><path class="s266-size-tip" d="M1 11l9-4v8z"/><svg x="' . $x . '" overflow="visible"><path d="M-1 2v18"/><path class="s266-size-tip" d="M-1 11l-9-4v8z"/></svg></svg><b>' . esc_html($text) . '</b></span>';
}

function s266_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $list = $max ? array_slice($group['rows'], 0, $max) : $group['rows'];
    $top = max(1, ...array_map(fn ($r) => (int) $r['pts'], $group['rows'] ?: array(array('pts' => 1))));
    $rows = '';
    $zone = '';
    foreach ($list as $r) {
        $gd = (int) $r['gd'];
        $name = $r['zone'][1];
        $rows .= '<tr class="' . esc_attr(trim($r['zone'][0] . ($name !== $zone && $rows !== '' ? ' s266-cut' : ''))) . '"><td class="s266-rank-no"><span>' . (int) $r['rk'] . '</span></td><th scope="row">' . s266_who($r['team'], 24) . ($name !== $zone && $name !== '' ? '<small>' . esc_html(s266_small_first($name)) . '</small>' : '') . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s266-broad">' . (int) $r['w'] . '</td><td class="s266-broad">' . (int) $r['d'] . '</td><td class="s266-broad">' . (int) $r['l'] . '</td><td class="s266-broad">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s266-rank-size">' . s266_size_line(100 * (int) $r['pts'] / $top, (string) (int) $r['pts']) . '</td></tr>';
        $zone = $name;
    }
    return '<div class="s266-slider"><table class="s266-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col">Hạng</th><th scope="col">Đội</th><th scope="col">Trận</th>'
        . ($wide ? '<th scope="col" class="s266-broad">Thắng</th><th scope="col" class="s266-broad">Hoà</th><th scope="col" class="s266-broad">Thua</th><th scope="col" class="s266-broad">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s266_rank_keys(array $group): string
{
    return '';
}

function s266_polar(float $x, float $y, float $r, float $angle): string
{
    return round($x + $r * cos(deg2rad($angle)), 1) . ' ' . round($y + $r * sin(deg2rad($angle)), 1);
}

function s266_wheel(float $x, float $y, int $count, float $turn, array $teeth, string $hub, string $class): string
{
    $m = 13;
    $r = $m * $count / 2;
    $step = 360 / $count;
    $html = '';
    for ($i = 0; $i < $count; $i++) {
        $a = $turn + $i * $step;
        $path = '<path class="s266-tooth ' . ($teeth[$i]['class'] ?? '') . '" d="M' . s266_polar($x, $y, $r - 15, $a - $step * .29) . 'L' . s266_polar($x, $y, $r, $a - $step * .2) . 'L' . s266_polar($x, $y, $r + 10, $a - $step * .1) . 'L' . s266_polar($x, $y, $r + 10, $a + $step * .1) . 'L' . s266_polar($x, $y, $r, $a + $step * .2) . 'L' . s266_polar($x, $y, $r - 15, $a + $step * .29) . 'z"/>';
        $html .= str_replace('%', $path, $teeth[$i]['wrap'] ?? '%');
    }
    $ring = $r - 14;
    return '<g class="' . $class . '"><circle class="s266-wheel-body" cx="' . $x . '" cy="' . $y . '" r="' . $ring . '"/>' . $html . '<circle class="s266-wheel-pitch" cx="' . $x . '" cy="' . $y . '" r="' . $r . '"/>' . $hub . '</g>';
}

function s266_gearbox(array $rounds, string $now, array $rows, array $set): string
{
    $names = array_values(array_filter(array_map('strval', array_keys($rounds)), fn ($n) => preg_match('/^Vòng \d+$/u', $n)));
    natsort($names);
    $names = array_values($names);
    $here = (int) array_search($now, $names, true);
    $count = count($names);
    $teams = count($rows);
    $games = count($set);
    if ($count < 12 || $teams < 8 || $games < 4) {
        return '';
    }
    $turn = -90.0;
    $teeth = $text = array();
    foreach ($names as $i => $name) {
        $no = (string) (int) preg_replace('/\D+/', '', $name);
        $a = $turn + $i * 360 / $count;
        $text[] = '<text class="s266-tooth-no' . ($name === $now ? ' s266-tooth-here' : '') . '" x="' . explode(' ', s266_polar(250, 300, 13 * $count / 2 - 31, $a))[0] . '" y="' . (float) explode(' ', s266_polar(250, 300, 13 * $count / 2 - 31, $a))[1] . '" dy="5">' . $no . '</text>';
        $teeth[] = array('class' => $name === $now ? 's266-tooth-now' : ($i < $here ? 's266-tooth-done' : ''), 'wrap' => '<a href="' . esc_url(s266_view_link('rounds', s266_slug($name))) . '" aria-label="' . esc_attr($name) . '" tabindex="-1">%' . end($text) . '</a>');
    }
    $big = s266_wheel(250, 300, $count, $turn, $teeth, '<circle class="s266-wheel-hole" cx="250" cy="300" r="108"/><path class="s266-wheel-axis" d="M250 36V62M250 150V450M250 538V564M-14 300H12M100 300H400M488 300H514"/><circle class="s266-wheel-hub" cx="250" cy="300" r="84"/><text class="s266-hub-small" x="250" y="268">vòng</text><text class="s266-hub-big" x="250" y="324">' . (int) preg_replace('/\D+/', '', $now) . '</text><text class="s266-hub-small" x="250" y="352">trên ' . $count . '</text>', 's266-wheel-main');
    $mesh = function (int $slot, int $n) use ($count, $turn): array {
        $a = $turn + $slot * 360 / $count;
        $far = 13 * ($count + $n) / 2 + 1;
        return array(250 + $far * cos(deg2rad($a)), 300 + $far * sin(deg2rad($a)), $a + 180 + 180 / $n);
    };
    [$x, $y, $t] = $mesh((int) round($count * .325), $teams);
    $clubs = $logos = array();
    foreach (array_values($rows) as $i => $r) {
        $clubs[] = array();
        [$lx, $ly] = explode(' ', s266_polar($x, $y, 13 * $teams / 2 - 36, $t + $i * 360 / $teams));
        $logos[] = $r['team']['logo'] !== '' ? '<image href="' . esc_url($r['team']['logo']) . '" x="' . ((float) $lx - 11) . '" y="' . ((float) $ly - 11) . '" width="22" height="22"/>' : '';
    }
    $x = round($x, 1);
    $y = round($y, 1);
    $club = s266_wheel($x, $y, $teams, $t, $clubs, implode('', $logos) . '<circle class="s266-wheel-hub" cx="' . $x . '" cy="' . $y . '" r="46"/><text class="s266-hub-mid" x="' . $x . '" y="' . ($y + 8) . '">' . $teams . '</text><text class="s266-hub-small" x="' . $x . '" y="' . ($y + 28) . '">đội</text>', 's266-wheel-side');
    [$x, $y, $t] = $mesh((int) round($count * .147), $games);
    $x = round($x, 1);
    $y = round($y, 1);
    $set = array_map(fn ($e) => array('class' => $e['state'] === 'ft' ? 's266-tooth-done' : 's266-tooth-now'), array_values($set));
    $game = s266_wheel($x, $y, $games, $t, $set, '<circle class="s266-wheel-hub" cx="' . $x . '" cy="' . $y . '" r="34"/><text class="s266-hub-mid" x="' . $x . '" y="' . ($y + 5) . '">' . $games . '</text><text class="s266-hub-small" x="' . $x . '" y="' . ($y + 22) . '">trận</text>', 's266-wheel-side');
    return '<figure class="s266-gears"><svg viewBox="-16 34 706 586" role="img" aria-label="' . esc_attr($now . ' trên ' . $count . ' vòng, ' . $teams . ' đội, ' . $games . ' trận trong vòng') . '">' . $big . $club . $game . '</svg><figcaption>Bánh lớn: mỗi răng một vòng, răng đen là vòng đã qua, răng đỏ là vòng đang tới. Bánh giữa gắn ' . $teams . ' đội. Bánh nhỏ: số trận của vòng. Còn ' . ($count - $here) . ' vòng phải quay.</figcaption></figure>';
}

function s266_shaft(array $n): string
{
    $names = array('home' => 'Chủ nhà thắng', 'draw' => 'Hoà', 'away' => 'Khách thắng');
    $half = array('home' => 56, 'draw' => 34, 'away' => 46);
    $x = 20.0;
    $html = $words = '';
    foreach ($names as $key => $name) {
        $w = 560 * $n[$key] / $n['done'];
        $x2 = round($x + $w, 1);
        $x = round($x, 1);
        $html .= '<rect class="s266-shaft-' . $key . '" x="' . $x . '" y="' . (80 - $half[$key]) . '" width="' . round($w, 1) . '" height="' . 2 * $half[$key] . '"/><path class="s266-shaft-size" d="M' . $x . ' 142v36M' . $x2 . ' 142v36M' . $x . ' 166H' . $x2 . '"/><path class="s266-size-tip" d="M' . $x . ' 166l9-4v8zM' . $x2 . ' 166l-9-4v8z"/><text x="' . ($x + $w / 2) . '" y="196">' . round(100 * $n[$key] / $n['done']) . '%</text>';
        $words .= '<li class="s266-cutting-' . $key . '"><b>' . $name . '</b> ' . (int) $n[$key] . ' trận</li>';
        $x = $x2;
    }
    return '<svg class="s266-shaft" viewBox="0 10 600 196" aria-hidden="true"><defs><pattern id="s266-hatch" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><path d="M0 0V9"/></pattern></defs>' . $html . '<path class="s266-wheel-axis" d="M0 80H600"/></svg><ul class="s266-cutting">' . $words . '</ul>';
}

function s266_rack(int $goals): string
{
    $d = 'M0 24V12';
    for ($i = 0; $i < $goals; $i++) {
        $d .= 'l5-9h6l5 9h4';
    }
    $w = $goals * 20;
    return '<svg class="s266-rack" width="' . $w . '" height="24" viewBox="0 0 ' . $w . ' 24" aria-hidden="true"><path d="' . $d . 'V24z"/></svg>';
}

function s266_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s266-mount-side">' . s266_nut($t, 88) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $cells = '';
    foreach (array_filter(array('Giải' => $e['league']['name'], 'Vòng' => preg_replace('/^Vòng /u', '', $e['round']), 'Bóng lăn' => s266_time('H:i d.m.Y', $e['ts']), 'Sân' => $e['venue'], 'Trọng tài' => $m['referee'], 'Ghi chú' => $e['note'])) as $name => $value) {
        $cells .= '<div><dt>' . $name . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<div class="s266-mount s266-is-' . esc_attr($e['state']) . '"><div class="s266-mount-draw">' . $side($e['home']) . '<div class="s266-mount-mid"><span>' . esc_html($e['state'] === 'ns' ? s266_day_label(s266_time('Y-m-d', $e['ts'])) : $e['label']) . '</span><strong>' . esc_html($e['state'] === 'ns' ? s266_time('H:i', $e['ts']) : s266_event_score($e, '-')) . '</strong></div>' . $side($e['away']) . '</div><dl>' . $cells . '</dl></div>';
}
