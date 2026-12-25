<?php
defined('ABSPATH') || exit;

function s282_bridge_ready(int $max): void
{
    $top = array_flip(S282_SITE['top_leagues']);
    $items = array_values(array_filter(s282_fb_hot(1000)['items'], fn ($e) => $e['state'] === 'ns' && $e['ts'] < s282_day_ts(s282_day(8))));
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']));
    S282_Feed::many(array_merge(array(s282_fb_path('fixtures', s282_day(-1)), s282_fb_path('odds', s282_day(-1))), array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', array_slice($items, 0, $max))));
}

function s282_bridge_next(array $skip, int $max): array
{
    $list = s282_fb_hot(1000);
    $top = array_flip(S282_SITE['top_leagues']);
    $items = array_values(array_filter($list['items'], fn ($e) => $e['state'] === 'ns' && !in_array($e['id'], $skip, true)));
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, $a['ts'], -$a['hot']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, $b['ts'], -$b['hot']));
    $items = array_slice($items, 0, $max);
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s282_list($items, $list);
}

function s282_bridge_spans(array $m, int $max): array
{
    $home = $m['event']['home']['id'];
    $out = array();
    foreach (s282_event_pick($m['h2h'], 'ft') as $e) {
        if ($e['home']['score'] === '' || count($out) >= $max) {
            continue;
        }
        $same = $e['home']['id'] === $home;
        $a = (int) $e[$same ? 'home' : 'away']['score'];
        $b = (int) $e[$same ? 'away' : 'home']['score'];
        $won = $e['home']['win'] ? ($same ? 'home' : 'away') : ($e['away']['win'] ? ($same ? 'away' : 'home') : 'draw');
        $out[] = array('a' => $a, 'b' => $b, 'won' => $won, 'ts' => $e['ts'], 'league' => $e['league']['name'], 'at' => $e['home']['name']);
    }
    return array_reverse($out);
}

function s282_bridge_span(array $s): string
{
    $goals = $s['a'] + $s['b'];
    $top = 124 - 2 * min(8, $goals) * 14;
    $name = s282_time('d/m/Y', $s['ts']) . ', ' . $s['league'] . ', sân ' . $s['at'] . ': ' . $s['a'] . '-' . $s['b'];
    return '<li class="s282-arch-' . $s['won'] . '"><svg viewBox="0 -28 120 154" role="img" aria-label="' . esc_attr($name) . '"><title>' . esc_html($name) . '</title><path class="s282-arch-fill" d="M8 124Q60 ' . $top . ' 112 124z"/><path class="s282-arch-line" d="M8 124Q60 ' . $top . ' 112 124" fill="none"/><path class="s282-arch-deck" d="M0 124h120"/><text x="60" y="' . (114 - min(8, $goals) * 14) . '">' . $s['a'] . '-' . $s['b'] . '</text></svg><p><time datetime="' . esc_attr(s282_time('Y-m-d', $s['ts'])) . '">' . s282_time('Y', $s['ts']) . '</time><small>' . $goals . ' bàn</small></p></li>';
}

function s282_bridge_sum(array $m): string
{
    $n = s282_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    $x = 0;
    $bar = '';
    foreach (array('home', 'draw', 'away') as $key) {
        $w = 1000 * $n[$key] / $n['all'];
        $bar .= $n[$key] ? '<rect class="s282-tide-' . $key . '" x="' . round($x, 1) . '" width="' . round(max(1, $w - 4), 1) . '" height="14"/>' : '';
        $x += $w;
    }
    $side = fn (string $key, string $name) => '<p class="s282-tide-' . $key . '"><b>' . $n[$key] . '</b> ' . esc_html($name) . '</p>';
    return '<div class="s282-tide"><svg viewBox="0 0 1000 14" preserveAspectRatio="none" aria-hidden="true">' . $bar . '</svg><div>' . $side('home', $m['event']['home']['name'] . ' thắng') . $side('draw', 'hoà') . $side('away', $m['event']['away']['name'] . ' thắng') . '</div></div>';
}

function s282_bridge_body(array $m, int $max): string
{
    $spans = s282_bridge_spans($m, $max);
    return $spans ? '<ol class="s282-arches s282-arches-' . count($spans) . '">' . implode('', array_map('s282_bridge_span', $spans)) . '</ol>' : '';
}

function s282_bridge(array $m, int $max, bool $large = false): string
{
    $e = $m['event'];
    $n = s282_h2h_count($m);
    $body = s282_bridge_body($m, $max);
    $bank = fn (string $side) => '<div class="s282-bank s282-bank-' . $side . '">' . s282_logo($e[$side], $large ? 72 : 44) . '<b>' . ($e[$side]['url'] !== '' ? '<a href="' . esc_url($e[$side]['url']) . '">' . esc_html($e[$side]['name']) . '</a>' : esc_html($e[$side]['name'])) . '</b></div>';
    $title = esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']);
    $when = $e['league']['name'] . ', ' . s282_time('H:i', $e['ts']) . ' ' . mb_strtolower(s282_weekday(s282_time('Y-m-d', $e['ts']))) . ' ' . s282_time('d/m', $e['ts']);
    return '<article class="s282-bridge' . ($large ? ' s282-bridge-large' : '') . '"><header><h2>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h2><p>' . esc_html($when) . '</p></header><div class="s282-crossing">' . $bank('home') . ($body !== '' ? $body : '<p class="s282-ferry">Nguồn chưa ghi lần gặp nào trước đây của hai đội.</p>') . $bank('away') . '</div>' . s282_bridge_sum($m)
        . ($large && $n['all'] ? '<p class="s282-bridge-read">Đọc từ trái sang phải là từ cũ tới mới. Vòm càng cao thì trận càng nhiều bàn. Số bên trái luôn là bàn của ' . esc_html($e['home']['name']) . '. Trung bình ' . s282_number($n['goals'] / $n['all'], 1) . ' bàn một trận.</p>' : '') . '</article>';
}

function s282_h2h(array $m, int $max = 8): string
{
    $n = s282_h2h_count($m);
    if (!$n['all']) {
        return '';
    }
    return '<div class="s282-h2h">' . s282_bridge_body($m, 10) . s282_bridge_sum($m) . '<div class="s282-grouping-list">' . implode('', array_map('s282_ui_event', array_slice(s282_event_pick($m['h2h'], 'ft'), 0, $max))) . '</div></div>';
}

function s282_ui_event(array $e): string
{
    $goal = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (string $side) => '<span class="s282-ford-team s282-ford-' . $side . ($e[$side]['win'] ? ' s282-ford-won' : '') . '">' . s282_logo($e[$side], 26) . '<span>' . esc_html($e[$side]['name']) . '</span></span>';
    $year = $e['ts'] < s282_day_ts(s282_day(-180));
    $note = match ($e['state']) {
        'ns' => s282_time('d/m', $e['ts']),
        'ft' => s282_time($year ? 'd/m/Y' : 'd/m', $e['ts']),
        default => $e['label'],
    };
    return s282_event_open($e, 's282-ford') . $team('home') . '<span class="s282-ford-arch"><b>' . esc_html($goal ? $e['home']['score'] . '-' . $e['away']['score'] : ($e['state'] === 'ns' ? s282_time('H:i', $e['ts']) : '?')) . '</b><small>' . esc_html($note) . '</small></span>' . $team('away') . s282_event_close($e);
}

function s282_ui_post(array $p): string
{
    return '<article class="s282-buoy"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '<time datetime="' . esc_attr(s282_time('c', $p['ts'])) . '">' . esc_html(($p['cat'] !== '' ? $p['cat'] . ', ' : '') . s282_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s282_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s282-sheetpage-head"><div class="s282-sheetpage-bank">' . s282_crumbs() . '<h1 class="s282-sheetpage-title">' . esc_html($title) . '</h1></div><div class="s282-sheetpage-far">' . ($lead !== '' ? '<p class="s282-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s282_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    if (!$group['rows']) {
        return '';
    }
    $list = $max ? array_slice($group['rows'], 0, $max) : $group['rows'];
    $top = max(1, ...array_map(fn ($r) => max((int) $r['gf'], (int) $r['ga']), $group['rows']));
    $rows = '';
    foreach ($list as $r) {
        $gf = 90 * (int) $r['gf'] / $top;
        $ga = 90 * (int) $r['ga'] / $top;
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s282-zone-' . $r['zone'][0] . '"' : '') . '><td class="s282-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s282_who($r['team'], 26) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s282-large">' . (int) $r['w'] . '</td><td class="s282-large">' . (int) $r['d'] . '</td><td class="s282-large">' . (int) $r['l'] . '</td><td class="s282-large s282-balance"><span>' . (int) $r['ga'] . '</span><svg viewBox="0 0 184 14" aria-hidden="true"><rect class="s282-balance-lost" x="' . round(90 - $ga, 1) . '" y="1" width="' . round($ga, 1) . '" height="12"/><rect class="s282-balance-made" x="94" y="1" width="' . round($gf, 1) . '" height="12"/></svg><span>' . (int) $r['gf'] . '</span></td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s282-rank-points">' . (int) $r['pts'] . '</td></tr>';
    }
    return '<div class="s282-slider"><table class="s282-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col">Hạng</th><th scope="col">Đội</th><th scope="col">Trận</th>'
        . ($wide ? '<th scope="col" class="s282-large">Thắng</th><th scope="col" class="s282-large">Hoà</th><th scope="col" class="s282-large">Thua</th><th scope="col" class="s282-large">Bàn thua | Bàn thắng</th>' : '')
        . '<th scope="col">Hiệu số</th><th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s282_match_stats(array $m): string
{
    $html = '';
    foreach ($m['stats'] as $s) {
        $a = (float) str_replace('%', '', $s['home']);
        $b = (float) str_replace('%', '', $s['away']);
        $max = max(0.01, abs($a) + abs($b));
        $l = 296 * abs($a) / $max;
        $r = 296 * abs($b) / $max;
        $html .= '<div class="s282-ebb"><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><svg viewBox="0 0 600 10" preserveAspectRatio="none" aria-hidden="true"><rect class="s282-tide-home" x="' . round(298 - $l, 1) . '" width="' . round($l, 1) . '" height="10"/><rect class="s282-tide-away" x="302" width="' . round($r, 1) . '" height="10"/></svg></div>';
    }
    return $html;
}

function s282_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s282-meet-bank">' . s282_logo($t, 76) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s282_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s282-meet s282-is-' . $e['state'] . '"><p class="s282-meet-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p>' . $side($e['home']) . '<div class="s282-meet-arch"><strong>' . esc_html($e['home']['score'] === '' ? s282_time('H:i', $e['ts']) : $e['home']['score'] . '-' . $e['away']['score']) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s282_day_label(s282_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '<p class="s282-meet-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}
