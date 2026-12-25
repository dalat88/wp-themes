<?php
defined('ABSPATH') || exit;

function s110_ui_event(array $e): string
{
    $name = fn (array $t) => $t['win'] ? '<b>' . esc_html($t['name']) . '</b>' : esc_html($t['name']);
    $open = $e['home']['score'] !== '' && $e['state'] !== 'ns';
    $end = $open ? s110_event_score($e) : ($e['state'] === 'ns' ? s110_time('H:i', $e['ts']) : $e['label']);
    return s110_event_open($e, 's110-lineitem') . '<span class="s110-lineitem-who">' . $name($e['home']) . ' <i>/</i> ' . $name($e['away']) . '</span><span class="s110-lineitem-end">' . ($e['state'] === 'live' ? '<small>' . esc_html(str_replace('Nghỉ giữa hiệp', 'Nghỉ', $e['label'])) . '</small>' : '') . esc_html($end) . '</span>' . s110_event_close($e);
}

function s110_ui_post(array $p): string
{
    return '<article class="s110-titleline"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p><time datetime="' . esc_attr(s110_time('c', $p['ts'])) . '">' . esc_html(s110_time('d.m', $p['ts'])) . '</time></a></article>';
}

function s110_latest(array $events): array
{
    $done = s110_event_pick($events, 'ft');
    usort($done, fn ($a, $b) => array($b['ts'], $b['hot']) <=> array($a['ts'], $a['hot']));
    return $done;
}

function s110_poster(array $e, string $title, string $tag, string $more = ''): string
{
    $open = $e['home']['score'] !== '' && $e['state'] !== 'ns';
    $long = strlen($e['home']['score'] . $e['away']['score']) > 2;
    $half = fn (array $t, array $x) => '<div class="s110-artwork-half' . ($x['win'] ? ' s110-artwork-lost' : '') . '"><h2>' . s110_logo($t, 44) . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($open ? '<strong>' . esc_html((string) $t['score']) . '</strong>' : '') . '</div>';
    $league = $e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name']);
    $facts = array_filter(array($e['state'] === 'ns' ? s110_day_label(s110_time('Y-m-d', $e['ts'])) : $e['label'], $e['note'], s110_time('H:i d.m', $e['ts'])));
    return '<section class="s110-artwork s110-is-' . esc_attr($e['state']) . ($long ? ' s110-artwork-long' : '') . '"><header>' . $title . '<p>' . $league . '<br>' . esc_html(implode(', ', $facts)) . '</p></header><div class="s110-artwork-halves">' . $half($e['home'], $e['away']) . $half($e['away'], $e['home']) . '</div>'
        . ($open ? '' : '<p class="s110-artwork-time">' . esc_html(s110_time('H:i', $e['ts'])) . '</p>')
        . '<footer>' . ($tag !== '' ? '<p>' . esc_html($tag) . '</p>' : '') . $more . '</footer></section>';
}

function s110_directory(array $events, int $groups, int $rows): string
{
    $html = '';
    foreach (array_slice(s110_event_groups($events), 0, $groups) as $group) {
        $html .= '<section class="s110-grouping">' . s110_group_head($group) . implode('', array_map('s110_ui_event', array_slice($group['items'], 0, $rows))) . '</section>';
    }
    return '<div class="s110-index">' . $html . '</div>';
}

function s110_top_rows(array $list, int $max): string
{
    $html = '';
    foreach (array_slice($list['items'][0]['rows'] ?? array(), 0, $max) as $row) {
        $team = $row['team'];
        $html .= '<li class="s110-lineitem"><span class="s110-lineitem-who">' . esc_html((string) $row['rk']) . ' ' . ($team['url'] !== '' ? '<a href="' . esc_url($team['url']) . '">' . esc_html($team['name']) . '</a>' : esc_html($team['name'])) . '</span><span class="s110-lineitem-end">' . esc_html((string) $row['pts']) . '</span></li>';
    }
    return $html === '' ? '' : '<section class="s110-grouping"><header class="s110-grouping-head"><h3 class="s110-grouping-name"><a href="' . esc_url($list['league']['url'] ?? s110_url('standings')) . '">' . esc_html($list['league']['name']) . '</a></h3></header><ol>' . $html . '</ol></section>';
}

function s110_page_head(string $title, string $lead = '', string $side = ''): string
{
    $long = mb_strlen($title) > 26;
    return '<header class="s110-caption' . ($long ? ' s110-caption-long' : '') . '">' . s110_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s110_match_head(array $m): string
{
    $e = $m['event'];
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return s110_poster($e, '', implode(', ', $meta));
}
