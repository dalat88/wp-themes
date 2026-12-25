<?php
defined('ABSPATH') || exit;

function s279_facing(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s279_rack(array $set): string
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
        $html .= '<li><ul>' . implode('', array_map(fn ($r) => '<li class="s279-garment"><b>' . esc_html((string) ($r['num'] ?? '')) . '</b><span>' . esc_html((string) $r['name']) . '</span></li>', $row)) . '</ul></li>';
    }
    return '<ol class="s279-rack">' . $html . '</ol>';
}

function s279_ui_event(array $e): string
{
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $name = fn (array $t) => '<span class="s279-plate-team' . ($t['win'] ? ' s279-plate-won' : '') . '">' . s279_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s279_event_open($e, 's279-plate')
        . '<span class="s279-plate-day">' . esc_html(s279_weekday(s279_time('Y-m-d', $e['ts']), true) . ', ' . s279_time('d/m', $e['ts'])) . ($e['state'] === 'live' ? ' <em>' . esc_html($e['label']) . '</em>' : '') . '</span>'
        . '<b class="s279-plate-figure">' . esc_html($open ? ($e['state'] === 'ns' ? s279_time('H:i', $e['ts']) : $e['label']) : $e['home']['score'] . ':' . $e['away']['score']) . '</b>'
        . $name($e['home']) . $name($e['away'])
        . '<small>' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s279_small_first($e['round']) : '')) . '</small>'
        . s279_event_close($e);
}

function s279_ui_post(array $p): string
{
    return '<article class="s279-column"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s279_time('c', $p['ts'])) . '">' . esc_html(s279_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s279_beam_light(): string
{
    return '<svg class="s279-cone" viewBox="0 0 1000 400" preserveAspectRatio="none" aria-hidden="true"><path class="s279-cone-a" d="M470 0h60l330 400H140z"/><path class="s279-cone-b" d="M488 0h24l170 400H318z"/></svg>';
}

function s279_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s279-canvas-head">' . s279_beam_light() . s279_crumbs() . '<h1 class="s279-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s279-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s279_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s279_time('n/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        $html .= '<section class="s279-lookbook" data-group><header><h2>Tháng ' . esc_html((string) $name) . '</h2><p>' . count($items) . ' trận</p></header><div class="s279-lookbook-plates">' . implode('', array_map('s279_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s279_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $side = fn (array $t) => '<div class="s279-duet-team">' . ($open ? '' : '<strong>' . esc_html((string) $t['score']) . '</strong>') . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s279-duet s279-is-' . $e['state'] . '">' . $side($e['home']) . '<div class="s279-duet-walk">' . s279_logo($e['home'], 64) . s279_logo($e['away'], 64) . '<p><b>' . esc_html($e['state'] === 'ns' ? s279_time('H:i', $e['ts']) : $e['label']) . '</b>' . esc_html(s279_time('d/m/Y', $e['ts'])) . '</p></div>' . $side($e['away']) . '<p class="s279-duet-meta">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . esc_html($meta ? ', ' . s279_small_first(implode(', ', $meta)) : '') . '</p></div>';
}
