<?php
defined('ABSPATH') || exit;

function s273_visitor(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s273_flaps(array $e): string
{
    if ($e['home']['score'] === '' || $e['away']['score'] === '') {
        return '<span class="s273-flaps s273-flaps-time">' . esc_html($e['state'] === 'ns' ? s273_time('H:i', $e['ts']) : $e['label']) . '</span>';
    }
    return '<span class="s273-flaps"><b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b></span>';
}

function s273_ui_event(array $e): string
{
    $name = fn (array $t) => '<span class="s273-train-team' . ($t['win'] ? ' s273-train-won' : '') . '">' . s273_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s273_event_open($e, 's273-train')
        . '<span class="s273-train-day"><b>' . s273_time('d/m', $e['ts']) . '</b>' . esc_html(s273_weekday(s273_time('Y-m-d', $e['ts']), true)) . '</span>'
        . s273_flaps($e)
        . '<span class="s273-train-teams">' . $name($e['home']) . $name($e['away']) . '</span>'
        . '<span class="s273-train-line"><b>' . esc_html($e['league']['name']) . '</b>' . esc_html($e['round']) . ($e['state'] === 'live' ? '<em>' . esc_html($e['label']) . '</em>' : '') . '</span>'
        . s273_event_close($e);
}

function s273_ui_post(array $p): string
{
    return '<article class="s273-slip"><p><time datetime="' . esc_attr(s273_time('c', $p['ts'])) . '">' . esc_html(s273_time('d/m', $p['ts'])) . '</time></p><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></div></article>';
}

function s273_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s273-canvas-head">' . s273_crumbs() . '<div class="s273-enamel"><h1 class="s273-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s273-canvas-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s273_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s273_time('m/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        $html .= '<section class="s273-platform" data-group><header><h2>Tháng ' . esc_html((string) $name) . '</h2><p>' . count($items) . ' trận</p></header>' . implode('', array_map('s273_ui_event', $items)) . '</section>';
    }
    return $html;
}

function s273_clock(int $ts): string
{
    $ticks = '';
    for ($i = 0; $i < 60; $i++) {
        $ticks .= '<path d="M100 ' . ($i % 5 ? '13v5' : '13v13') . '" transform="rotate(' . $i * 6 . ' 100 100)"' . ($i % 5 ? '' : ' stroke-width="5"') . '/>';
    }
    $hour = (int) s273_time('G', $ts) % 12 * 30 + (int) s273_time('i', $ts) / 2;
    $min = (int) s273_time('i', $ts) * 6;
    return '<svg class="s273-clock" viewBox="0 0 200 200" role="img" aria-label="' . esc_attr('Đồng hồ chỉ ' . s273_time('H:i', $ts)) . '"><circle class="s273-clock-rim" cx="100" cy="100" r="98"/><circle class="s273-clock-face" cx="100" cy="100" r="90"/><g class="s273-clock-ticks">' . $ticks . '</g><path class="s273-clock-hour" d="M100 112V54" transform="rotate(' . $hour . ' 100 100)"/><path class="s273-clock-min" d="M100 116V28" transform="rotate(' . $min . ' 100 100)"/><circle class="s273-clock-pin" cx="100" cy="100" r="6"/></svg>';
}

function s273_shots(array $events): string
{
    $html = '';
    $top = max(array(3, ...array_map(fn ($e) => max((int) $e[$e['side']]['score'], (int) s273_visitor($e)['score']), $events)));
    foreach ($events as $e) {
        $foe = s273_visitor($e);
        $us = (int) $e[$e['side']]['score'];
        $them = (int) $foe['score'];
        $up = 100 - 190 * $us / $top;
        $low = 100 + 190 * $them / $top;
        $html .= '<li class="s273-shot s273-shot-' . strtolower(s273_club_mark($e)) . '">' . s273_event_open($e, 's273-shot-link')
            . '<svg viewBox="0 0 100 200" preserveAspectRatio="none" aria-hidden="true"><path class="s273-shot-in" d="M0 100Q50 ' . round($low) . ' 100 100z"/><path class="s273-shot-out" d="M0 100Q50 ' . round($up) . ' 100 100z"/><path class="s273-shot-ground" d="M0 100h100"/></svg>'
            . '<b>' . $us . '-' . $them . '</b>' . s273_logo($foe, 28) . '<span class="s273-shot-foe">' . esc_html($foe['name']) . '</span><small>' . s273_time('d/m', $e['ts']) . '</small>'
            . s273_event_close($e) . '</li>';
    }
    return '<ol class="s273-shots">' . $html . '</ol>';
}

function s273_bricks(array $set): string
{
    $rows = array();
    foreach ($set['xi'] as $r) {
        [$line, $spot] = array_map('intval', explode(':', ($r['grid'] ?? '') ?: (array('G' => '1:1', 'D' => '2:1', 'F' => '4:1')[$r['pos'] ?? ''] ?? '3:1')));
        $rows[$line][$spot * 20 + count($rows[$line] ?? array())] = $r;
    }
    krsort($rows);
    $html = '';
    foreach ($rows as $line => $row) {
        ksort($row);
        $html .= '<li' . ($line === 1 ? ' class="s273-bricks-gate"' : '') . '>' . implode('', array_map(fn ($r) => '<span class="s273-brick"><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) $r['name']) . '</span>', $row)) . '</li>';
    }
    return '<ol class="s273-bricks">' . $html . '</ol>';
}

function s273_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s273-tower' . ($t['win'] ? ' s273-tower-won' : '') . '">' . s273_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s273-gatehouse s273-is-' . $e['state'] . '">' . $side($e['home']) . '<div class="s273-gatehouse-mid"><p>' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p>' . s273_flaps($e) . '<p>' . esc_html($e['state'] === 'ns' ? s273_day_label(s273_time('Y-m-d', $e['ts'])) : $e['label'] . ', ' . s273_time('d/m/Y', $e['ts'])) . '</p></div>' . $side($e['away']) . ($meta ? '<p class="s273-gatehouse-meta">' . esc_html(implode(' · ', $meta)) . '</p>' : '') . '</div>';
}
