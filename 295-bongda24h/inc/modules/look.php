<?php
defined('ABSPATH') || exit;

function s203_ui_event(array $e): string
{
    $side = fn (array $t, string $at) => '<span class="s203-double-team s203-double-' . $at . ($t['win'] ? ' s203-double-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . s203_logo($t, 26) . '</span>';
    $score = s203_event_score($e, ':');
    return s203_event_open($e, 's203-double')
        . '<span class="s203-double-time">' . esc_html($e['state'] !== 'ns' ? s203_time(s203_is_old($e) ? 'd/m/y' : 'H:i', $e['ts']) : (s203_time('Y-m-d', $e['ts']) === s203_day() ? '' : s203_time('d/m', $e['ts']))) . '</span>'
        . $side($e['home'], 'home')
        . '<b class="s203-double-mid">' . esc_html($score === ':' ? s203_time('H:i', $e['ts']) : $score) . '</b>'
        . $side($e['away'], 'away')
        . '<span class="s203-double-state">' . esc_html($e['state'] === 'ns' ? '' : ($e['state'] === 'ft' ? 'Xong' : $e['label'])) . '</span>'
        . s203_event_close($e);
}

function s203_is_old(array $e): bool
{
    return $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
}

function s203_ui_post(array $p): string
{
    return '<article class="s203-read"><time datetime="' . esc_attr(s203_time('c', $p['ts'])) . '"><b>' . esc_html(s203_time('d', $p['ts'])) . '</b>' . esc_html(s203_time('m/Y', $p['ts'])) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p></div></article>';
}

function s203_ticks(int $from, int $to, int $step = 6): string
{
    $html = '';
    for ($a = 0; $a < 360; $a += $step) {
        $c = cos(deg2rad($a));
        $s = sin(deg2rad($a));
        $in = $a % 30 ? $from : $from - 8;
        $html .= '<line x1="' . round($to * $c, 1) . '" y1="' . round($to * $s, 1) . '" x2="' . round($in * $c, 1) . '" y2="' . round($in * $s, 1) . '"/>';
    }
    return '<g class="s203-look-ticks" aria-hidden="true">' . $html . '</g>';
}

function s203_hands(int $hour, int $minute, int $second): string
{
    $h = (int) s203_time('G');
    $m = (int) s203_time('i');
    return '<g aria-hidden="true"><path data-hand="h" class="s203-look-hand" d="M-5 14L-4 -' . $hour . 'L4 -' . $hour . 'L5 14z" transform="rotate(' . ($h % 12 * 30 + $m / 2) . ')"/><path data-hand="m" class="s203-look-hand" d="M-3.500 18L-2.500 -' . $minute . 'L2.500 -' . $minute . 'L3.500 18z" transform="rotate(' . $m * 6 . ')"/><path data-hand="s" class="s203-look-second" d="M-1.200 30L-1 -' . $second . 'L1 -' . $second . 'L1.200 30z"/><circle class="s203-look-pin" r="8"/></g>';
}

function s203_subdial(int $x, int $y, int $n, int $all, string $name, string $url, string $kind): string
{
    $round = 2 * M_PI * 46;
    $part = $all ? $n / $all : 0;
    $body = '<circle class="s203-second-face" r="52"/><circle class="s203-second-rail" r="46"/><circle class="s203-second-fill" r="46" transform="rotate(-90)" stroke-dasharray="' . round($round * $part, 1) . ' ' . round($round, 1) . '"/><text class="s203-second-no" y="7">' . $n . '</text><text class="s203-second-name" y="25">' . esc_html($name) . '</text>';
    $open = 'class="s203-second s203-second-' . $kind . '" transform="translate(' . $x . ' ' . $y . ')"';
    return $url !== '' ? '<a ' . $open . ' href="' . esc_url($url) . '" aria-label="' . esc_attr($n . ' trận ' . $name) . '">' . $body . '</a>' : '<g ' . $open . '>' . $body . '</g>';
}

function s203_watch(array $n): string
{
    $days = '';
    foreach (range(-5, 6) as $i) {
        $d = s203_day($i);
        $a = deg2rad($i * 30 - 90);
        $x = round(213 * cos($a), 1);
        $y = round(213 * sin($a), 1);
        $url = $i === 0 ? s203_url('fixtures') : s203_view_link(s203_view_key($i < 0 ? 'results' : 'fixtures'), $d);
        $days .= '<a class="s203-bezel-day' . ($i === 0 ? ' s203-bezel-now' : '') . '" href="' . esc_url($url) . '" aria-label="' . esc_attr(($i < 0 ? 'Kết quả ' : 'Lịch ') . mb_strtolower(s203_day_label($d))) . '" transform="translate(' . $x . ' ' . $y . ')"><circle r="23"/><text y="-2">' . s203_weekday($d, true) . '</text><text class="s203-bezel-no" y="15">' . s203_time('d', s203_day_ts($d)) . '</text></a>';
    }
    return '<svg class="s203-look" viewBox="-250 -250 500 500" role="group" aria-label="Mặt đồng hồ ngày bóng đá"><circle class="s203-look-case" r="246"/><circle class="s203-look-bezel" r="239"/>' . $days
        . '<circle class="s203-look-face" r="184"/>' . s203_ticks(172, 180) . s203_hands(96, 150, 166)
        . '<text class="s203-look-all" y="-92">' . $n['all'] . '</text><text class="s203-look-word" y="-72">trận trong ngày</text>'
        . s203_subdial(-92, 12, $n['ft'], $n['all'], 'đã xong', s203_url('results'), 'done') . s203_subdial(92, 12, $n['ns'], $n['all'], 'sắp đá', s203_url('fixtures'), 'next') . s203_subdial(0, 104, $n['live'], $n['all'], 'đang đá', '', 'live') . '</svg>';
}

function s203_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s203-leaf-head"><svg class="s203-mini" viewBox="-60 -60 120 120" aria-hidden="true"><circle class="s203-look-bezel" r="58"/><circle class="s203-look-face" r="46"/>' . s203_ticks(42, 45, 30) . s203_hands(22, 34, 38) . '</svg><div>' . s203_crumbs() . '<h1 class="s203-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s203-leaf-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s203_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s203-grouping-head">' . s203_league_mark($l) . '<h3 class="s203-grouping-name">' . $name . '</h3><span class="s203-grouping-count">' . esc_html($l['country']) . '</span></header>';
}

function s203_side_list(array $events): string
{
    $html = '';
    foreach ($events as $e) {
        $team = fn (array $t) => '<span class="s203-lap-team' . ($t['win'] ? ' s203-double-won' : '') . '">' . s203_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
        $html .= '<li>' . s203_event_open($e, 's203-lap') . '<span class="s203-lap-time">' . esc_html($e['state'] === 'live' ? $e['label'] : s203_time('H:i', $e['ts'])) . '</span><span>' . $team($e['home']) . $team($e['away']) . '</span>' . s203_event_close($e) . '</li>';
    }
    return '<ol class="s203-laps">' . $html . '</ol>';
}
