<?php
defined('ABSPATH') || exit;

function s112_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s112-pin-team' . ($t['win'] ? ' s112-pin-won' : '') . '">' . s112_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    $say = $e['state'] === 'ns' && s112_time('Y-m-d', $e['ts']) === s112_day() ? '' : s112_when($e);
    return s112_event_open($e, 's112-pin')
        . '<span class="s112-pin-top"><time datetime="' . esc_attr(s112_time('c', $e['ts'])) . '">' . esc_html(s112_time('H:i', $e['ts'])) . '</time><span>' . esc_html($say) . '</span></span>'
        . $side($e['home']) . $side($e['away'])
        . '<span class="s112-pin-league">' . esc_html($e['league']['name']) . '</span>'
        . s112_event_close($e);
}

function s112_ui_post(array $p): string
{
    return '<article class="s112-cue"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s112_time('c', $p['ts'])) . '">' . esc_html(s112_time('d.m', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><span>' . esc_html($p['cat']) . '</span></a></article>';
}

function s112_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s112-grouping-head">' . s112_league_mark($l) . '<h3 class="s112-grouping-name">' . $name . '<small>' . esc_html(($l['country'] !== '' ? $l['country'] . ', ' : '') . count($group['items']) . ' trận') . '</small></h3></header>';
}

function s112_hour_sort(array $events): array
{
    $top = array_flip(array_map('strval', S112_SITE['top_leagues']));
    usort($events, fn ($a, $b) => array($a['state'] === 'off' ? 1 : 0, isset($top[(string) $a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array($b['state'] === 'off' ? 1 : 0, isset($top[(string) $b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']));
    return $events;
}

function s112_axis(array $events, int $max): string
{
    $hours = array_fill(0, 24, array());
    foreach ($events as $e) {
        $hours[(int) s112_time('G', $e['ts'])][] = $e;
    }
    $now = (int) s112_time('G');
    $html = '';
    foreach ($hours as $h => $all) {
        $open = $all && ($h >= $now || array_filter($all, fn ($e) => $e['state'] === 'live'));
        $class = 's112-hour' . ($open ? ' s112-hour-open' : ($all ? ' s112-hour-done' : ' s112-hour-none')) . ($h < $now ? ' s112-hour-past' : '') . ($h === $now ? ' s112-hour-now' : '');
        $head = '<p class="s112-hour-name"><b>' . sprintf('%02d', $h) . '</b><span>' . ($h === $now ? 'bây giờ ' . esc_html(s112_time('H:i')) : ($all ? count($all) . ' trận' : 'nghỉ')) . '</span></p>';
        $body = '';
        if ($open) {
            $sorted = s112_hour_sort($h < $now ? array_filter($all, fn ($e) => $e['state'] === 'live') : $all);
            $show = array_slice($sorted, 0, $max);
            usort($show, fn ($a, $b) => $a['ts'] <=> $b['ts']);
            $body = implode('', array_map('s112_ui_event', $show));
            $rest = count($all) - min($max, count($sorted));
            $body .= $rest > 0 ? '<a class="s112-hour-more" href="' . esc_url(s112_url('fixtures')) . '">còn ' . $rest . ' trận</a>' : '';
        }
        $html .= '<li class="' . $class . '"' . ($h === $now ? ' aria-current="time"' : '') . '>' . $head . $body . '</li>';
    }
    return '<div class="s112-axis" data-scroll data-axis tabindex="0" role="region" aria-label="Trục giờ các trận trong ngày, kéo ngang để xem"><ol>' . $html . '</ol></div>';
}

function s112_lanes(array $events, int $max): string
{
    $html = '';
    foreach (s112_event_groups($events) as $g) {
        if (!in_array((int) $g['league']['id'], S112_SITE['top_leagues'], true)) {
            continue;
        }
        $items = array_slice(s112_event_pick($g['items'], 'ns'), 0, $max);
        if (!$items) {
            continue;
        }
        $html .= '<section class="s112-lane"><header><h3><a href="' . esc_url($g['league']['url']) . '">' . s112_league_mark($g['league']) . esc_html($g['league']['name']) . '</a></h3></header><div class="s112-lane-track" tabindex="0" role="region" aria-label="' . esc_attr('Các trận sắp tới của ' . $g['league']['name']) . '">' . implode('', array_map('s112_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s112_when(array $e): string
{
    if ($e['state'] === 'ns') {
        return s112_time('d/m', $e['ts']);
    }
    if ($e['state'] !== 'ft' || s112_time('Y-m-d', $e['ts']) === s112_day()) {
        return $e['label'];
    }
    return s112_time(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
}
