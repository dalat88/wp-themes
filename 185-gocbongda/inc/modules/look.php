<?php
defined('ABSPATH') || exit;

const S259_BLOCK = array(39, 2, 140, 135, 78, 61, 3, 340, 45, 48, 143, 137, 81, 66, 1, 4, 5, 7, 9, 15, 24, 848);

function s259_ui_event(array $e): string
{
    $done = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $side = fn (array $t) => '<span class="s259-bell-team' . ($t['win'] ? ' s259-bell-won' : '') . '">' . s259_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s259_event_open($e, 's259-bell') . '<b class="s259-bell-lamp">' . ($done ? esc_html($e['home']['score']) . '<br>' . esc_html($e['away']['score']) : esc_html(s259_time('H:i', $e['ts']))) . '</b><span class="s259-bell-teams">' . $side($e['home']) . $side($e['away']) . '</span><small>' . esc_html($e['state'] === 'ns' ? s259_time('d/m', $e['ts']) : $e['label']) . '</small>' . s259_event_close($e);
}

function s259_ui_post(array $p): string
{
    return '<article class="s259-flat"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><p class="s259-flat-foot">' . ($p['cat'] !== '' ? '<a href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a> ' : '') . '<time datetime="' . esc_attr(s259_time('c', $p['ts'])) . '">' . esc_html(s259_time('d/m/Y', $p['ts'])) . '</time></p></article>';
}

function s259_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s259-sheetpage-head"><div class="s259-awning"><h1 class="s259-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s259-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' . s259_crumbs() . '</header>';
}

function s259_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s259-family-head"><h3 class="s259-family-name">' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span class="s259-family-count">' . count($group['items']) . ' trận</span></header>';
}

function s259_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $side = fn (array $t) => '<div class="s259-opposite-side' . ($t['win'] ? ' s259-opposite-lit' : '') . '"><div>' . s259_logo($t, 92) . '<strong>' . esc_html($open ? '' : $t['score']) . '</strong></div><h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], s259_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s259-opposite s259-is-' . esc_attr($e['state']) . '">' . $side($e['home']) . $side($e['away']) . '<p class="s259-opposite-state"><b>' . esc_html($open ? s259_time('H:i', $e['ts']) : $e['label']) . '</b> ' . esc_html($e['note']) . '</p><p class="s259-opposite-meta">' . esc_html(implode('. ', $meta)) . '</p></div>';
}

function s259_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    $title = esc_html($s['title']);
    return '<article class="s259-window' . (time() - $e['ts'] < DAY_IN_SECONDS ? ' s259-window-lit' : '') . '"><p class="s259-window-kind">' . esc_html($s['kind']) . ', ' . esc_html(s259_time('d/m', $e['ts'])) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h3><p class="s259-window-score" aria-hidden="true">' . s259_logo($e['home'], 30) . '<b>' . esc_html($e['home']['score'] . '–' . $e['away']['score']) . '</b>' . s259_logo($e['away'], 30) . '</p><p class="s259-window-foot">' . esc_html($e['league']['name']) . '</p></article>';
}

function s259_warm(int $back, int $ahead): void
{
    $paths = array('football/hot.json', 'football/video/live.json', 'football/video/news.json', 'football/video/playlists.json');
    foreach (range(-$back, $ahead) as $i) {
        $paths[] = s259_fb_path('fixtures', s259_day($i));
        $paths[] = s259_fb_path('odds', s259_day($i));
    }
    S259_Feed::many($paths);
}
