<?php
defined('ABSPATH') || exit;

function s101_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s101-rowline-team' . ($t['win'] ? ' s101-rowline-won' : '') . '">' . s101_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span></span>';
    $goal = fn (array $t) => '<b>' . ($t['score'] === '' ? '–' : esc_html((string) $t['score'])) . '</b>';
    return s101_event_open($e, 's101-rowline')
        . '<span class="s101-rowline-time"><b>' . esc_html($e['state'] === 'ns' ? s101_time('H:i', $e['ts']) : $e['label']) . '</b>' . ($e['state'] === 'live' ? '<i class="s101-rowline-beat"></i>' : '<small>' . esc_html($e['state'] === 'ns' ? s101_time('d/m', $e['ts']) : $e['note']) . '</small>') . '</span>'
        . '<span class="s101-rowline-teams">' . $side($e['home']) . $side($e['away']) . '</span>'
        . '<span class="s101-rowline-goals">' . $goal($e['home']) . $goal($e['away']) . '</span>'
        . s101_event_close($e);
}

function s101_ui_post(array $p): string
{
    return '<article class="s101-footnote"><a href="' . esc_url($p['url']) . '"><span class="s101-footnote-cat">' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s101_time('c', $p['ts'])) . '">' . esc_html(s101_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s101_pulse(array $events): string
{
    $beats = array_fill(0, 48, 0);
    foreach ($events as $e) {
        $slot = (int) floor(((int) s101_time('G', $e['ts']) * 60 + (int) s101_time('i', $e['ts'])) / 30);
        $beats[$slot]++;
    }
    $top = max(1, max($beats));
    $now = ((int) s101_time('G') * 60 + (int) s101_time('i')) / 1440 * 960;
    $path = 'M0 70';
    foreach ($beats as $i => $n) {
        $x = $i * 20;
        $h = round(58 * $n / $top);
        $path .= $n ? ' L' . ($x + 4) . ' 70 L' . ($x + 8) . ' ' . (70 - $h) . ' L' . ($x + 12) . ' ' . (70 + round($h / 4)) . ' L' . ($x + 16) . ' 70' : ' L' . ($x + 20) . ' 70';
    }
    $ticks = '';
    foreach (range(0, 21, 3) as $h) {
        $ticks .= '<span>' . sprintf('%02d', $h) . 'h</span>';
    }
    return '<svg class="s101-pulse" viewBox="0 0 960 92" preserveAspectRatio="none" role="img" aria-label="Số trận bắt đầu theo từng nửa giờ trong ngày"><path class="s101-pulse-line" d="' . $path . '"/><line class="s101-pulse-now" x1="' . round($now) . '" x2="' . round($now) . '" y1="4" y2="90"/></svg><p class="s101-pulse-hours" aria-hidden="true">' . $ticks . '</p>';
}
