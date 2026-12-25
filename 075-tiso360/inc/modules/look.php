<?php
defined('ABSPATH') || exit;

function s204_ui_event(array $e): string
{
    $seat = fn (array $t, string $at) => '<span class="s204-seat s204-seat-' . $at . ($t['win'] ? ' s204-seat-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . ($t['score'] === '' ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    return s204_event_open($e, 's204-pair')
        . '<span class="s204-pair-time">' . esc_html($e['state'] === 'live' ? $e['label'] : s204_time(s204_is_old($e) ? 'd/m' : 'H:i', $e['ts'])) . (s204_is_old($e) ? '<small>' . s204_time('Y', $e['ts']) . '</small>' : (in_array($e['state'], array('off', 'unk'), true) ? '<small>' . esc_html($e['label']) . '</small>' : ($e['state'] === 'ns' && s204_time('Y-m-d', $e['ts']) !== s204_day() ? '<small>' . s204_time('d/m', $e['ts']) . '</small>' : ''))) . '</span>'
        . $seat($e['home'], 'home') . $seat($e['away'], 'away')
        . s204_event_close($e);
}

function s204_is_old(array $e): bool
{
    return $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
}

function s204_ui_post(array $p): string
{
    return '<article class="s204-scoreboard-post"><p>' . esc_html($p['cat']) . '</p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><time datetime="' . esc_attr(s204_time('c', $p['ts'])) . '">' . esc_html(s204_weekday(s204_time('Y-m-d', $p['ts'])) . ', ' . s204_time('d/m', $p['ts'])) . '</time></article>';
}

function s204_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s204-sheetpage-head"><div class="s204-sheetpage-say">' . s204_crumbs() . '<h1 class="s204-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s204-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s204_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s204-grouping-head"><span class="s204-letter" aria-hidden="true"></span><h3 class="s204-grouping-name">' . $name . '</h3>' . s204_league_mark($l) . '</header>';
}

function s204_stand(array $group, int $max): string
{
    $items = $group['items'];
    usort($items, fn ($a, $b) => array($a['state'] !== 'live', $a['ts']) <=> array($b['state'] !== 'live', $b['ts']));
    $left = count($items) - $max;
    $url = $group['league']['url'];
    return '<section class="s204-stand">' . s204_group_head($group) . '<div class="s204-stand-rows">' . implode('', array_map('s204_ui_event', array_slice($items, 0, $max))) . '</div>' . ($left > 0 && $url !== '' ? '<a class="s204-stand-more" href="' . esc_url($url) . '">Còn ' . $left . ' trận nữa</a>' : '') . '</section>';
}

function s204_pitch_card(array $e): string
{
    $team = fn (array $t) => '<span class="s204-cell-team">' . s204_logo($t, 72) . '<b>' . esc_html($t['name']) . '</b></span>';
    $has = $e['home']['score'] !== '';
    return s204_event_open($e, 's204-cell') . '<span class="s204-cell-league">' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s204_small_first($e['round']) : '')) . '</span>'
        . $team($e['home']) . '<span class="s204-cell-mid"><strong>' . esc_html($has ? str_replace(' ', '', s204_event_score($e)) : s204_time('H:i', $e['ts'])) . '</strong><small>' . esc_html($e['state'] === 'ns' ? s204_day_label(s204_time('Y-m-d', $e['ts'])) : $e['label']) . '</small></span>' . $team($e['away'])
        . '<span class="s204-cell-note">' . esc_html($e['note'] !== '' ? $e['note'] : ($e['venue'] !== '' ? $e['venue'] : 'Mở trang trận đấu')) . '</span>' . s204_event_close($e);
}
