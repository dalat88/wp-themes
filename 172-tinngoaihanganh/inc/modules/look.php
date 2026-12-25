<?php
defined('ABSPATH') || exit;

function s255_ui_event(array $e): string
{
    $done = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $side = fn (array $t, string $at) => '<span class="s255-chalk-team s255-chalk-' . $at . ($t['win'] ? ' s255-chalk-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . s255_logo($t, 24) . '</span>';
    return s255_event_open($e, 's255-chalk') . $side($e['home'], 'home') . '<b class="s255-chalk-mid">' . esc_html($done ? $e['home']['score'] . '–' . $e['away']['score'] : s255_time('H:i', $e['ts'])) . '</b>' . $side($e['away'], 'away') . '<small>' . esc_html(($e['state'] === 'ns' ? s255_weekday(s255_time('Y-m-d', $e['ts'])) : $e['label']) . ', ' . s255_time('d/m', $e['ts'])) . '</small>' . s255_event_close($e);
}

function s255_ui_post(array $p): string
{
    return '<article class="s255-flyer"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><p class="s255-flyer-foot">' . ($p['cat'] !== '' ? '<a href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a>, ' : '') . '<time datetime="' . esc_attr(s255_time('c', $p['ts'])) . '">' . esc_html(s255_time('d/m/Y', $p['ts'])) . '</time></p></article>';
}

function s255_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s255-sheetpage-head"><div class="s255-sheetpage-sign"><h1 class="s255-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s255-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' . s255_crumbs() . '</header>';
}

function s255_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $side = fn (array $t) => '<div class="s255-listing-side">' . s255_logo($t, 84) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s255_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s255-frame s255-frame-match s255-is-' . esc_attr($e['state']) . '"><p>' . esc_html($e['league']['name']) . '</p><div class="s255-listing-row">' . $side($e['home']) . '<div class="s255-listing-score"><strong>' . esc_html($open ? s255_time('H:i', $e['ts']) : $e['home']['score'] . '–' . $e['away']['score']) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s255_day_label(s255_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><p>' . esc_html(implode('. ', $meta)) . '</p></div>';
}

function s255_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    $title = esc_html($s['title']);
    return '<article class="s255-mat"><p class="s255-mat-kind">' . esc_html($s['kind']) . ', ' . esc_html(s255_time('d/m', $e['ts'])) . '</p><p class="s255-mat-score" aria-hidden="true">' . s255_logo($e['home'], 34) . '<b>' . esc_html($e['home']['score'] . '–' . $e['away']['score']) . '</b>' . s255_logo($e['away'], 34) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h3><p class="s255-mat-text">' . esc_html($e['league']['name']) . '</p></article>';
}

function s255_slate_say(array $t, array $next): string
{
    $id = $t['team']['id'];
    $last = end($t['form']);
    $e = $last['e'];
    $home = $e['home']['id'] === $id;
    $us = $e[$home ? 'home' : 'away'];
    $them = $e[$home ? 'away' : 'home'];
    $say = array('W' => 'Thắng ', 'D' => 'Hoà ', 'L' => 'Thua ')[$last['r']] . $them['name'] . ' ' . $us['score'] . '-' . $them['score'] . ($home ? ' ở sân nhà.' : ' trên sân khách.');
    $run = array('W' => 0, 'WD' => 0, 'L' => 0, 'LD' => 0);
    $marks = array_reverse(array_column($t['form'], 'r'));
    foreach (array('W', 'WD', 'L', 'LD') as $set) {
        foreach ($marks as $r) {
            if (!str_contains($set, $r)) {
                break;
            }
            $run[$set]++;
        }
    }
    $say .= match (true) {
        $run['W'] >= 3 => ' Đang thắng ' . $run['W'] . ' trận liền.',
        $run['L'] >= 3 => ' Đã thua ' . $run['L'] . ' trận liền.',
        $run['WD'] >= 4 => ' Bất bại ' . $run['WD'] . ' trận.',
        $run['LD'] >= 4 => ' ' . $run['LD'] . ' trận chưa biết thắng.',
        default => '',
    };
    foreach ($next as $n) {
        if ($n['home']['id'] === $id || $n['away']['id'] === $id) {
            return $say . ' Kế tiếp gặp ' . ($n['home']['id'] === $id ? $n['away']['name'] : $n['home']['name']) . ', ' . s255_time('H:i d/m', $n['ts']) . '.';
        }
    }
    return $say;
}

function s255_slate(array $row, array $teams, array $next): string
{
    $t = $teams[$row['team']['id']] ?? null;
    $name = esc_html($row['team']['name']);
    return '<li class="s255-slate"><p class="s255-slate-top">' . s255_logo($row['team'], 32) . '<b>' . ($row['team']['url'] !== '' ? '<a href="' . esc_url($row['team']['url']) . '">' . $name . '</a>' : $name) . '</b><span>' . (int) $row['rk'] . '</span></p><p>' . esc_html($t ? s255_slate_say($t, $next) : 'Mùa này chưa có trận nào chốt tỷ số.') . '</p></li>';
}

function s255_warm(int $back, array $tables): void
{
    $paths = array('football/hot.json', 'football/video/live.json', 'football/video/news.json', 'football/video/playlists.json');
    foreach (range(0, $back) as $i) {
        $paths[] = s255_fb_path('fixtures', s255_day(-$i));
        $paths[] = s255_fb_path('odds', s255_day(-$i));
    }
    foreach ($tables as $id) {
        $paths[] = 'football/standings/' . $id . '.json';
    }
    S255_Feed::many($paths);
}
