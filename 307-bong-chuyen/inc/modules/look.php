<?php
defined('ABSPATH') || exit;

const S177_LEAD = array(223, 251, 257, 151, 152, 25, 24, 132, 90);

function s177_event_groups(array $events): array
{
    $groups = array();
    foreach ($events as $e) {
        $key = $e['league']['id'];
        $groups[$key] ??= array('league' => $e['league'], 'items' => array());
        $groups[$key]['items'][] = $e;
    }
    $order = array_flip(S177_LEAD);
    uasort($groups, fn ($a, $b) => array($order[$a['league']['id']] ?? 99, -count($a['items'])) <=> array($order[$b['league']['id']] ?? 99, -count($b['items'])));
    return array_values($groups);
}

function s177_lead_events(array $events, int $max): array
{
    return array_slice(array_merge(array(), ...array_map(fn ($g) => $g['items'], s177_event_groups($events))), 0, $max);
}

function s177_ui_event(array $e): string
{
    $side = function (array $t, string $key): string {
        $dots = '';
        for ($i = 0; $t['score'] !== '' && $i < 3; $i++) {
            $dots .= '<i' . ($i < (int) $t['score'] ? ' class="s177-block-set"' : '') . '></i>';
        }
        return '<span class="s177-block-' . $key . ($t['win'] ? ' s177-block-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . ($t['score'] === '' ? '' : '<span class="s177-block-score"><b>' . esc_html((string) $t['score']) . '</b><em>' . $dots . '</em></span>') . '</span>';
    };
    $ball = $e['state'] === 'ns' ? s177_time('H:i', $e['ts']) : ($e['state'] === 'ft' ? 'Xong' : $e['label']);
    return s177_event_open($e, 's177-block')
        . '<span class="s177-block-top">' . esc_html(s177_time('d/m', $e['ts'])) . '<span>' . esc_html($e['league']['name']) . '</span></span>'
        . $side($e['home'], 'up') . '<span class="s177-block-ball">' . esc_html($ball) . '</span>' . $side($e['away'], 'down')
        . s177_event_close($e);
}

function s177_ball_art(int $seed): string
{
    return '<svg class="s177-ball-art s177-ball-' . $seed % 3 . '" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="96"/><path d="M100 100C56 96 22 66 18 50A96 96 0 0 1 100 4C82 30 78 66 100 100zM100 100c22-40 62-52 88-48a96 96 0 0 1 0 92c-22-30-52-48-88-44zM100 100c22 34 22 70 0 96a96 96 0 0 1-82-46c36 4 66-14 82-50z"/><path class="s177-ball-seam" d="M74 98C46 88 30 70 26 40M86 76C70 52 72 28 80 8M112 84c24-28 52-32 78-24M118 102c30-2 54 14 70 40M106 114c18 28 16 56 8 80M92 112c-14 26-40 42-72 42"/></svg>';
}

function s177_ui_post(array $p): string
{
    return '<article class="s177-spike"><a href="' . esc_url($p['url']) . '">' . s177_ball_art((int) $p['id']) . '<span class="s177-spike-cat">' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s177_time('c', $p['ts'])) . '">' . esc_html(s177_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s177_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s177-view-head s177-ahead">' . s177_ball_art(1) . '<div><h1 class="s177-view-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s177-view-lead">' . esc_html($lead) . '</p>' : '') . $side . s177_crumbs() . '</div></header>';
}

function s177_set_tally(array $done): string
{
    $sum = array('3-0' => 0, '3-1' => 0, '3-2' => 0);
    foreach ($done as $e) {
        $s = array((int) $e['home']['score'], (int) $e['away']['score']);
        $key = max($s) . '-' . min($s);
        if (isset($sum[$key])) {
            $sum[$key]++;
        }
    }
    $all = array_sum($sum);
    $html = '';
    foreach ($all ? $sum : array() as $key => $n) {
        $html .= '<li><b>' . $key . '</b><meter min="0" max="' . $all . '" value="' . $n . '">' . $n . '</meter><span>' . $n . ' trận</span></li>';
    }
    return $html === '' ? '' : '<ul class="s177-tally">' . $html . '</ul>';
}

function s177_hours(array $events): string
{
    $slots = array_fill_keys(array('Trước 12h', '12h đến 18h', '18h đến 22h', 'Sau 22h'), 0);
    foreach ($events as $e) {
        $h = (int) s177_time('G', $e['ts']);
        $slots[$h < 12 ? 'Trước 12h' : ($h < 18 ? '12h đến 18h' : ($h < 22 ? '18h đến 22h' : 'Sau 22h'))]++;
    }
    $html = '';
    foreach ($slots as $name => $n) {
        $html .= '<li><b>' . $n . '</b><span>' . esc_html($name) . '</span></li>';
    }
    return $events ? '<ul class="s177-hours">' . $html . '</ul>' : '';
}

function s177_groups(array $events, int $max = 0): string
{
    $html = '';
    foreach (s177_event_groups($events) as $i => $group) {
        if ($max && $i >= $max) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $list = '<div class="s177-grouping-list">' . implode('', array_map('s177_ui_event', $group['items'])) . '</div>';
        $html .= $i < 8
            ? '<section class="s177-grouping" data-group>' . s177_group_head($group) . $list . '</section>'
            : '<details class="s177-fold" data-group><summary><b>' . esc_html($group['league']['name']) . '</b><span>' . esc_html($group['league']['country']) . '</span><i>' . count($group['items']) . ' trận</i></summary>' . $list . '</details>';
    }
    return $html;
}
