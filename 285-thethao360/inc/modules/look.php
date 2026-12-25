<?php
defined('ABSPATH') || exit;

const S257_WIDE = array(39, 2, 140, 135, 78, 61, 3, 340, 45, 48, 143, 137, 81, 66, 1, 4, 5, 7, 9, 15, 24, 848);

function s257_ui_event(array $e): string
{
    $done = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $side = fn (array $t, string $at) => '<span class="s257-ledge-team s257-ledge-' . $at . ($t['win'] ? ' s257-ledge-won' : '') . '">' . s257_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s257_event_open($e, 's257-ledge') . $side($e['home'], 'home') . '<span class="s257-ledge-mid"><b>' . esc_html($done ? $e['home']['score'] . '–' . $e['away']['score'] : s257_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'ns' ? s257_time('d/m', $e['ts']) : $e['label']) . '</small></span>' . $side($e['away'], 'away') . s257_event_close($e);
}

function s257_ui_post(array $p): string
{
    return '<article class="s257-essay"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><p class="s257-essay-foot"><time datetime="' . esc_attr(s257_time('c', $p['ts'])) . '">' . esc_html(s257_time('d/m/Y', $p['ts'])) . '</time>' . ($p['cat'] !== '' ? ', <a href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a>' : '') . '</p></article>';
}

function s257_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s257-sheetpage-head"><h1 class="s257-sheetpage-title"><span>' . esc_html($title) . '</span></h1>' . ($lead !== '' ? '<p class="s257-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . s257_crumbs() . '</header>';
}

function s257_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s257-pool-head"><h3 class="s257-pool-name">' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span class="s257-pool-count">' . count($group['items']) . ' trận</span></header>';
}

function s257_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $side = fn (array $t) => '<div class="s257-trio-side">' . s257_logo($t, 96) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s257_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s257-trio-match s257-is-' . esc_attr($e['state']) . '">' . $side($e['home']) . '<div class="s257-trio-core"><span>' . esc_html($e['league']['name']) . '</span><strong>' . esc_html($open ? s257_time('H:i', $e['ts']) : $e['home']['score'] . '–' . $e['away']['score']) . '</strong><b>' . esc_html($e['state'] === 'ns' ? s257_day_label(s257_time('Y-m-d', $e['ts'])) : $e['label']) . '</b>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '<p>' . esc_html(implode('. ', $meta)) . '</p></div>';
}

function s257_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    $title = esc_html($s['title']);
    $tone = match ($s['kind']) {
        'Ngược dòng', 'Bất ngờ' => 'hot',
        'Thắng đậm', 'Mưa bàn thắng' => 'deep',
        'Chia điểm' => 'pale',
        default => 'honey',
    };
    return '<article class="s257-cell s257-cell-' . $tone . '"><p class="s257-cell-kind">' . esc_html($s['kind']) . ', ' . esc_html(s257_time('d/m', $e['ts'])) . '</p><p class="s257-cell-score" aria-hidden="true">' . s257_logo($e['home'], 30) . '<b>' . esc_html($e['home']['score'] . '–' . $e['away']['score']) . '</b>' . s257_logo($e['away'], 30) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h3></article>';
}

function s257_cell_next(array $e): string
{
    $title = esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']);
    return '<article class="s257-cell s257-cell-next"><p class="s257-cell-kind">' . esc_html($e['league']['name']) . '</p><p class="s257-cell-score">' . s257_logo($e['home'], 30) . '<b>' . esc_html(s257_time('H:i', $e['ts'])) . '</b>' . s257_logo($e['away'], 30) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h3><p class="s257-cell-kind">' . esc_html(s257_time('d/m', $e['ts'])) . '</p></article>';
}

function s257_cell_clip(array $v): string
{
    return '<article class="s257-cell s257-cell-clip"><img src="' . esc_url($v['image']) . '" alt="" loading="lazy" width="320" height="180"><p class="s257-cell-kind">Video ' . esc_html(s257_time('d/m', $v['ts'])) . '</p><h3><a href="' . esc_url(s257_url('video')) . '">' . esc_html(wp_trim_words(s257_clip_title($v['title']), 11, '…')) . '</a></h3></article>';
}

function s257_warm(int $back, array $tables): void
{
    $paths = array('football/hot.json', 'football/video/live.json', 'football/video/news.json', 'football/video/playlists.json');
    foreach (range(0, $back) as $i) {
        $paths[] = s257_fb_path('fixtures', s257_day(-$i));
        $paths[] = s257_fb_path('odds', s257_day(-$i));
    }
    foreach ($tables as $id) {
        $paths[] = 'football/standings/' . $id . '.json';
    }
    S257_Feed::many($paths);
}
