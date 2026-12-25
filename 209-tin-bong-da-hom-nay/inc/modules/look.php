<?php
defined('ABSPATH') || exit;

function s142_ui_event(array $e): string
{
    $line = fn (array $t) => '<span class="s142-agate-team' . ($t['win'] ? ' s142-agate-won' : '') . '"><span>' . esc_html($t['name']) . '</span><i></i><b>' . esc_html($t['score'] === '' ? '' : (string) $t['score']) . '</b></span>';
    $when = match ($e['state']) {
        'live' => $e['label'],
        'off' => $e['label'],
        'unk' => 'Chờ',
        default => s142_time('H:i', $e['ts']),
    };
    return s142_event_open($e, 's142-agate') . '<span class="s142-agate-when">' . esc_html($when) . '</span><span class="s142-agate-pair">' . $line($e['home']) . $line($e['away']) . '</span>' . s142_event_close($e);
}

function s142_ui_post(array $p): string
{
    return '<article class="s142-chronicle"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . ($p['cat_url'] !== '' ? '<a href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a>, ' : '') . '<time datetime="' . esc_attr(s142_time('c', $p['ts'])) . '">' . esc_html(s142_time('j/n', $p['ts'])) . '</time></p></article>';
}

function s142_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s142-banner"><h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . s142_crumbs() . '</header>';
}

function s142_section(string $title, string $body, string $link = '', string $label = 'Xem tiếp', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s142-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><h2 class="s142-stripe"><span>' . esc_html($title) . '</span>' . ($link !== '' ? '<a href="' . esc_url($link) . '">' . esc_html($label) . '</a>' : '') . '</h2>' . $body . '</section>';
}

function s142_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s142-agate-head"><h3>' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3>' . ($l['country'] !== '' && !str_contains($l['name'], $l['country']) ? '<span>' . esc_html($l['country']) . '</span>' : '') . '</header>';
}

function s142_agate_groups(array $events, int $max, int $each): string
{
    $html = '';
    foreach (array_slice(s142_event_groups($events), 0, $max) as $group) {
        $html .= '<div class="s142-agate-set">' . s142_group_head($group) . implode('', array_map('s142_ui_event', array_slice($group['items'], 0, $each))) . '</div>';
    }
    return $html;
}
