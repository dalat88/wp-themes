<?php
defined('ABSPATH') || exit;

function s201_ui_event(array $e): string
{
    $name = fn (array $t) => '<span class="s201-dish-team' . ($t['win'] ? ' s201-dish-won' : '') . '">' . esc_html($t['name']) . '</span>';
    $score = s201_event_score($e, '–');
    $has = $score !== '–';
    $time = s201_time(s201_is_old($e) ? 'd/m/y' : 'H:i', $e['ts']);
    $side = match ($e['state']) {
        'live' => $e['label'],
        'ft' => $e['note'],
        'ns' => '',
        default => $e['label'],
    };
    return s201_event_open($e, 's201-dish')
        . '<b class="s201-dish-score' . ($has ? '' : ' s201-dish-wait') . '">' . esc_html($has ? str_replace(' ', '', $score) : '?') . '</b>'
        . '<span class="s201-dish-name">' . $name($e['home']) . ' <i>gặp</i> ' . $name($e['away']) . ($side !== '' ? '<small>' . esc_html($side) . '</small>' : '') . '</span>'
        . '<span class="s201-dish-dots"></span>'
        . '<time class="s201-dish-price" datetime="' . esc_attr(s201_time('c', $e['ts'])) . '">' . $time . '</time>'
        . s201_event_close($e);
}

function s201_is_old(array $e): bool
{
    return $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
}

function s201_ui_post(array $p): string
{
    return '<article class="s201-slip"><time datetime="' . esc_attr(s201_time('c', $p['ts'])) . '">' . esc_html(s201_time('d/m', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p></article>';
}

function s201_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s201-canvas-head">' . s201_crumbs() . '<h1 class="s201-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s201-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s201_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s201-family-head">' . s201_league_mark($l) . '<h3 class="s201-family-name">' . $name . '</h3><span class="s201-family-count">' . esc_html($l['country'] !== '' ? $l['country'] : count($group['items']) . ' trận') . '</span></header>';
}

function s201_card_key(array $group): string
{
    return 's201-mon-' . s201_slug((string) $group['league']['id']);
}

function s201_card_list(array $groups): string
{
    $html = '';
    $same = array_count_values(array_map(fn ($g) => $g['league']['name'], $groups));
    foreach ($groups as $g) {
        $name = $g['league']['name'] . ($same[$g['league']['name']] > 1 || mb_strlen($g['league']['name']) < 6 ? ' ' . $g['league']['country'] : '');
        $html .= '<li><a href="#' . esc_attr(s201_card_key($g)) . '"><span>' . esc_html($name) . '</span><i></i><b>' . count($g['items']) . '</b></a></li>';
    }
    return '<ol class="s201-tablet-list">' . $html . '</ol>';
}

function s201_card_groups(array $groups): string
{
    $html = '';
    foreach ($groups as $g) {
        usort($g['items'], fn ($a, $b) => $b['ts'] <=> $a['ts']);
        $html .= '<section class="s201-family" id="' . esc_attr(s201_card_key($g)) . '">' . s201_group_head($g) . '<div class="s201-family-list">' . implode('', array_map('s201_ui_event', $g['items'])) . '</div></section>';
    }
    return $html;
}
