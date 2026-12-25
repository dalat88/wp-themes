<?php
defined('ABSPATH') || exit;

function s119_ui_event(array $e): string
{
    $score = s119_event_score($e);
    $open = $score === '–';
    $note = s119_when($e);
    $name = fn (array $t) => '<span' . ($t['win'] ? ' class="s119-pair-won"' : '') . '>' . esc_html($t['name']) . '</span>';
    return s119_event_open($e, 's119-pair')
        . '<span class="s119-pair-shapes"><span class="s119-pair-disc">' . s119_logo($e['home'], 56) . '</span><span class="s119-pair-box">' . s119_logo($e['away'], 56) . '</span></span>'
        . '<span class="s119-pair-time"><b>' . esc_html($open ? s119_time('H:i', $e['ts']) : str_replace(' ', '', $score)) . '</b><small>' . esc_html($note) . '</small></span>'
        . '<span class="s119-pair-names">' . $name($e['home']) . $name($e['away']) . '</span>'
        . s119_event_close($e);
}

function s119_ui_post(array $p): string
{
    return '<article class="s119-block s119-block-' . ($p['id'] % 4) . '"><a href="' . esc_url($p['url']) . '"><i aria-hidden="true"></i><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '<time datetime="' . esc_attr(s119_time('c', $p['ts'])) . '">' . esc_html(s119_time('d.m.Y', $p['ts'])) . '</time></p></a></article>';
}

function s119_lap_url(string $round): string
{
    return s119_view_link(s119_view_key('rounds', array('league' => 78)), s119_slug($round));
}

function s119_laps(array $rounds, string $now): string
{
    $set = array();
    foreach (array_keys($rounds) as $name) {
        $set[(int) preg_replace('/\D+/', '', (string) $name)] = (string) $name;
    }
    ksort($set);
    $at = (int) preg_replace('/\D+/', '', $now);
    $html = '';
    foreach ($set as $n => $name) {
        $html .= '<li><a class="s119-lap-' . ($n < $at ? 'past' : ($n === $at ? 'now' : 'next')) . '" href="' . esc_url(s119_lap_url($name)) . '"' . ($name === $now ? ' aria-current="true"' : '') . ' aria-label="' . esc_attr($name) . '">' . ($n ?: esc_html($name)) . '</a></li>';
    }
    return $html === '' ? '' : '<ol class="s119-laps">' . $html . '</ol>';
}

function s119_field(array $items): string
{
    $html = '';
    $turn = 0;
    foreach (s119_event_days($items) as $day => $list) {
        usort($list, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $html .= '<h3 class="s119-sign s119-sign-' . ($turn++ % 3) . (count($list) % 2 ? ' s119-sign-odd' : '') . '"><span>' . esc_html(s119_weekday((string) $day)) . '</span><b>' . esc_html(s119_time('d.m', $list[0]['ts'])) . '</b><small>' . count($list) . ' trận</small></h3>' . implode('', array_map('s119_ui_event', $list));
    }
    return '<div class="s119-input">' . $html . '</div>';
}

function s119_gauge(array $rows): string
{
    $top = max(array(1, ...array_map(fn ($r) => (int) $r['pts'], $rows)));
    $html = '';
    foreach ($rows as $r) {
        $html .= '<li' . ($r['zone'][0] !== '' ? ' class="s119-gauge-' . esc_attr($r['zone'][0]) . '"' : '') . '><span>' . (int) $r['rk'] . '</span>' . s119_who($r['team']) . '<progress max="' . $top . '" value="' . max(0, (int) $r['pts']) . '" aria-label="' . esc_attr($r['team']['name']) . '"></progress><b>' . (int) $r['pts'] . '</b></li>';
    }
    return '<ol class="s119-gauge">' . $html . '</ol>';
}

function s119_when(array $e): string
{
    if ($e['state'] === 'ns') {
        return s119_time('d/m', $e['ts']);
    }
    if ($e['state'] !== 'ft' || s119_time('Y-m-d', $e['ts']) === s119_day()) {
        return $e['label'];
    }
    return s119_time(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
}
