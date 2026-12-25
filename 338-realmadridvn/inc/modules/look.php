<?php
defined('ABSPATH') || exit;

function s276_rival(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s276_temple(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s276_time('n/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach (array_slice($months, -6, null, true) as $name => $items) {
        $drums = '';
        foreach ($items as $e) {
            $foe = s276_rival($e);
            $wait = $e['state'] !== 'ft';
            $drums = s276_event_open($e, 's276-drum s276-drum-' . ($wait ? 'q' : strtolower(s276_club_mark($e)))) . s276_logo($foe, 24) . '<b>' . ($wait ? 'Chờ' : esc_html($e[$e['side']]['score'] . ' - ' . $foe['score'])) . '</b><span>' . esc_html($foe['name']) . '</span>' . s276_event_close($e) . $drums;
        }
        $html .= '<li><div class="s276-capital" aria-hidden="true"></div>' . $drums . '<div class="s276-bottomline-stone"><h3>Tháng ' . esc_html(strtok((string) $name, '/')) . '</h3><small>' . count($items) . ' trận</small></div></li>';
    }
    return '<ol class="s276-colonnade">' . $html . '</ol>';
}

function s276_statues(array $set): string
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
        $html .= '<li><ul>' . implode('', array_map(fn ($r) => '<li class="s276-statue"><b>' . esc_html((string) ($r['num'] ?? '')) . '</b><span>' . esc_html((string) $r['name']) . '</span></li>', $row)) . '</ul></li>';
    }
    return '<ol class="s276-statues">' . $html . '</ol>';
}

function s276_ui_event(array $e): string
{
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $name = fn (array $t) => '<span class="s276-inscribe-team' . ($t['win'] ? ' s276-inscribe-won' : '') . '">' . s276_logo($t, 34) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s276_event_open($e, 's276-inscribe')
        . $name($e['home'])
        . '<span class="s276-inscribe-mid"><b>' . esc_html($open ? ($e['state'] === 'ns' ? s276_time('H:i', $e['ts']) : $e['label']) : $e['home']['score'] . ' - ' . $e['away']['score']) . '</b><small>' . esc_html(s276_weekday(s276_time('Y-m-d', $e['ts']), true) . ' ' . s276_time('d/m', $e['ts']) . ($e['state'] === 'live' ? ', ' . $e['label'] : '')) . '</small></span>'
        . $name($e['away'])
        . '<small class="s276-inscribe-cup">' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s276_small_first($e['round']) : '')) . '</small>'
        . s276_event_close($e);
}

function s276_ui_post(array $p): string
{
    return '<article class="s276-glide-note"><time datetime="' . esc_attr(s276_time('c', $p['ts'])) . '">' . esc_html(s276_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s276_pediment(): string
{
    return '<svg class="s276-pediment" viewBox="0 0 1200 150" preserveAspectRatio="none" aria-hidden="true"><path class="s276-pediment-face" d="M0 150 600 4l600 146z"/><path class="s276-pediment-edge" d="M0 148 600 4l600 144M70 148 600 22l530 126"/></svg>';
}

function s276_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s276-folio-head">' . s276_pediment() . '<div class="s276-lintel">' . s276_crumbs() . '<h1 class="s276-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s276-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s276_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s276_time('n/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        $html .= '<section class="s276-hall" data-group><h2><span>Tháng</span> ' . esc_html((string) $name) . '</h2><div>' . implode('', array_map('s276_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s276_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $side = fn (array $t) => '<div class="s276-nave-team">' . s276_logo($t, 96) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s276-nave s276-is-' . $e['state'] . '">' . $side($e['home']) . '<div class="s276-nave-mid"><p>' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><strong>' . esc_html($open ? s276_time('H:i', $e['ts']) : $e['home']['score'] . ' - ' . $e['away']['score']) . '</strong><p>' . esc_html($e['state'] === 'ns' ? s276_day_label(s276_time('Y-m-d', $e['ts'])) : $e['label'] . ', ' . s276_time('d/m/Y', $e['ts'])) . '</p></div>' . $side($e['away']) . ($meta ? '<p class="s276-nave-meta">' . esc_html(implode(', ', $meta)) . '</p>' : '') . '</div>';
}
