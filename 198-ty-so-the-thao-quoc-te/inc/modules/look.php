<?php
defined('ABSPATH') || exit;

function s200_zone_gap(string $zone): string
{
    $now = new DateTimeImmutable('now');
    $gap = ((new DateTimeZone($zone))->getOffset($now) - (new DateTimeZone('Asia/Ho_Chi_Minh'))->getOffset($now)) / HOUR_IN_SECONDS;
    return $gap < 0 ? 'chậm ' . s200_number(abs($gap)) . ' giờ' : 'nhanh ' . s200_number($gap) . ' giờ';
}

function s200_spot(string $land): ?array
{
    static $map = null;
    if ($map === null) {
        foreach (S200_SPOTS as $key => $set) {
            $map[S200_LANDS[$key] ?? str_replace('-', ' ', $key)] = $set;
            $map[str_replace('-', ' ', $key)] = $set;
            $map[$set[2]] = $set;
        }
    }
    return $map[$land] ?? null;
}

function s200_land_name(string $land): string
{
    return s200_spot($land)[2] ?? $land;
}

function s200_project(float $lat, float $lon, float $lat0, float $lon0): array
{
    [$a, $b, $c, $d] = array_map('deg2rad', array($lat, $lon, $lat0, $lon0));
    return array(
        round(300 + 280 * cos($a) * sin($b - $d), 1),
        round(300 - 280 * (cos($c) * sin($a) - sin($c) * cos($a) * cos($b - $d)), 1),
        sin($c) * sin($a) + cos($c) * cos($a) * cos($b - $d),
    );
}

function s200_globe_line(array $points, float $lat0, float $lon0): string
{
    $path = '';
    $pen = false;
    foreach ($points as [$lat, $lon]) {
        [$x, $y, $z] = s200_project($lat, $lon, $lat0, $lon0);
        if ($z < 0) {
            $pen = false;
            continue;
        }
        $path .= ($pen ? 'L' : 'M') . $x . ' ' . $y;
        $pen = true;
    }
    return $path !== '' ? '<path d="' . $path . '"/>' : '';
}

function s200_globe(array $count, float $lat0, float $lon0, array $marks = array()): string
{
    $lines = '';
    for ($lon = -180; $lon < 180; $lon += 20) {
        $lines .= s200_globe_line(array_map(fn ($t) => array($t, $lon), range(-80, 80, 5)), $lat0, $lon0);
    }
    for ($lat = -60; $lat <= 80; $lat += 20) {
        $lines .= s200_globe_line(array_map(fn ($t) => array($lat, $t), range(-180, 180, 5)), $lat0, $lon0);
    }
    $dots = $tags = '';
    foreach ($count as $land => $n) {
        $spot = s200_spot((string) $land);
        if (!$spot) {
            continue;
        }
        [$x, $y, $z] = s200_project($spot[0], $spot[1], $lat0, $lon0);
        if ($z < 0.08) {
            continue;
        }
        $at = array_search($land, $marks, true);
        $r = round(min(24, 4 + 2.1 * sqrt($n)), 1);
        $dots .= '<circle class="s200-globe-dot" cx="' . $x . '" cy="' . $y . '" r="' . $r . '"><title>' . esc_html($spot[2] . ': ' . $n . ' trận') . '</title></circle>';
        if ($at !== false) {
            $tags .= '<g class="s200-globe-tag"><circle cx="' . $x . '" cy="' . $y . '" r="15"/><text x="' . $x . '" y="' . ($y + 6) . '" text-anchor="middle">' . ($at + 1) . '</text></g>';
        }
    }
    return '<svg class="s200-globe" viewBox="0 0 600 600" width="600" height="600" role="img" aria-label="Quả cầu kinh vĩ, mỗi chấm là một quốc gia có trận"><circle class="s200-globe-sea" cx="300" cy="300" r="280"/><g class="s200-globe-net">' . $lines . '</g>' . $dots . $tags . '</svg>';
}

function s200_ui_event(array $e): string
{
    $open = $e['home']['score'] === '';
    $note = $e['state'] === 'ns' ? s200_time('d/m', $e['ts']) : $e['label'];
    $side = fn (array $t, string $at) => '<span class="s200-flight-' . $at . ($t['win'] ? ' s200-flight-won' : '') . '"><em>' . esc_html($t['name']) . '</em>' . ($open ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    return s200_event_open($e, 's200-flight') . $side($e['home'], 'home') . '<span class="s200-flight-arc"><svg viewBox="0 0 100 26" width="100" height="26" aria-hidden="true"><path d="M5 22Q50-6 95 22"/><circle cx="5" cy="22" r="3.5"/><circle cx="95" cy="22" r="3.5"/></svg><time>' . esc_html(s200_event_hour($e)) . '</time><small>' . esc_html($note) . '</small></span>' . $side($e['away'], 'away') . s200_event_close($e);
}

function s200_ui_post(array $p): string
{
    return '<article class="s200-postcard"><a href="' . esc_url($p['url']) . '"><span class="s200-postcard-text"><small>' . esc_html($p['cat']) . '</small><strong>' . esc_html($p['title']) . '</strong></span><time datetime="' . esc_attr(s200_time('c', $p['ts'])) . '"><b>' . esc_html(s200_time('d', $p['ts'])) . '</b>' . esc_html(s200_time('m/Y', $p['ts'])) . '</time></a></article>';
}

function s200_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s200-document-head">' . s200_crumbs() . '<h1 class="s200-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s200-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s200_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    $land = s200_land_name($l['country']);
    return '<header class="s200-cluster-head">' . s200_league_mark($l) . '<h3 class="s200-cluster-name">' . ($land !== '' ? esc_html($land) . ' <small>' . $name . '</small>' : $name) . '</h3><span class="s200-cluster-count">' . count($group['items']) . ' trận</span></header>';
}

function s200_lands_now(array $events): array
{
    $lands = array();
    foreach ($events as $e) {
        $spot = s200_spot($e['league']['country']);
        if ($spot) {
            $lands[$spot[2]][] = $e;
        }
    }
    uasort($lands, fn ($a, $b) => count($b) <=> count($a));
    return $lands;
}

function s200_land_pick(array $events): array
{
    $rank = array('live' => 0, 'ft' => 1, 'ns' => 2);
    usort($events, fn ($a, $b) => array($rank[$a['state']] ?? 3, $a['state'] === 'ft' ? -$a['ts'] : $a['ts']) <=> array($rank[$b['state']] ?? 3, $b['state'] === 'ft' ? -$b['ts'] : $b['ts']));
    return $events[0];
}

function s200_land_cards(array $lands, array $keys, int $from): string
{
    $html = '';
    foreach ($keys as $i => $land) {
        $e = s200_land_pick($lands[$land]);
        $html .= '<li><h2><i>' . ($from + $i) . '</i>' . esc_html(s200_land_name($land)) . '<small>' . esc_html(S200_SPORTS[$e['sport']][0]) . '</small></h2>' . s200_ui_event($e) . '</li>';
    }
    return '<ol class="s200-shore" start="' . $from . '">' . $html . '</ol>';
}

function s200_belts(array $lands): string
{
    $belts = array();
    foreach ($lands as $land => $items) {
        $lat = s200_spot($land)[0];
        $belts[max(-40, (int) floor($lat / 10) * 10)][$land] = count($items);
    }
    krsort($belts);
    $html = '';
    foreach ($belts as $lat => $set) {
        $row = '';
        foreach ($set as $land => $n) {
            $row .= '<li' . ($n >= 10 ? ' class="s200-belt-big"' : '') . '>' . esc_html(s200_land_name($land)) . ' <b>' . $n . '</b></li>';
        }
        $html .= '<li><h3>' . ($lat === 0 ? '0 tới 10° bắc' : ($lat > 0 ? $lat . ' tới ' . ($lat + 10) . '° bắc' : abs($lat + 10) . ' tới ' . abs($lat) . '° nam')) . '</h3><ul>' . $row . '</ul></li>';
    }
    return '<ol class="s200-belts">' . $html . '</ol>';
}

function s200_sport_box(string $key, string $name, array $items, bool $open): string
{
    $lands = count(array_unique(array_column(array_column($items, 'league'), 'country')));
    return '<details class="s200-sport" data-sport="' . esc_attr($key) . '"' . ($open ? ' open' : '') . '><summary><h2 class="s200-sport-name">' . esc_html($name) . '</h2><span>' . count($items) . ' trận' . (isset(S200_SPORTS[$key]) ? ' ở ' . $lands . ' khu vực' : '') . '</span>' . s200_icon('down', 22) . '</summary><div class="s200-sport-in">' . s200_groups($items) . '</div></details>';
}

function s200_sport_groups(array $events): string
{
    $html = '';
    foreach (S200_SITE['sports'] as $sport) {
        $items = array_values(array_filter($events, fn ($e) => $e['sport'] === $sport));
        $html .= $items ? s200_sport_box($sport, S200_SPORTS[$sport][0], $items, $html === '') : '';
    }
    return $html;
}

function s200_game_groups(array $events): string
{
    $html = '';
    foreach (array_count_values(array_column($events, 'game')) as $game => $n) {
        $html .= s200_sport_box((string) $game, S200_GAMES[$game][2] ?? 'Game khác', array_values(array_filter($events, fn ($e) => $e['game'] === $game)), $html === '');
    }
    return $html;
}

function s200_sport_league_table(array $events): string
{
    $sets = array();
    foreach (s200_sp_leagues($events) as $l) {
        $sets[s200_land_name($l['league']['country'])][] = $l;
    }
    uasort($sets, fn ($a, $b) => array_sum(array_column($b, 'games')) <=> array_sum(array_column($a, 'games')));
    $html = '';
    foreach ($sets as $land => $leagues) {
        $rows = array();
        foreach ($leagues as $l) {
            $d = $l['done'];
            $rows[] = array('<span class="s200-quoteone-name"><b>' . esc_html($l['league']['name']) . '</b><small>' . esc_html(S200_SPORTS[$l['sport']][0]) . '</small></span>', (string) $l['games'], $d ? s200_number($l['points'] / $d, 1) . ' ' . esc_html(S200_SPORTS[$l['sport']][1]) : '–', $d ? round(100 * $l['home'] / $d) . '%' : '–');
        }
        $html .= '<details class="s200-peoples"><summary><b>' . esc_html((string) $land ?: 'Chưa rõ nước') . '</b><span>' . count($leagues) . ' giải, ' . array_sum(array_column($leagues, 'games')) . ' trận</span></summary>' . s200_table(array('Giải', 'Trận', 'Tổng mỗi trận', 'Chủ nhà thắng'), $rows) . '</details>';
    }
    return '<div class="s200-nations">' . $html . '</div>';
}
