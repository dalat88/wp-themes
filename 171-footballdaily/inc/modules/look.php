<?php
defined('ABSPATH') || exit;

const S260_DAILY = array(39, 2, 140, 135, 78, 61, 3, 340, 45, 48, 143, 137, 81, 66, 1, 4, 5, 7, 9, 15, 24, 848);

function s260_leaf(string $day, array $list, int $i, int $depth): string
{
    $set = $list['items'];
    $lead = array_shift($set);
    $ts = s260_day_ts($day);
    $link = fn (array $s) => $s['event']['url'] !== '' ? '<a href="' . esc_url($s['event']['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title']);
    $body = '';
    if ($lead) {
        $e = $lead['event'];
        $body = '<p class="s260-leaf-kind">' . esc_html($lead['kind'] . ', ' . $e['league']['name']) . '</p><h2>' . $link($lead) . '</h2><p class="s260-leaf-score" aria-hidden="true">' . s260_logo($e['home'], 56) . '<b>' . esc_html($e['home']['score'] . '–' . $e['away']['score']) . '</b>' . s260_logo($e['away'], 56) . '</p><p>' . esc_html($lead['text']) . '</p>';
        $rows = '';
        foreach ($set as $s) {
            $rows .= '<li><time datetime="' . esc_attr(s260_time('c', $s['event']['ts'])) . '">' . esc_html(s260_time('H:i', $s['event']['ts'])) . '</time><h3>' . $link($s) . '</h3></li>';
        }
        $body .= $rows !== '' ? '<ul>' . $rows . '</ul>' : '';
    } else {
        $body = '<h2>Tờ này còn trắng</h2>' . s260_state($list, 'Các giải lớn không có trận nào kết thúc trong ngày. Lật tờ bên cạnh để đọc tiếp.');
    }
    return '<article class="s260-leaf" data-leaf="' . $i . '" data-depth="' . $depth . '"' . ($depth ? ' inert' : '') . '><div class="s260-leaf-date"><span>' . esc_html(s260_weekday($day)) . '</span><b>' . esc_html(s260_time('j', $ts)) . '</b><span>' . esc_html('Tháng ' . s260_time('n', $ts)) . '</span><small>' . esc_html(s260_time('Y', $ts)) . '</small></div><div class="s260-leaf-body">' . $body . '</div></article>';
}

function s260_ui_event(array $e): string
{
    $done = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $side = fn (array $t) => '<span class="s260-markbit-team' . ($t['win'] ? ' s260-markbit-won' : '') . '">' . s260_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span>' . ($done ? '<b>' . esc_html($t['score']) . '</b>' : '') . '</span>';
    return s260_event_open($e, 's260-markbit') . '<span class="s260-markbit-leaf"><small>' . esc_html('Th ' . s260_time('n', $e['ts'])) . '</small><b>' . esc_html(s260_time('j', $e['ts'])) . '</b></span><span class="s260-markbit-teams">' . $side($e['home']) . $side($e['away']) . '</span><span class="s260-markbit-time">' . esc_html($e['state'] === 'ns' || !$done ? s260_time('H:i', $e['ts']) : $e['label']) . '</span>' . s260_event_close($e);
}

function s260_ui_post(array $p): string
{
    return '<article class="s260-back"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><p class="s260-back-foot"><time datetime="' . esc_attr(s260_time('c', $p['ts'])) . '">' . esc_html(s260_time('d/m/Y', $p['ts'])) . '</time>' . ($p['cat'] !== '' ? ', mục <a href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a>' : '') . '</p></article>';
}

function s260_page_head(string $title, string $lead = '', string $side = ''): string
{
    $day = preg_match('#\b(\d{2})/(\d{2})/(\d{4})\b#', $title, $d) ? $d[3] . '-' . $d[2] . '-' . $d[1] : s260_day();
    return '<header class="s260-document-head"><div class="s260-summit-leaf"><div><h1 class="s260-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s260-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><p class="s260-summit-leaf-date"><b>' . esc_html((string) (int) substr($day, 8)) . '</b><span>' . esc_html(s260_weekday($day) . ', tháng ' . (int) substr($day, 5, 2)) . '</span></p></div>' . s260_crumbs() . '</header>';
}

function s260_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s260-family-head"><h3 class="s260-family-name">' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span class="s260-family-count">' . count($group['items']) . ' trận</span></header>';
}

function s260_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $day = s260_time('Y-m-d', $e['ts']);
    $side = fn (array $t) => '<div class="s260-piece-side' . ($t['win'] ? ' s260-piece-won' : '') . '">' . s260_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2><strong>' . esc_html($open ? '' : $t['score']) . '</strong></div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s260-piece s260-is-' . esc_attr($e['state']) . '"><div class="s260-piece-date"><span>' . esc_html(s260_weekday($day)) . '</span><b>' . esc_html(s260_time('j', $e['ts'])) . '</b><span>' . esc_html('Tháng ' . s260_time('n, Y', $e['ts'])) . '</span><em>' . esc_html(s260_time('H:i', $e['ts'])) . '</em></div><div class="s260-piece-body"><p>' . esc_html($e['league']['name']) . ' <b>' . esc_html($e['label']) . '</b> ' . esc_html($e['note']) . '</p>' . $side($e['home']) . $side($e['away']) . '<p>' . esc_html(implode('. ', $meta)) . '</p></div></div>';
}

function s260_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    $title = esc_html($s['title']);
    return '<article class="s260-chit"><p class="s260-chit-top"><b>' . esc_html(s260_time('H:i', $e['ts'])) . '</b><span>' . esc_html(s260_weekday(s260_time('Y-m-d', $e['ts'])) . ' ' . s260_time('d/m', $e['ts'])) . '</span></p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h3><p>' . esc_html($s['text']) . '</p><p class="s260-chit-score" aria-hidden="true">' . s260_logo($e['home'], 30) . '<b>' . esc_html($e['home']['score'] . '–' . $e['away']['score']) . '</b>' . s260_logo($e['away'], 30) . '</p></article>';
}

function s260_warm(array $days): void
{
    $paths = array('football/hot.json', 'football/video/live.json', 'football/video/news.json', 'football/video/playlists.json');
    foreach ($days as $i) {
        $paths[] = s260_fb_path('fixtures', s260_day($i));
        $paths[] = s260_fb_path('odds', s260_day($i));
    }
    S260_Feed::many($paths);
}
