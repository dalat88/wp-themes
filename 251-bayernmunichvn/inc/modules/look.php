<?php
defined('ABSPATH') || exit;

function s278_visitor(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s278_mugs(int $count, bool $own = true): string
{
    return '<span class="s278-mugs' . ($own ? '' : ' s278-mugs-dry') . '" aria-hidden="true">' . str_repeat('<i></i>', min(12, $count)) . '</span>';
}

function s278_tally(int $count): string
{
    $html = '';
    for ($i = 0; $i < intdiv($count, 5); $i++) {
        $html .= '<svg viewBox="0 0 46 40" aria-hidden="true"><path d="M8 4 7 36M17 5l-1 31M26 4v32M35 5l1 31M2 30 44 10"/></svg>';
    }
    if ($count % 5) {
        $html .= '<svg viewBox="0 0 46 40" aria-hidden="true"><path d="' . implode('', array_slice(array('M8 4 7 36', 'M17 5l-1 31', 'M26 4v32', 'M35 5l1 31'), 0, $count % 5)) . '"/></svg>';
    }
    return '<span class="s278-tally">' . $html . '</span>';
}

function s278_stein(int $goals, int $most): string
{
    $top = max(1, $most);
    $step = 150 / $top;
    $lines = '';
    for ($i = 1; $i < $goals; $i++) {
        $y = round(186 - $i * $step, 1);
        $lines .= "M22 {$y}h86";
    }
    $level = round(186 - $goals * $step, 1);
    return '<svg class="s278-stein" viewBox="0 0 160 200" aria-hidden="true"><path class="s278-stein-grip" d="M110 62h18a18 18 0 0 1 18 18v54a18 18 0 0 1-18 18h-18"/><path class="s278-stein-glass" d="M18 14h94v178H18z"/><path class="s278-stein-beer" d="M22 ' . $level . 'h86V188H22z"/><path class="s278-stein-line" d="' . $lines . 'M22 188"/><path class="s278-stein-foam" d="M20 ' . $level . 'c0-16 16-18 22-10 6-14 26-14 32-1 8-10 36-8 36 9-8 10-20 8-26 3-10 9-24 9-32 1-10 8-28 8-32-2z"/></svg>';
}

function s278_mats(array $set): string
{
    $rows = array();
    foreach ($set['xi'] as $r) {
        [$line, $spot] = array_map('intval', explode(':', ($r['grid'] ?? '') ?: (array('G' => '1:1', 'D' => '2:1', 'F' => '4:1')[$r['pos'] ?? ''] ?? '3:1')));
        $rows[$line][$spot * 20 + count($rows[$line] ?? array())] = $r;
    }
    ksort($rows);
    $html = '';
    foreach ($rows as $row) {
        krsort($row);
        $html .= '<li><ul>' . implode('', array_map(fn ($r) => '<li class="s278-mat"><b>' . esc_html((string) ($r['num'] ?? '')) . '</b><span>' . esc_html((string) $r['name']) . '</span></li>', $row)) . '</ul></li>';
    }
    return '<ol class="s278-mats">' . $html . '</ol>';
}

function s278_ui_event(array $e): string
{
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $name = fn (array $t, bool $own) => '<span class="s278-bench-team' . ($t['win'] ? ' s278-bench-won' : '') . '">' . s278_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span>' . ($open ? '' : s278_mugs((int) $t['score'], $own) . '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    return s278_event_open($e, 's278-bench')
        . '<span class="s278-bench-when"><b>' . esc_html($e['state'] === 'ns' ? s278_time('H:i', $e['ts']) : ($e['state'] === 'ft' ? s278_time('d/m', $e['ts']) : $e['label'])) . '</b><small>' . esc_html(s278_weekday(s278_time('Y-m-d', $e['ts']), true) . ($e['state'] === 'ft' ? '' : ' ' . s278_time('d/m', $e['ts']))) . '</small></span>'
        . '<span class="s278-bench-top">' . $name($e['home'], ($e['side'] ?? '') !== 'away') . $name($e['away'], ($e['side'] ?? '') !== 'home') . '<small>' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s278_small_first($e['round']) : '')) . '</small></span>'
        . s278_event_close($e);
}

function s278_ui_post(array $p): string
{
    return '<article class="s278-receipt"><time datetime="' . esc_attr(s278_time('c', $p['ts'])) . '">' . esc_html(s278_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s278_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s278-sheetpage-head">' . s278_crumbs() . '<div class="s278-sign"><h1 class="s278-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s278-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s278_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s278_time('n/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        $html .= '<section class="s278-round" data-group><h2>Tháng ' . esc_html((string) $name) . s278_tally(count($items)) . '<small>' . count($items) . ' trận</small></h2><div class="s278-round-benches">' . implode('', array_map('s278_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s278_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $side = fn (array $t) => '<div class="s278-feast-side">' . s278_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($open ? '' : s278_mugs((int) $t['score'])) . '</div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s278-is-' . $e['state'] . '"><div class="s278-feast-row">' . $side($e['home']) . '<div class="s278-feast-sign"><small>' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</small><strong>' . esc_html($open ? s278_time('H:i', $e['ts']) : $e['home']['score'] . ' - ' . $e['away']['score']) . '</strong><small>' . esc_html($e['state'] === 'ns' ? s278_day_label(s278_time('Y-m-d', $e['ts'])) : $e['label'] . ', ' . s278_time('d/m/Y', $e['ts'])) . '</small></div>' . $side($e['away']) . '</div><div class="s278-timber" aria-hidden="true"></div>' . ($meta ? '<p class="s278-feast-meta">' . esc_html(implode(', ', $meta)) . '</p>' : '') . '</div>';
}
