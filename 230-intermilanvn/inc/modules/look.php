<?php
defined('ABSPATH') || exit;

function s280_opposite(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s280_barcode(array $events): string
{
    $html = '';
    foreach ($events as $e) {
        $foe = s280_opposite($e);
        $wait = $e['state'] !== 'ft';
        $goals = min(6, (int) $e[$e['side']]['score']);
        $html .= '<li class="s280-large-' . ($wait ? 0 : $goals) . '">' . s280_event_open($e, 's280-rod s280-rod-' . ($wait ? 'q' : strtolower(s280_club_mark($e)))) . '<span>' . esc_html($foe['name']) . '</span><b>' . ($wait ? '?' : esc_html((string) $e[$e['side']]['score']) . '<i>' . esc_html((string) $foe['score']) . '</i>') . '</b><time>' . s280_time('d/m', $e['ts']) . '</time>' . s280_event_close($e) . '</li>';
    }
    return '<ol class="s280-barcode">' . $html . '</ol>';
}

function s280_threads(array $set): string
{
    $rows = $men = array();
    foreach ($set['xi'] as $r) {
        [$line, $spot] = array_map('intval', explode(':', ($r['grid'] ?? '') ?: (array('G' => '1:1', 'D' => '2:1', 'F' => '4:1')[$r['pos'] ?? ''] ?? '3:1')));
        $rows[$line][$spot * 20 + count($rows[$line] ?? array())] = $r;
    }
    ksort($rows);
    $depth = 0;
    foreach ($rows as $row) {
        $depth++;
        krsort($row);
        foreach (array_values($row) as $i => $r) {
            $men[] = array(($i + 0.5) / count($row) + $depth / 1000, $depth, $r);
        }
    }
    usort($men, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($men as [$x, $line, $r]) {
        $words = explode(' ', trim((string) $r['name']));
        $html .= '<li class="s280-thread s280-thread-' . min(6, $line) . '"><b>' . esc_html((string) ($r['num'] ?? '')) . '</b><span>' . esc_html(mb_strlen((string) $r['name']) > 15 ? (string) end($words) : (string) $r['name']) . '</span></li>';
    }
    return '<ol class="s280-threads">' . $html . '</ol>';
}

function s280_ui_event(array $e): string
{
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $name = fn (array $t) => '<span class="s280-slat-team' . ($t['win'] ? ' s280-slat-won' : '') . '">' . s280_logo($t, 42) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s280_event_open($e, 's280-slat')
        . '<span class="s280-slat-day">' . esc_html(s280_weekday(s280_time('Y-m-d', $e['ts']), true) . ' ' . s280_time('d/m', $e['ts'])) . '</span>'
        . $name($e['home'])
        . ($open ? '<span class="s280-slat-hour"><b>' . esc_html($e['state'] === 'ns' ? s280_time('H:i', $e['ts']) : $e['label']) . '</b></span>' : '<span class="s280-slat-goals"><b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b></span>')
        . $name($e['away'])
        . '<small>' . esc_html(($e['state'] === 'live' ? $e['label'] . ', ' : '') . $e['league']['name']) . '</small>'
        . s280_event_close($e);
}

function s280_ui_post(array $p): string
{
    return '<article class="s280-patchwork"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s280_time('c', $p['ts'])) . '">' . esc_html(s280_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s280_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s280-leaf-head"><div class="s280-tagtext">' . s280_crumbs() . '<h1 class="s280-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s280-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s280_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s280_time('n/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        $html .= '<section class="s280-bolt" data-group><h2>Tháng ' . esc_html((string) $name) . '</h2><div class="s280-bolt-strips">' . implode('', array_map('s280_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s280_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $side = fn (array $t) => '<div class="s280-halves-team">' . s280_logo($t, 84) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($open ? '' : '<strong>' . esc_html((string) $t['score']) . '</strong>') . '</div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s280-halves s280-is-' . $e['state'] . '">' . $side($e['home']) . '<div class="s280-halves-seam"><b>' . esc_html($e['state'] === 'ns' ? s280_time('H:i', $e['ts']) : $e['label']) . '</b><span>' . esc_html(s280_time('d/m/Y', $e['ts'])) . '</span></div>' . $side($e['away']) . '<p class="s280-halves-meta">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . esc_html($meta ? ', ' . s280_small_first(implode(', ', $meta)) : '') . '</p></div>';
}
