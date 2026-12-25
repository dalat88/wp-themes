<?php
defined('ABSPATH') || exit;

function s239_ui_event(array $e): string
{
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $name = fn (array $t, string $side) => '<span class="s239-act-' . $side . ($t['win'] ? ' s239-act-won' : '') . '">' . s239_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    $small = $e['state'] === 'ns' ? s239_weekday(s239_time('Y-m-d', $e['ts']), true) . ' ' . s239_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? s239_time('d/m/Y', $e['ts']) : $e['label']);
    return s239_event_open($e, 's239-act') . $name($e['home'], 'home') . '<span class="s239-act-mid"><b>' . esc_html($score ? $e['home']['score'] . ' : ' . $e['away']['score'] : ($e['state'] === 'ns' ? s239_time('H:i', $e['ts']) : '–')) . '</b><small>' . esc_html($small) . '</small></span>' . $name($e['away'], 'away') . s239_event_close($e);
}

function s239_ui_post(array $p): string
{
    return '<article class="s239-leaf"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s239_time('c', $p['ts'])) . '">' . esc_html(s239_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s239_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s239-view-head"><div class="s239-drape" aria-hidden="true"></div><div class="s239-apron">' . s239_crumbs() . '<h1 class="s239-view-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s239-view-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s239_chance(array $percent, array $names): string
{
    $home = (int) round($percent[0]);
    $draw = (int) round($percent[1]);
    $seats = array();
    foreach (array(array(88, 14), array(112, 17), array(136, 20), array(160, 23), array(184, 26)) as [$r, $n]) {
        foreach (range(0, $n - 1) as $i) {
            $a = M_PI * (1 - $i / ($n - 1));
            $seats[] = array($a, round(200 + $r * cos($a), 1), round(196 - $r * sin($a), 1));
        }
    }
    usort($seats, fn ($a, $b) => $b[0] <=> $a[0]);
    $html = $keys = '';
    foreach ($seats as $i => [, $x, $y]) {
        $html .= '<circle class="s239-seat-' . ($i < $home ? 'home' : ($i < $home + $draw ? 'draw' : 'away')) . '" cx="' . $x . '" cy="' . $y . '" r="5.4"/>';
    }
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $keys .= '<li class="s239-seat-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span></li>';
    }
    return '<div class="s239-house-seats"><svg viewBox="0 0 400 206" aria-hidden="true">' . $html . '</svg><ul>' . $keys . '</ul></div>';
}

function s239_match_head(array $m): string
{
    $e = $m['event'];
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t) => '<div>' . s239_logo($t, 92) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $facts = array_filter(array($e['league']['name'], $e['round'], s239_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s239-pool s239-is-' . $e['state'] . '"><div class="s239-pool-cast">' . $team($e['home']) . '<p><strong>' . esc_html($score ? $e['home']['score'] . ' : ' . $e['away']['score'] : s239_time('H:i', $e['ts'])) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s239_day_label(s239_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</p>' . $team($e['away']) . '</div><p class="s239-pool-facts">' . implode('', array_map(fn ($t) => '<span>' . esc_html($t) . '</span>', $facts)) . '</p></div>';
}

function s239_scene(array $m, int $no): string
{
    $e = s239_od_join($m['event']);
    $c = $e['chance'];
    $home = $e['home']['name'];
    $away = $e['away']['name'];
    $star = fn (array $t, string $side) => '<div class="s239-scene-' . $side . '">' . s239_logo($t, 150) . '</div>';
    $facts = isset($m['form']) ? array_values(array_intersect_key(s239_facts($m), array(0 => 1, 2 => 1, 4 => 1))) : array();
    if (!$facts) {
        $facts = array_filter(array($c ? 'Cửa sáng hơn: ' . array($home, 'hoà', $away)[(int) array_search(max($c), $c, true)] . ', ' . round(max($c)) . '%.' : '', !empty($e['od']['ou']) ? 'Mốc bàn thắng nguồn đưa ra là ' . str_replace('.', ',', $e['od']['ou'][0]) . '.' : '', $e['cs'] ? 'Tỷ số dễ gặp nhất: ' . key(s239_od_scores($e['cs'], 1)) . '.' : ''));
    }
    $title = esc_html("$home gặp $away");
    return '<article class="s239-scene" data-scene' . s239_event_attrs($e) . '><p class="s239-scene-when"><time datetime="' . esc_attr(s239_time('c', $e['ts'])) . '">' . esc_html(s239_time('H:i', $e['ts'])) . '</time><span>' . esc_html(s239_day_label(s239_time('Y-m-d', $e['ts'])) . ', ' . $e['league']['name']) . '</span></p><div class="s239-scene-cast">' . $star($e['home'], 'home') . $star($e['away'], 'away') . '</div><h2>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h2>' . ($c ? '<ul class="s239-scene-odds"><li><b>' . round($c[0]) . '%</b> ' . esc_html($home) . '</li><li><b>' . round($c[1]) . '%</b> hoà</li><li><b>' . round($c[2]) . '%</b> ' . esc_html($away) . '</li></ul>' : '<p class="s239-scene-odds">Nguồn chưa mở giá cho trận này.</p>') . ($facts ? '<ul class="s239-scene-plot"><li>' . implode('</li><li>', array_map('esc_html', $facts)) . '</li></ul>' : '') . '</article>';
}

function s239_review(array $s): string
{
    $e = $s['event'];
    $goals = array((int) $e['home']['score'], (int) $e['away']['score']);
    return '<li' . s239_event_attrs($e) . '><p class="s239-lookback-score">' . max($goals) . ':' . min($goals) . '</p><div><p class="s239-lookback-kind">' . esc_html($s['kind']) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title'])) . '</h3><p>' . esc_html($s['text']) . '</p></div></li>';
}
