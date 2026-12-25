<?php
defined('ABSPATH') || exit;

function s120_paris_day(int $ts): string
{
    return (string) wp_date('Y-m-d', $ts, new DateTimeZone('Europe/Paris'));
}

function s120_ui_event(array $e): string
{
    $score = s120_event_score($e);
    $side = fn (array $t) => '<span class="s120-bill-side' . ($t['win'] ? ' s120-bill-won' : '') . '">' . s120_logo($t, 44) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s120_event_open($e, 's120-bill')
        . $side($e['home'])
        . '<span class="s120-bill-mid"><b>' . esc_html($score === '–' ? s120_time('H:i', $e['ts']) : $score) . '</b><small>' . esc_html(s120_when($e)) . '</small></span>'
        . $side($e['away'])
        . s120_event_close($e);
}

function s120_ui_post(array $p): string
{
    return '<article class="s120-leaf"><a href="' . esc_url($p['url']) . '"><small>' . esc_html($p['cat']) . '</small><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s120_time('c', $p['ts'])) . '">' . esc_html(s120_time('j', $p['ts']) . ' tháng ' . s120_time('n', $p['ts'])) . '</time></a></article>';
}

function s120_bill_url(string $round): string
{
    return s120_view_link(s120_view_key('rounds', array('league' => 61)), s120_slug($round));
}

function s120_fans(array $rounds, string $now): string
{
    $set = array();
    foreach (array_keys($rounds) as $name) {
        $set[(int) preg_replace('/\D+/', '', (string) $name)] = (string) $name;
    }
    ksort($set);
    $html = '';
    foreach ($set as $n => $name) {
        $html .= '<li><a href="' . esc_url(s120_bill_url($name)) . '"' . ($name === $now ? ' aria-current="true"' : '') . ' aria-label="' . esc_attr($name) . '">' . ($n ?: esc_html($name)) . '</a></li>';
    }
    return $html === '' ? '' : '<ol class="s120-fans">' . $html . '</ol>';
}

function s120_panels(array $items): string
{
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $days = array();
    foreach ($items as $e) {
        $days[s120_paris_day($e['ts'])][] = $e;
    }
    $html = '';
    $turn = 0;
    foreach ($days as $day => $list) {
        $solo = count($list) === 1 && $list[0]['venue'] !== '';
        $html .= '<section class="s120-tray s120-tray-' . ($turn++ % 3) . (count($list) < 3 ? ' s120-tray-few' : '') . '"><header><h2>' . esc_html(s120_weekday((string) $day)) . '</h2><p>' . esc_html(s120_time('j', s120_day_ts((string) $day)) . ' tháng ' . s120_time('n', s120_day_ts((string) $day))) . ' ở Paris</p></header><div class="s120-tray-list">' . implode('', array_map('s120_ui_event', $list)) . ($solo ? '<p class="s120-tray-place">' . esc_html($list[0]['venue']) . '</p>' : '') . '</div><i aria-hidden="true"></i></section>';
    }
    return '<div class="s120-panels">' . $html . '</div>';
}

function s120_when(array $e): string
{
    if ($e['state'] === 'ns') {
        return s120_time('d/m', $e['ts']);
    }
    if ($e['state'] !== 'ft' || s120_time('Y-m-d', $e['ts']) === s120_day()) {
        return $e['label'];
    }
    return s120_time(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
}
