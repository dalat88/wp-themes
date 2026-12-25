<?php
defined('ABSPATH') || exit;

function s275_warm_home(): void
{
    $paths = array_map(fn ($kind) => "football/video/$kind.json", array('live', 'news', 'playlists'));
    foreach (s275_club_leagues() as [$league]) {
        $paths[] = "football/standings/$league.json";
    }
    S275_Feed::many($paths);
}

function s275_guest(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s275_bloom(int $petals, int $leaves, string $kind): string
{
    $crown = $green = '';
    for ($i = 0; $i < min(9, $petals); $i++) {
        $crown .= '<ellipse class="s275-bloom-petal" cx="60" cy="29" rx="' . ($petals > 5 ? 9 : 12) . '" ry="18" transform="rotate(' . round(360 * $i / $petals, 1) . ' 60 50)"/>';
    }
    for ($i = 0; $i < min(6, $leaves); $i++) {
        $y = 122 - $i * 9;
        $green .= $i % 2 ? '<path d="M60 ' . $y . 'c4-14 16-20 30-20-2 14-12 22-30 20z"/>' : '<path d="M60 ' . $y . 'c-4-14-16-20-30-20 2 14 12 22 30 20z"/>';
    }
    $head = $petals ? $crown . '<circle class="s275-bloom-heart" cx="60" cy="50" r="8"/>' : '<path class="s275-bloom-bud" d="M60 64c-13-8-11-25 0-34 11 9 13 26 0 34z"/>';
    return '<svg class="s275-bloom s275-bloom-' . $kind . '" viewBox="0 0 120 160" aria-hidden="true"><path class="s275-bloom-stem" d="M60 52v78"/><g class="s275-bloom-leaf">' . $green . '</g>' . $head . '<path class="s275-bloom-pot" d="M40 130h40l-5 28H45z"/></svg>';
}

function s275_ui_event(array $e): string
{
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $name = fn (array $t) => '<span class="s275-pane-team' . ($t['win'] ? ' s275-pane-won' : '') . '">' . s275_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span>' . ($open ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    return s275_event_open($e, 's275-pane')
        . '<span class="s275-pane-top"><b>' . ($open && $e['state'] === 'ns' ? s275_time('H:i', $e['ts']) : esc_html($e['state'] === 'ft' ? s275_time('d/m', $e['ts']) : $e['label'])) . '</b><span>' . esc_html(s275_weekday(s275_time('Y-m-d', $e['ts']), true) . ($e['state'] === 'ft' ? '' : ' ' . s275_time('d/m', $e['ts']))) . '</span></span>'
        . $name($e['home']) . $name($e['away'])
        . '<small>' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s275_small_first($e['round']) : '')) . '</small>'
        . s275_event_close($e);
}

function s275_ui_post(array $p): string
{
    return '<article class="s275-packet"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s275_time('c', $p['ts'])) . '">' . esc_html(s275_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s275_gable(): string
{
    return '<svg class="s275-gable" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true"><path class="s275-gable-glass" d="M4 120 600 6l596 114z"/><path class="s275-gable-bar" d="M4 120 600 6l596 114M200 120V83M400 120V45M600 120V6M800 120V45M1000 120V83"/></svg>';
}

function s275_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s275-canvas-head">' . s275_crumbs() . '<div class="s275-frame"><h1 class="s275-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s275-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s275_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s275_time('n/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        $html .= '<section class="s275-window" data-group><header><h2>Tháng ' . esc_html((string) $name) . '</h2><p>' . count($items) . ' trận</p></header><div class="s275-window-panes">' . implode('', array_map('s275_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s275_beds(array $set): string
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
        $html .= '<li><ul>' . implode('', array_map(fn ($r) => '<li class="s275-stake"><span><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) $r['name']) . '</span></li>', $row)) . '</ul></li>';
    }
    return '<ol class="s275-beds">' . $html . '</ol>';
}

function s275_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $side = fn (array $t, array $other) => '<div class="s275-vase">' . ($open ? s275_logo($t, 84) : s275_bloom((int) $t['score'], (int) $other['score'], $t['win'] ? 'w' : ($other['win'] ? 'l' : 'd'))) . '<h2>' . ($open ? '' : s275_logo($t, 30)) . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : '<span>' . esc_html($t['name']) . '</span>') . '</h2></div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s275-house s275-is-' . $e['state'] . '">' . s275_gable() . '<div class="s275-house-row">' . $side($e['home'], $e['away']) . '<div class="s275-house-mid"><p>' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><strong>' . esc_html($open ? s275_time('H:i', $e['ts']) : $e['home']['score'] . ' - ' . $e['away']['score']) . '</strong><p>' . esc_html($e['state'] === 'ns' ? s275_day_label(s275_time('Y-m-d', $e['ts'])) : $e['label'] . ', ' . s275_time('d/m/Y', $e['ts'])) . '</p></div>' . $side($e['away'], $e['home']) . '</div>' . ($meta ? '<p class="s275-house-sill">' . esc_html(implode(', ', $meta)) . '</p>' : '') . '</div>';
}
