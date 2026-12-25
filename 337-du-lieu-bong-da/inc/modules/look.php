<?php
defined('ABSPATH') || exit;

function s191_call_no(array $e): string
{
    return ($e['league']['id'] !== '' ? $e['league']['id'] . '.' : '') . $e['id'];
}

function s191_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s191-slip-team' . ($t['win'] ? ' s191-slip-won' : '') . '">' . s191_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span><b>' . ($t['score'] === '' ? '' : esc_html((string) $t['score'])) . '</b></span>';
    $when = $e['state'] === 'ns' ? s191_time('H:i', $e['ts']) : $e['label'];
    return s191_event_open($e, 's191-slip')
        . '<span class="s191-slip-top"><b>' . esc_html($when) . '</b><span>' . esc_html($e['state'] === 'live' ? $e['note'] : s191_time('d/m', $e['ts'])) . '</span><code>' . esc_html(s191_call_no($e)) . '</code></span>'
        . $side($e['home']) . $side($e['away'])
        . s191_event_close($e);
}

function s191_ui_post(array $p): string
{
    return '<article class="s191-index"><a href="' . esc_url($p['url']) . '"><span class="s191-index-no"><b>' . esc_html(s191_initials($p['cat'])) . '</b><time datetime="' . esc_attr(s191_time('c', $p['ts'])) . '">' . esc_html(s191_time('d.m', $p['ts'])) . '<br>' . esc_html(s191_time('Y', $p['ts'])) . '</time></span><span class="s191-index-body"><h3>' . esc_html($p['title']) . '</h3><small>' . esc_html($p['cat']) . '</small></span></a></article>';
}

function s191_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s191-cluster-head s191-plate">' . s191_league_mark($l) . '<h3 class="s191-cluster-name">' . $name . '</h3><span class="s191-cluster-count">' . esc_html(trim($l['country'] . ' · ' . count($group['items']) . ' phiếu', ' ·')) . '</span></header>';
}

function s191_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s191-leaf-head s191-titlebit">' . s191_crumbs() . '<h1 class="s191-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s191-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s191_cabinet(array $events): string
{
    $n = array();
    foreach ($events as $e) {
        $n[$e['league']['id']] = ($n[$e['league']['id']] ?? 0) + 1;
    }
    $html = '';
    foreach (s191_top_leagues() as $id => $l) {
        $count = $n[$id] ?? 0;
        $html .= '<li><a class="s191-drawer" href="' . esc_url($l['url']) . '"><span class="s191-drawer-plate">' . s191_league_mark($l) . '<b>' . esc_html($l['name']) . '</b><small>Ngăn ' . esc_html((string) $id) . ' · ' . ($count ? $count . ' phiếu hôm nay' : 'hôm nay nghỉ') . '</small></span><i class="s191-drawer-pull"></i></a></li>';
    }
    return $html === '' ? '' : '<ul class="s191-cabinet">' . $html . '</ul>';
}

function s191_tray(array $events): string
{
    $html = '';
    foreach ($events as $i => $e) {
        $html .= '<li class="s191-tray-' . ($i % 4 + 1) . '"><span class="s191-tray-tab">' . s191_league_mark($e['league']) . esc_html($e['league']['name']) . '</span>' . s191_ui_event($e) . '</li>';
    }
    return '<ol class="s191-tray">' . $html . '</ol>';
}

function s191_register(array $n): string
{
    $d = max(1, $n['done']);
    $rows = array(
        array('Trận đã chốt', s191_number($n['done'])),
        array('Tổng số bàn', s191_number($n['goals'])),
        array('Bàn mỗi trận', s191_number($n['goals'] / $d, 2)),
        array('Chủ nhà thắng', round(100 * $n['home'] / $d) . '%'),
        array('Hoà', round(100 * $n['draw'] / $d) . '%'),
        array('Khách thắng', round(100 * $n['away'] / $d) . '%'),
        array('Hai đội cùng ghi', round(100 * $n['both'] / $d) . '%'),
        array('Tỷ số hay gặp nhất', (string) array_key_first($n['scores'])),
    );
    $html = '';
    foreach ($rows as [$name, $value]) {
        $html .= '<div><dt>' . esc_html($name) . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    return '<dl class="s191-register">' . $html . '</dl>';
}

function s191_shelf(array $cats): string
{
    $html = '';
    foreach ($cats as $c) {
        $rows = '';
        foreach (s191_posts(3, $c['slug']) as $p) {
            $rows .= '<li><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></li>';
        }
        $html .= $rows === '' ? '' : '<section class="s191-tutor"><h3><a href="' . esc_url($c['url']) . '">' . esc_html($c['name']) . '</a></h3><ul>' . $rows . '</ul><p>' . (int) $c['count'] . ' bài trong ngăn</p></section>';
    }
    return '<div class="s191-shelf">' . $html . '</div>';
}
