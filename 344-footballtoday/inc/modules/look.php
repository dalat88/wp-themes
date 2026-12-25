<?php
defined('ABSPATH') || exit;

function s218_ui_event(array $e): string
{
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $note = $e['state'] === 'ns' ? ($e['label'] === 'Chưa xếp giờ' ? $e['label'] : '') : $e['label'];
    $side = fn (array $t, string $at) => '<span class="s218-pair-' . $at . ($t['win'] ? ' s218-pair-won' : '') . '">' . s218_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s218_event_open($e, 's218-pair') . $side($e['home'], 'day') . '<span class="s218-pair-mid"><b>' . ($score ? esc_html(s218_event_score($e, '-')) : s218_time('H:i', $e['ts'])) . '</b>' . ($note !== '' ? '<small>' . esc_html($note) . '</small>' : '') . '</span>' . $side($e['away'], 'night') . s218_event_close($e);
}

function s218_ui_post(array $p): string
{
    return '<article class="s218-read"><time datetime="' . esc_attr(s218_time('c', $p['ts'])) . '">' . s218_time('d/m', $p['ts']) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p></div></article>';
}

function s218_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s218-document-head"><div class="s218-document-day"><h1 class="s218-document-title">' . esc_html($title) . '</h1></div><div class="s218-document-night">' . ($lead !== '' ? '<p class="s218-document-lead">' . esc_html($lead) . '</p>' : '') . $side . s218_crumbs() . '</div></header>';
}

function s218_best(array $events, int $max): array
{
    $top = array_flip(S218_SITE['top_leagues']);
    usort($events, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']));
    $events = array_slice($events, 0, $max);
    usort($events, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return $events;
}

function s218_pin(array $e): string
{
    $row = fn (array $t) => '<span class="s218-pin-team' . ($t['win'] ? ' s218-pin-won' : '') . '">' . s218_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    $day = s218_time('Y-m-d', $e['ts']) === s218_day() ? '' : ($e['ts'] > time() ? ' mai' : ' hôm qua');
    return '<li>' . s218_event_open($e, 's218-pin') . '<time datetime="' . esc_attr(s218_time('c', $e['ts'])) . '">' . s218_time('H:i', $e['ts']) . $day . '</time>' . $row($e['home']) . $row($e['away']) . '<small>' . esc_html($e['state'] === 'live' ? $e['label'] : $e['league']['name']) . '</small>' . s218_event_close($e) . '</li>';
}

function s218_halves(array $past, array $next): string
{
    $html = '';
    foreach (array_slice(s218_event_groups(array_merge($past, $next)), 0, 6) as $group) {
        $line = function (array $e): string {
            $done = $e['home']['score'] !== '';
            return s218_event_open($e, 's218-half-row') . '<b>' . ($done ? esc_html(s218_event_score($e, '-')) : s218_time('H:i', $e['ts'])) . '</b><span>' . esc_html($e['home']['name'] . ' – ' . $e['away']['name']) . '</span>' . s218_event_close($e);
        };
        $left = array_filter($group['items'], fn ($e) => $e['state'] !== 'ns');
        $right = array_filter($group['items'], fn ($e) => $e['state'] === 'ns');
        $side = fn (array $set, string $none) => $set ? implode('', array_map($line, array_slice($set, 0, 5))) . (count($set) > 5 ? '<p>và ' . (count($set) - 5) . ' trận nữa</p>' : '') : '<p>' . $none . '</p>';
        $name = esc_html($group['league']['name']);
        $html .= '<section class="s218-half"><h3>' . ($group['league']['url'] !== '' ? '<a href="' . esc_url($group['league']['url']) . '">' . $name . '</a>' : $name) . '</h3><div class="s218-half-day">' . $side($left, 'Chưa trận nào đá') . '</div><div class="s218-half-night">' . $side($right, 'Không còn trận') . '</div></section>';
    }
    return $html;
}
