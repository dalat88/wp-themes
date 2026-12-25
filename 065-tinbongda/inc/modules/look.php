<?php
defined('ABSPATH') || exit;

const S251_PAPER = array(39, 2, 140, 135, 78, 61, 3, 340, 45, 48, 143, 137, 81, 66, 1, 4, 5, 7, 9, 15, 24, 848);

function s251_ui_event(array $e): string
{
    $done = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $row = fn (array $t) => '<span class="s251-agate-team' . ($t['win'] ? ' s251-agate-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . ($done ? '<b>' . esc_html($t['score']) . '</b>' : '') . '</span>';
    $when = $e['state'] === 'ns' ? s251_time('H:i', $e['ts']) : $e['label'];
    return s251_event_open($e, 's251-agate') . '<span class="s251-agate-when"><b>' . esc_html($when) . '</b><small>' . esc_html(s251_time('d/m', $e['ts'])) . '</small></span><span class="s251-agate-pair">' . $row($e['home']) . $row($e['away']) . '</span>' . s251_event_close($e);
}

function s251_ui_post(array $p): string
{
    return '<article class="s251-column-post"><p>' . ($p['cat'] !== '' ? '<a href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a>' : 'Bài viết') . ' <time datetime="' . esc_attr(s251_time('c', $p['ts'])) . '">' . esc_html(s251_time('d/m/Y', $p['ts'])) . '</time></p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p class="s251-column-lead">' . esc_html($p['lead']) . '</p>' : '') . '</article>';
}

function s251_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s251-sheetpage-head">' . s251_crumbs() . '<h1 class="s251-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' || $side !== '' ? '<div class="s251-sheetpage-under">' . ($lead !== '' ? '<p class="s251-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' : '') . '</header>';
}

function s251_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s251-assembly-head"><h3 class="s251-assembly-name">' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span class="s251-assembly-count">' . esc_html($l['country'] !== '' ? $l['country'] . ', ' : '') . count($group['items']) . ' trận</span></header>';
}

function s251_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $side = fn (array $t, string $at) => '<div class="s251-front-side s251-front-' . $at . '">' . s251_logo($t, 64) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($open ? '' : '<strong>' . esc_html($t['score']) . '</strong>') . '</div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], s251_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s251-front s251-is-' . esc_attr($e['state']) . '"><p class="s251-front-state">' . esc_html($open && $e['state'] === 'ns' ? 'Bóng lăn ' . s251_time('H:i', $e['ts']) . ', ' . mb_strtolower(s251_weekday(s251_time('Y-m-d', $e['ts']))) : $e['label'] . ($e['note'] !== '' ? '. ' . $e['note'] : '')) . '</p>' . $side($e['home'], 'home') . $side($e['away'], 'away') . '<p class="s251-front-meta">' . esc_html(implode(' / ', $meta)) . '</p></div>';
}

function s251_tale_link(array $s): string
{
    return $s['event']['url'] !== '' ? '<a href="' . esc_url($s['event']['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title']);
}

function s251_tale_plate(array $e): string
{
    return '<div class="s251-plate" aria-hidden="true">' . s251_logo($e['home'], 72) . '<b>' . esc_html(s251_event_score($e)) . '</b>' . s251_logo($e['away'], 72) . '</div>';
}

function s251_tale(array $s, bool $plate = false): string
{
    $e = $s['event'];
    return '<article class="s251-tale' . ($plate ? ' s251-tale-big' : '') . '">' . ($plate ? s251_tale_plate($e) : '') . '<h3>' . s251_tale_link($s) . '</h3><p>' . esc_html($s['text']) . '</p><p class="s251-tale-foot"><b>' . esc_html($s['kind']) . '</b> <time datetime="' . esc_attr(s251_time('c', $e['ts'])) . '">' . esc_html(s251_time('d/m', $e['ts'])) . '</time></p></article>';
}

function s251_story(array $s, string $class = ''): string
{
    return s251_tale($s, true);
}

function s251_tale_brief(array $s): string
{
    return '<li><b>' . esc_html($s['kind']) . '.</b> ' . s251_tale_link($s) . ' <small>(' . esc_html($s['event']['league']['name']) . ')</small></li>';
}

function s251_warm(int $back, array $tables): void
{
    $paths = array('football/hot.json', 'football/video/live.json', 'football/video/news.json', 'football/video/playlists.json');
    foreach (range(0, $back) as $i) {
        $paths[] = s251_fb_path('fixtures', s251_day(-$i));
        $paths[] = s251_fb_path('odds', s251_day(-$i));
    }
    foreach ($tables as $id) {
        $paths[] = 'football/standings/' . $id . '.json';
    }
    S251_Feed::many($paths);
}

add_action('s251_content_imported', static function () {
    $copy = array(
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s251_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s251_intro_added', 1);
        }
    }
});
