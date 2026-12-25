<?php
defined('ABSPATH') || exit;

function s272_rival(array $e): array
{
    return $e[$e['side'] === 'home' ? 'away' : 'home'];
}

function s272_ui_event(array $e): string
{
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $name = fn (array $t, string $side) => '<span class="s272-verse-' . $side . ($t['win'] ? ' s272-verse-won' : '') . '">' . s272_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    $mid = $open ? ($e['state'] === 'ns' ? s272_time('H:i', $e['ts']) : $e['label']) : $e['home']['score'] . ' : ' . $e['away']['score'];
    return s272_event_open($e, 's272-verse')
        . '<span class="s272-verse-day">' . esc_html(s272_weekday(s272_time('Y-m-d', $e['ts']), true) . ' ' . s272_time('d/m', $e['ts'])) . ($e['state'] === 'live' ? ' <em>' . esc_html($e['label']) . '</em>' : '') . '</span>'
        . $name($e['home'], 'home') . '<b class="s272-verse-mid">' . esc_html($mid) . '</b>' . $name($e['away'], 'away')
        . '<span class="s272-verse-cup">' . esc_html($e['league']['name']) . ($e['round'] !== '' ? ' <br>' . esc_html($e['round']) : '') . '</span>'
        . s272_event_close($e);
}

function s272_ui_post(array $p): string
{
    return '<article class="s272-hymn"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s272_time('c', $p['ts'])) . '">' . esc_html(s272_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s272_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s272-document-head"><h1 class="s272-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s272-document-lead">' . esc_html($lead) . '</p>' : '') . $side . s272_crumbs() . '</header>';
}

function s272_club_months(array $events): string
{
    $months = array();
    foreach ($events as $e) {
        $months[s272_time('n/Y', $e['ts'])][] = $e;
    }
    $html = '';
    foreach ($months as $name => $items) {
        $html .= '<section class="s272-plank" data-group><h2 class="s272-plank-name">Tháng ' . esc_html((string) $name) . ' <small>' . count($items) . ' trận</small></h2>' . implode('', array_map('s272_ui_event', $items)) . '</section>';
    }
    return $html;
}

function s272_note_head(string $kind): string
{
    $face = '<ellipse cx="15" cy="60" rx="10" ry="7.500" transform="rotate(-20 15 60)"/>';
    return '<svg class="s272-tone s272-tone-' . $kind . '" width="40" height="70" viewBox="0 0 40 70" aria-hidden="true">' . ($kind === 'rest' ? '<path d="M12 36l9 9-7 8 8 9c-7-3-11 0-6 6-9-3-9-12 1-11l-7-8 7-7z"/>' : $face . '<path d="M24.500 57V14"/>' . ($kind === 'w' ? '<path d="M24.500 14c2 9 12 9 10 21"/>' : '')) . '</svg>';
}

function s272_staff(array $events): string
{
    $html = $month = '';
    foreach ($events as $e) {
        $foe = s272_rival($e);
        $done = $e['state'] === 'ft';
        $gap = $done ? (int) $e[$e['side']]['score'] - (int) $foe['score'] : 0;
        $kind = $done ? strtolower(s272_club_mark($e)) : 'rest';
        $now = s272_time('n', $e['ts']);
        $html .= '<li class="s272-beatbox' . ($now !== $month ? ' s272-beatbox-first' : '') . '">' . ($now !== $month ? '<span class="s272-beatbox-month">Tháng ' . $now . '</span>' : '') . s272_event_open($e, 's272-beatbox-link')
            . '<span class="s272-strokes s272-tone-at' . max(-4, min(4, $gap)) . '">' . s272_note_head($kind) . '</span><b>' . esc_html($done ? $e[$e['side']]['score'] . '-' . $foe['score'] : ($e['state'] === 'ns' ? s272_time('H:i', $e['ts']) : ($e['state'] === 'live' ? $e['label'] : 'Chờ tỷ số'))) . '</b><span class="s272-beatbox-foe">' . esc_html($foe['name']) . '</span><small>' . s272_time('d/m', $e['ts']) . ($e['side'] === 'home' ? ', nhà' : ', khách') . '</small>'
            . s272_event_close($e) . '</li>';
        $month = $now;
    }
    return '<ol class="s272-staff">' . $html . '</ol>';
}

function s272_choir(array $set): string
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
        $row = array_values($row);
        $mid = (count($row) - 1) / 2;
        $html .= '<li><ul>';
        foreach ($row as $i => $r) {
            $html .= '<li class="s272-singer s272-singer-' . (int) round(abs($i - $mid)) . '"><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html((string) $r['name']) . '</span></li>';
        }
        $html .= '</ul></li>';
    }
    return '<ol class="s272-choir">' . $html . '</ol>';
}

function s272_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    $side = fn (array $t) => '<div class="s272-pair-side">' . s272_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s272-pair s272-is-' . $e['state'] . '">' . $side($e['home']) . '<div class="s272-pair-mid">' . ($open ? '<b class="s272-pair-time">' . s272_time('H:i', $e['ts']) . '</b>' : '<b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b>') . '</div>' . $side($e['away']) . '<p class="s272-pair-meta"><strong>' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . ', ' . esc_html($e['state'] === 'ns' ? s272_day_label(s272_time('Y-m-d', $e['ts'])) : $e['label'] . ', ' . s272_time('d/m/Y', $e['ts'])) . '</strong><br>' . esc_html(implode(', ', $meta)) . '</p></div>';
}
