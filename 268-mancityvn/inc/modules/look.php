<?php
defined('ABSPATH') || exit;

function s274_bank(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s274_ui_event(array $e): string
{
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $name = fn (array $t) => '<span class="s274-lock-team' . ($t['win'] ? ' s274-lock-won' : '') . '">' . s274_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s274_event_open($e, 's274-lock')
        . '<span class="s274-lock-day">' . s274_time('d/m', $e['ts']) . '</span>'
        . '<span class="s274-lock-pair">' . $name($e['home']) . '<b>' . esc_html($open ? ($e['state'] === 'ns' ? s274_time('H:i', $e['ts']) : $e['label']) : $e['home']['score'] . '-' . $e['away']['score']) . '</b>' . $name($e['away']) . '</span>'
        . '<span class="s274-lock-cup">' . esc_html(s274_weekday(s274_time('Y-m-d', $e['ts'])) . ', ' . $e['league']['name'] . ($e['round'] !== '' ? ', ' . s274_small_first($e['round']) : '')) . ($e['state'] === 'live' ? ' <em>' . esc_html($e['label']) . '</em>' : '') . '</span>'
        . s274_event_close($e);
}

function s274_ui_post(array $p): string
{
    return '<article class="s274-buoy"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s274_time('c', $p['ts'])) . '">' . esc_html(s274_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s274_ripple(string $class): string
{
    $rings = '';
    foreach (array(60, 120, 190, 270, 360, 460) as $r) {
        $rings .= '<circle cx="600" cy="0" r="' . $r . '"/>';
    }
    return '<svg class="' . esc_attr($class) . '" viewBox="0 0 600 400" preserveAspectRatio="xMaxYMin slice" aria-hidden="true">' . $rings . '</svg>';
}

function s274_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s274-canvas-head">' . s274_ripple('s274-ripple') . '<div>' . s274_crumbs() . '<h1 class="s274-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s274-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s274_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s274_time('n/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        $html .= '<section class="s274-reach" data-group><h2>Tháng ' . esc_html((string) $name) . '<small>' . count($items) . ' trận</small></h2>' . implode('', array_map('s274_ui_event', $items)) . '</section>';
    }
    return $html;
}

function s274_canal(array $events): string
{
    $html = '';
    $path = 'M50 -1';
    $from = 50;
    $n = count($events);
    foreach ($events as $i => $e) {
        $foe = s274_bank($e);
        $done = $e['state'] === 'ft';
        $to = $i === $n - 1 ? 50 : ($i % 2 ? 61 : 39);
        $path .= 'C' . $from . ' ' . ($i * 100 + 50) . ' ' . $to . ' ' . ($i * 100 + 50) . ' ' . $to . ' ' . ($i * 100 + 100);
        $from = $to;
        $html .= '<li class="s274-canal-row' . ($i % 2 ? ' s274-canal-flip' : '') . '">' . s274_event_open($e, 's274-canal-link')
            . '<span class="s274-canal-foe">' . s274_logo($foe, 40) . '<strong>' . esc_html($foe['name']) . '</strong></span>'
            . '<b class="s274-bridge s274-bridge-' . ($done ? strtolower(s274_club_mark($e)) : 'wait') . '">' . ($done ? esc_html($e[$e['side']]['score'] . '-' . $foe['score']) : 'Chờ') . '</b>'
            . '<span class="s274-canal-when">' . s274_time('d/m', $e['ts']) . ($e['side'] === 'home' ? ', sân nhà' : ', sân khách') . '<small>' . esc_html($e['league']['name']) . '</small></span>'
            . s274_event_close($e) . '</li>';
    }
    return '<div class="s274-canal"><svg viewBox="0 0 100 ' . $n * 100 . '" preserveAspectRatio="none" aria-hidden="true"><path class="s274-canal-edge" d="' . $path . '"/><path class="s274-canal-water" d="' . $path . '"/></svg><ol>' . $html . '</ol></div>';
}

function s274_harbour(array $set): string
{
    $rows = array();
    foreach ($set['xi'] as $r) {
        [$line, $spot] = array_map('intval', explode(':', ($r['grid'] ?? '') ?: (array('G' => '1:1', 'D' => '2:1', 'F' => '4:1')[$r['pos'] ?? ''] ?? '3:1')));
        $rows[$line][$spot * 20 + count($rows[$line] ?? array())] = $r;
    }
    ksort($rows);
    $html = '';
    foreach ($rows as $row) {
        ksort($row);
        $html .= '<li><ul>' . implode('', array_map(fn ($r) => '<li class="s274-berth"><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html((string) $r['name']) . '</span></li>', $row)) . '</ul></li>';
    }
    return '<ol class="s274-harbour">' . $html . '</ol>';
}

function s274_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $side = fn (array $t) => '<div class="s274-cross-bank">' . s274_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s274-cross s274-is-' . $e['state'] . '"><svg class="s274-cross-river" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="M44 -1C40 30 60 60 54 101"/></svg>' . $side($e['home']) . '<strong class="s274-cross-score">' . esc_html($open ? s274_time('H:i', $e['ts']) : $e['home']['score'] . '-' . $e['away']['score']) . '</strong>' . $side($e['away']) . '<p class="s274-cross-meta"><b>' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . ', ' . esc_html($e['state'] === 'ns' ? s274_day_label(s274_time('Y-m-d', $e['ts'])) : $e['label'] . ' ' . s274_time('d/m/Y', $e['ts'])) . '</b> ' . esc_html(implode(', ', $meta)) . '</p></div>';
}
