<?php
defined('ABSPATH') || exit;

const S172_LEAD = array(12, 120, 194, 202, 201, 20, 56, 31, 116, 423);

function s172_event_groups(array $events): array
{
    $groups = array();
    foreach ($events as $e) {
        $key = $e['league']['id'];
        $groups[$key] ??= array('league' => $e['league'], 'items' => array());
        $groups[$key]['items'][] = $e;
    }
    $order = array_flip(S172_LEAD);
    uasort($groups, fn ($a, $b) => array($order[$a['league']['id']] ?? 99, -count($a['items'])) <=> array($order[$b['league']['id']] ?? 99, -count($b['items'])));
    return array_values($groups);
}

function s172_quarters(array $e): array
{
    $rows = array();
    foreach ($e['parts'] as $i => [$a, $b]) {
        if ((int) $a + (int) $b > 0 || $e['state'] === 'live') {
            $rows[] = array((string) ($e['part_names'][$i] ?? $i + 1), (int) $a, (int) $b);
        }
    }
    if (count($rows) === 2 && count($e['parts']) === 4 && $e['state'] === 'ft') {
        $rows[0][0] = 'N1';
        $rows[1][0] = 'N2';
    }
    return $rows;
}

function s172_gap_bars(array $e): string
{
    $rows = s172_quarters($e);
    if (count($rows) < 2) {
        return '';
    }
    $sum = 0;
    $steps = array();
    foreach ($rows as [$name, $a, $b]) {
        $sum += $a - $b;
        $steps[] = array($name, $sum);
    }
    $top = max(array(12, ...array_map(fn ($s) => abs($s[1]), $steps)));
    $slot = 240 / count($steps);
    $html = '<line class="s172-gap-zero" x1="0" x2="240" y1="34" y2="34"/>';
    foreach ($steps as $i => [$name, $gap]) {
        $h = max(2, round(22 * abs($gap) / $top, 1));
        $x = round($i * $slot + 4, 1);
        $html .= '<rect class="' . ($gap >= 0 ? 's172-gap-home' : 's172-gap-away') . '" x="' . $x . '" y="' . ($gap >= 0 ? 34 - $h : 34) . '" width="' . round($slot - 8, 1) . '" height="' . $h . '"/>'
            . '<text class="s172-gap-text" x="' . round($x + $slot / 2 - 4, 1) . '" y="' . ($gap >= 0 ? 48 : 28) . '">' . ($gap > 0 ? '+' : '') . $gap . '</text>';
    }
    return '<svg class="s172-gap-bars" viewBox="0 0 240 68" role="img" aria-label="' . esc_attr('Cách biệt của ' . $e['home']['name'] . ' sau từng hiệp: ' . implode(', ', array_map(fn ($s) => $s[0] . ' ' . $s[1], $steps))) . '">' . $html . '</svg>';
}

function s172_panel_rows(array $e): string
{
    $quarters = s172_quarters($e);
    $html = '';
    if ($quarters) {
        $html .= '<span class="s172-slab-row s172-slab-names"><span></span>' . implode('', array_map(fn ($q) => '<i>' . esc_html($q[0]) . '</i>', $quarters)) . '<i>T</i></span>';
    }
    foreach (array('home' => 1, 'away' => 2) as $side => $at) {
        $t = $e[$side];
        $html .= '<span class="s172-slab-row' . ($t['win'] ? ' s172-slab-won' : '') . '"><span class="s172-slab-team"><em class="s172-slab-lamp s172-slab-' . $side . '"></em><span>' . esc_html($t['name']) . '</span></span>'
            . implode('', array_map(fn ($q) => '<i>' . $q[$at] . '</i>', $quarters))
            . '<b>' . ($t['score'] === '' ? '' : esc_html((string) $t['score'])) . '</b></span>';
    }
    return $html;
}

function s172_ui_event(array $e): string
{
    $when = $e['state'] === 'ns' ? s172_time('H:i', $e['ts']) : $e['label'];
    return s172_event_open($e, 's172-slab' . ($e['parts'] ? ' s172-slab-full' : ''))
        . '<span class="s172-slab-head"><b>' . esc_html($when) . '</b><span>' . esc_html(s172_time('d/m', $e['ts'])) . '</span></span>'
        . s172_panel_rows($e) . s172_gap_bars($e)
        . s172_event_close($e);
}

function s172_mini_game(array $e): string
{
    return s172_event_open($e, 's172-mini-game')
        . '<span>' . esc_html($e['home']['name']) . '<b>' . esc_html((string) $e['home']['score']) . '</b></span><span>' . esc_html($e['away']['name']) . '<b>' . esc_html((string) $e['away']['score']) . '</b></span>'
        . '<small>' . esc_html($e['state'] === 'ns' ? s172_time('H:i, d/m', $e['ts']) : $e['label']) . '</small>'
        . s172_event_close($e);
}

function s172_front_game(array $e, string $why): string
{
    $side = fn (array $t, string $key) => '<div class="s172-front-side s172-front-' . $key . ($t['win'] ? ' s172-front-won' : '') . '"><b>' . ($t['score'] === '' ? esc_html(s172_initials($t['name'])) : esc_html((string) $t['score'])) . '</b><span>' . esc_html($t['name']) . '</span></div>';
    $mid = '<div class="s172-front-mid"><strong>' . esc_html($e['state'] === 'ns' ? s172_time('H:i', $e['ts']) : $e['label']) . '</strong><small>' . esc_html(s172_time('d/m', $e['ts'])) . '</small></div>';
    $cells = '';
    foreach (s172_quarters($e) as [$name, $a, $b]) {
        $cells .= '<li><i>' . esc_html($name) . '</i><b>' . $a . '</b><b>' . $b . '</b></li>';
    }
    return '<div class="s172-front-game"' . s172_event_attrs($e) . '>' . $side($e['home'], 'home') . $mid . $side($e['away'], 'away') . '</div>' . ($cells !== '' ? '<ol class="s172-front-quarters">' . $cells . '</ol>' : '') . '<p class="s172-front-why">' . esc_html($why) . '</p>';
}

function s172_tipoffs(array $events): string
{
    $slots = array();
    foreach ($events as $e) {
        $slots[$e['ts']][] = $e;
    }
    ksort($slots);
    $html = '';
    foreach ($slots as $ts => $items) {
        $games = '';
        foreach ($items as $e) {
            $games .= s172_event_open($e, 's172-slot-game') . '<b>' . esc_html($e['home']['name']) . '</b><span>' . esc_html($e['away']['name']) . '</span>' . s172_event_close($e);
        }
        $html .= '<li class="s172-slot"><p class="s172-slot-time"><b>' . esc_html(s172_time('H:i', $ts)) . '</b><span>' . esc_html(s172_weekday(s172_time('Y-m-d', $ts)) . ', ' . s172_time('d/m', $ts)) . '</span></p><div class="s172-slot-games">' . $games . '</div></li>';
    }
    return $html === '' ? '' : '<ol class="s172-slots">' . $html . '</ol>';
}

function s172_ui_post(array $p): string
{
    return '<article class="s172-belt"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s172_time('c', $p['ts'])) . '"><b>' . esc_html(s172_time('d', $p['ts'])) . '</b>' . esc_html(s172_time('m.Y', $p['ts'])) . '</time><span class="s172-belt-say"><h3>' . esc_html($p['title']) . '</h3><span>' . esc_html($p['cat']) . '</span></span></a></article>';
}

function s172_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s172-folio-head s172-sign"><div class="s172-sign-face">' . s172_crumbs() . '<h1 class="s172-folio-title">' . esc_html($title) . '</h1></div>' . ($lead !== '' || $side !== '' ? '<div class="s172-sign-under">' . ($lead !== '' ? '<p class="s172-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' : '') . '</header>';
}

function s172_period(int $n, string $title, string $body, string $url, string $label, string $class = ''): string
{
    return $body === '' ? '' : '<section class="s172-period"><header class="s172-period-head"><span class="s172-period-no" aria-hidden="true">' . $n . '</span><h2>' . esc_html($title) . '</h2><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></header><div class="s172-period-body' . $class . '">' . $body . '</div></section>';
}

function s172_groups(array $events, int $max = 0): string
{
    $html = '';
    foreach (s172_event_groups($events) as $i => $group) {
        if ($max && $i >= $max) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $list = '<div class="s172-cluster-list">' . implode('', array_map('s172_ui_event', $group['items'])) . '</div>';
        $html .= $i < 6
            ? '<section class="s172-cluster" data-group>' . s172_group_head($group) . $list . '</section>'
            : '<details class="s172-fold" data-group><summary><b>' . esc_html($group['league']['name']) . '</b><span>' . esc_html($group['league']['country']) . '</span><i>' . count($group['items']) . ' trận</i></summary>' . $list . '</details>';
    }
    return $html;
}
