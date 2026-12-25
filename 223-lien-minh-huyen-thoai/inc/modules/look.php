<?php
defined('ABSPATH') || exit;

function s182_stage_vi(string $text): string
{
    return trim(strtr($text, array('Grand Chung kết' => 'Chung kết tổng', 'Upper Bracket' => 'Nhánh thắng', 'Lower Bracket' => 'Nhánh thua', 'kếts' => 'kết', 'Group Stage' => 'Vòng bảng', 'Regular Season' => 'Vòng chính', 'Swiss Stage' => 'Vòng Thuỵ Sĩ', 'Playoffs' => 'Playoff')));
}

function s182_ui_event(array $e): string
{
    $note = s182_stage_vi($e['round'] !== '' ? $e['round'] : (string) ($e['stage'] ?? ''));
    return s182_event_open($e, 's182-clash')
        . '<time class="s182-clash-when" datetime="' . esc_attr(s182_time('c', $e['ts'])) . '">' . esc_html(s182_time('H:i', $e['ts'])) . '<small>' . esc_html(s182_time('d/m', $e['ts'])) . '</small></time>'
        . '<span class="s182-clash-home' . ($e['home']['win'] ? ' s182-clash-won' : '') . '">' . esc_html(trim($e['home']['name'])) . '</span>'
        . '<b class="s182-clash-score">' . esc_html($e['state'] === 'ns' ? 'vs' : s182_event_score($e)) . '</b>'
        . '<span class="s182-clash-away' . ($e['away']['win'] ? ' s182-clash-won' : '') . '">' . esc_html(trim($e['away']['name'])) . '</span>'
        . '<span class="s182-clash-note"><span class="s182-clash-cup">' . esc_html($e['league']['name']) . ' </span>' . esc_html(trim(($e['format'] ?? '') . ' ' . $note)) . ($e['state'] === 'live' ? ' <em>đang đấu</em>' : '') . '</span>'
        . s182_event_close($e);
}

function s182_ui_post(array $p): string
{
    return '<article class="s182-stone"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s182_time('c', $p['ts'])) . '">' . esc_html(s182_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s182_lanes(string $class): string
{
    return '<svg class="' . esc_attr($class) . '" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path class="s182-river" d="M0 0C30 24 34 36 50 50S76 72 100 100"/><path class="s182-lane" d="M10 90V18Q10 10 18 10H90"/><path class="s182-lane" d="M10 90 90 10"/><path class="s182-lane" d="M10 90H82Q90 90 90 82V10"/></svg>';
}

function s182_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s182-canvas-head">' . s182_lanes('s182-masthead-map') . s182_crumbs() . '<h1 class="s182-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s182-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s182_tower(array $e, int $spot, string $lane): string
{
    $row = fn (array $t) => '<span class="s182-tower-side' . ($t['win'] ? ' s182-tower-won' : '') . '"><span>' . esc_html(trim($t['name'])) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return '<li class="s182-spot ' . $lane . $spot . '">' . s182_event_open($e, 's182-tower') . $row($e['home']) . $row($e['away']) . '<small><span>' . esc_html(implode(', ', array_filter(array($e['league']['name'], $e['format'] ?? '')))) . '</span><time>' . esc_html($e['state'] === 'live' ? 'đang đấu' : s182_time($e['state'] === 'ns' ? 'H:i d/m' : 'd/m', $e['ts'])) . '</time></small>' . s182_event_close($e) . '</li>';
}

function s182_camp(array $row, int $spot): string
{
    $share = round(100 * $row['w'] / max(1, $row['w'] + $row['l']));
    return '<li class="s182-spot s182-bot-' . $spot . '"><div class="s182-camp"><span>' . esc_html(trim($row['team']['name'])) . '</span><b>' . $row['w'] . '<small> thắng, ' . $row['l'] . ' thua</small></b><meter min="0" max="100" value="' . $share . '">' . $share . '%</meter></div></li>';
}

function s182_big_ones(array $events, int $max): array
{
    $seen = array();
    $out = array();
    usort($events, fn ($a, $b) => array($b['hot'], $b['ts']) <=> array($a['hot'], $a['ts']));
    foreach ($events as $e) {
        $key = $e['league']['id'] . '/' . ($e['season'] ?? '');
        if (!isset($seen[$key]) && preg_match('/final|chung kết/iu', $e['round']) && !preg_match('/bán kết|tứ kết|semi|quarter/iu', $e['round'])) {
            $seen[$key] = true;
            $out[] = $e;
        }
    }
    return array_slice($out, 0, $max);
}

function s182_season_chart(array $events, int $max): string
{
    $set = array();
    foreach ($events as $e) {
        $key = $e['league']['name'];
        $set[$key] ??= array('name' => $key, 'hot' => 0, 'n' => 0, 'from' => $e['ts'], 'to' => $e['ts'], 'days' => array());
        $set[$key]['hot'] = max($set[$key]['hot'], $e['hot']);
        $set[$key]['n']++;
        $set[$key]['from'] = min($set[$key]['from'], $e['ts']);
        $set[$key]['to'] = max($set[$key]['to'], $e['ts']);
        $set[$key]['days'][s182_time('Y-m-d', $e['ts'])] = true;
    }
    if (!$set) {
        return '';
    }
    uasort($set, fn ($a, $b) => array($b['hot'], $b['n']) <=> array($a['hot'], $a['n']));
    $set = array_slice($set, 0, $max);
    uasort($set, fn ($a, $b) => $b['to'] <=> $a['to']);
    $first = min(array_column($set, 'from'));
    $step = max(1, time() - $first) / 1000;
    $html = '';
    foreach ($set as $l) {
        $bars = '';
        foreach (array_keys($l['days']) as $day) {
            $bars .= '<rect x="' . round(max(0, s182_day_ts($day) - $first) / $step, 1) . '" y="4" width="8" height="16" rx="2"/>';
        }
        $html .= '<li><b>' . esc_html($l['name']) . '</b><svg viewBox="0 0 1008 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0 12H1008"/>' . $bars . '</svg><span>' . $l['n'] . ' trận, ' . s182_time('d/m', $l['from']) . ' đến ' . s182_time('d/m', $l['to']) . '</span></li>';
    }
    return '<p class="s182-span-ends"><span>' . s182_time('d/m', $first) . '</span><span>hôm nay</span></p><ol class="s182-span">' . $html . '</ol>';
}

// Season rows can retain absolute match links from the original Local site.
add_filter('clean_url', static function ($url) {
    if (preg_match('~^https?://t223[.]localhost(?::[0-9]+)?(/tran-dau/[0-9]{8}-[0-9]+-[a-z0-9-]+/)$~D', $url, $m)) {
        return home_url($m[1]);
    }
    return $url;
});
