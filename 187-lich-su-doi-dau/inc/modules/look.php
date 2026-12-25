<?php
defined('ABSPATH') || exit;

function s137_ui_event(array $e): string
{
    $open = s137_event_score($e, '') === '';
    $day = s137_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
    $side = fn (array $t, string $at) => '<span class="s137-clash-' . $at . ($t['win'] ? ' s137-clash-won' : '') . '"><span class="s137-clash-name">' . esc_html($t['name']) . '</span>' . s137_logo($t, 26) . ($open ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    return s137_event_open($e, 's137-clash')
        . $side($e['home'], 'left')
        . '<span class="s137-clash-mid">' . ($open ? '<b>' . esc_html(s137_time('H:i', $e['ts'])) . '</b>' : '') . '<small>' . esc_html($e['state'] === 'live' || $e['state'] === 'off' ? $e['label'] : $day) . '</small></span>'
        . $side($e['away'], 'right')
        . s137_event_close($e);
}

function s137_ui_post(array $p): string
{
    return '<article class="s137-beside-post"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s137_time('c', $p['ts'])) . '">' . esc_html(s137_time('d/m/Y', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p></a></article>';
}

function s137_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s137-sheetpage-head"><div class="s137-sheetpage-left">' . s137_crumbs() . '<h1 class="s137-sheetpage-title">' . esc_html($title) . '</h1></div><div class="s137-sheetpage-right">' . ($lead !== '' ? '<p class="s137-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s137_meetings(array $m, int $max): array
{
    $rows = array();
    foreach ($m['h2h'] as $e) {
        if ($e['state'] !== 'ft' || $e['home']['score'] === '') {
            continue;
        }
        $same = $e['home']['id'] === $m['event']['home']['id'];
        $rows[] = array('e' => $e, 'left' => (int) $e[$same ? 'home' : 'away']['score'], 'right' => (int) $e[$same ? 'away' : 'home']['score'], 'host' => $same ? 'left' : 'right');
    }
    return array_slice($rows, 0, $max);
}

function s137_goal_bar(int $goals): string
{
    $html = '';
    for ($i = 0; $i < min(7, $goals); $i++) {
        $html .= '<i></i>';
    }
    return '<span class="s137-goals" aria-hidden="true">' . $html . '</span>';
}

function s137_h2h(array $m, int $max = 8): string
{
    $n = s137_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    $html = '';
    foreach (s137_meetings($m, $max) as $row) {
        $html .= '<li class="s137-meet' . ($row['left'] === $row['right'] ? '' : ($row['left'] > $row['right'] ? ' s137-meet-left' : ' s137-meet-right')) . '"><span>' . ($row['host'] === 'left' ? '<small>sân nhà</small>' : '') . s137_goal_bar($row['left']) . '<b>' . $row['left'] . '</b></span><time datetime="' . esc_attr(s137_time('c', $row['e']['ts'])) . '">' . esc_html(s137_time('d/m/Y', $row['e']['ts'])) . '</time><span><b>' . $row['right'] . '</b>' . s137_goal_bar($row['right']) . ($row['host'] === 'right' ? '<small>sân nhà</small>' : '') . '</span></li>';
    }
    $part = 100 / $n['all'];
    return '<div class="s137-past"><p class="s137-past-sum"><span><b>' . $n['home'] . '</b> lần ' . esc_html($m['event']['home']['name']) . ' thắng</span><span><b>' . $n['draw'] . '</b> hoà</span><span>' . esc_html($m['event']['away']['name']) . ' thắng <b>' . $n['away'] . '</b> lần</span></p>'
        . '<svg class="s137-past-bar" viewBox="0 0 100 6" preserveAspectRatio="none" aria-hidden="true"><rect class="s137-past-home" width="' . round($n['home'] * $part, 2) . '" height="6"/><rect class="s137-past-away" x="' . round(100 - $n['away'] * $part, 2) . '" width="' . round($n['away'] * $part, 2) . '" height="6"/></svg>'
        . '<ol class="s137-meets">' . $html . '</ol></div>';
}

function s137_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s137-chanceone-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span></li>';
    }
    return '<ul class="s137-chances-three">' . $html . '</ul><svg class="s137-past-bar" viewBox="0 0 100 6" preserveAspectRatio="none" aria-hidden="true"><rect class="s137-past-home" width="' . round($percent[0], 2) . '" height="6"/><rect class="s137-past-away" x="' . round(100 - $percent[2], 2) . '" width="' . round($percent[2], 2) . '" height="6"/></svg>';
}

function s137_rivals(int $max): array
{
    $list = s137_focus($max);
    $items = array_filter($list['items'], fn ($m) => s137_h2h_count($m)['all'] > 0);
    usort($items, fn ($a, $b) => s137_h2h_count($b)['all'] <=> s137_h2h_count($a)['all'] ?: abs(s137_h2h_count($a)['home'] - s137_h2h_count($a)['away']) <=> abs(s137_h2h_count($b)['home'] - s137_h2h_count($b)['away']));
    return array('items' => $items) + $list;
}
