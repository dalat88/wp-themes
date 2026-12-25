<?php
defined('ABSPATH') || exit;

function s205_ui_event(array $e): string
{
    $name = fn (array $t) => $t['win'] ? '<mark>' . esc_html($t['name']) . '</mark>' : esc_html($t['name']);
    $has = $e['home']['score'] !== '';
    $old = $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
    $info = array_filter(array($e['state'] === 'live' ? '' : s205_time($old ? 'd/m/Y' : 'H:i', $e['ts']), $e['state'] === 'ns' || $e['state'] === 'ft' ? '' : $e['label'], str_replace('Hiệp 1: ', 'H1 ', $e['note'])));
    return s205_event_open($e, 's205-wire')
        . '<span class="s205-wire-name">' . $name($e['home']) . ' <i>–</i> ' . $name($e['away']) . '</span>'
        . '<span class="s205-wire-info">' . esc_html(implode('  ', $info)) . '</span>'
        . '<b class="s205-wire-sum">' . esc_html($has ? str_replace(' ', '', s205_event_score($e, '-')) : ($e['state'] === 'ns' ? '–' : '')) . '</b>'
        . s205_event_close($e);
}

function s205_ui_post(array $p): string
{
    return '<article class="s205-memo"><p><time datetime="' . esc_attr(s205_time('c', $p['ts'])) . '">' . esc_html(s205_time('d/m/Y H:i', $p['ts'])) . '</time><span>' . esc_html($p['cat']) . '</span></p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3></article>';
}

function s205_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s205-leaf-head"><div>' . s205_crumbs() . '<h1 class="s205-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s205-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><div class="s205-leaf-code" aria-hidden="true"><div class="s205-bars"></div><span>' . esc_html(s205_time('dmY Hi')) . '</span></div></header>';
}

function s205_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s205-family-head"><h3 class="s205-family-name">' . $name . '</h3><p class="s205-family-count">' . esc_html(($l['country'] !== '' ? $l['country'] . '  ' : '') . s205_time('d/m/Y', $group['items'][0]['ts'])) . '</p></header>';
}

function s205_groups(array $events, int $max = 0): string
{
    $html = '';
    foreach (s205_event_groups($events) as $i => $group) {
        if ($max && $i >= $max) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $n = s205_fb_totals(s205_event_pick($group['items'], 'ft'));
        $sum = $n['done'] ? '<dl class="s205-total"><dt>' . $n['done'] . ' trận xong, tổng bàn</dt><dd>' . $n['goals'] . '</dd></dl>' : '<dl class="s205-total"><dt>Số trận</dt><dd>' . count($group['items']) . '</dd></dl>';
        $html .= '<section class="s205-family" data-group>' . s205_group_head($group) . '<div class="s205-family-list">' . implode('', array_map('s205_ui_event', $group['items'])) . '</div>' . $sum . '</section>';
    }
    return $html;
}

function s205_first_bill(array $n, string $day, string $title): string
{
    $part = fn ($v) => $n['done'] ? round(100 * $v / $n['done']) . '%' : '0%';
    $rows = array(array('Trận đã xong', $n['done']), array('Chủ nhà thắng', $n['home'] . ' (' . $part($n['home']) . ')'), array('Hoà', $n['draw'] . ' (' . $part($n['draw']) . ')'), array('Khách thắng', $n['away'] . ' (' . $part($n['away']) . ')'), array('Từ 3 bàn trở lên', $n['over'] . ' trận'));
    $list = '';
    foreach ($rows as [$name, $value]) {
        $list .= '<div><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    $hits = '';
    foreach (array_slice($n['scores'], 0, 4, true) as $score => $times) {
        $hits .= '<li><b>' . esc_html((string) $score) . '</b> ' . $times . ' lần</li>';
    }
    return '<section class="s205-bill"><h1>' . esc_html($title) . '</h1><p class="s205-bill-day">' . esc_html(s205_weekday($day) . ' ' . s205_time('d/m/Y', s205_day_ts($day))) . '</p><dl class="s205-bill-rows">' . $list . '</dl><dl class="s205-bill-sum"><dt>Tổng bàn</dt><dd>' . $n['goals'] . '</dd></dl>' . ($hits !== '' ? '<p class="s205-bill-say">Tỷ số lặp lại nhiều nhất</p><ul class="s205-bill-hits">' . $hits . '</ul>' : '') . '<div class="s205-bars" aria-hidden="true"></div></section>';
}
