<?php
defined('ABSPATH') || exit;

function s181_stage_vi(string $text): string
{
    return trim(strtr($text, array('Grand Chung kết' => 'Chung kết tổng', 'Upper Bracket' => 'Nhánh thắng', 'Lower Bracket' => 'Nhánh thua', 'kếts' => 'kết', 'Group Stage' => 'Vòng bảng', 'Regular Season' => 'Vòng chính', 'Swiss Stage' => 'Vòng Thuỵ Sĩ', 'Group ' => 'Bảng ', 'Playoffs' => 'Vòng loại trực tiếp')));
}

function s181_tag(array $team): string
{
    $code = trim((string) $team['code']) ?: s181_initials((string) $team['name']);
    return '<i class="s181-chip" aria-hidden="true">' . esc_html(mb_strtoupper(mb_substr($code, 0, 4))) . '</i>';
}

function s181_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s181-stream-team' . ($t['win'] ? ' s181-stream-won' : '') . '">' . s181_tag($t) . '<span>' . esc_html(trim($t['name'])) . '</span><b>' . esc_html((string) $t['score'] === '' ? '·' : (string) $t['score']) . '</b></span>';
    $note = implode(', ', array_filter(array($e['format'] ?? '', s181_stage_vi($e['round'] !== '' ? $e['round'] : ($e['stage'] ?? '')))));
    return s181_event_open($e, 's181-stream s181-hue-' . ($e['game'] ?? ''))
        . '<span class="s181-stream-when"><b>' . esc_html(s181_time('H:i', $e['ts'])) . '</b><small>' . esc_html(in_array($e['state'], array('ns', 'ft'), true) ? s181_time('d/m', $e['ts']) : $e['label']) . '</small></span>'
        . '<span class="s181-stream-teams">' . $side($e['home']) . $side($e['away']) . '</span>'
        . '<span class="s181-stream-note"><span class="s181-stream-league"><b>' . esc_html(S181_GAMES[$e['game'] ?? ''][1] ?? 'Esports') . '</b> ' . esc_html($e['league']['name']) . ($note !== '' ? ', ' : '') . '</span>' . esc_html($note) . '</span>'
        . s181_event_close($e);
}

function s181_ui_post(array $p): string
{
    return '<article class="s181-slot"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s181_time('c', $p['ts'])) . '">' . esc_html(s181_time('d/m', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><span>' . esc_html($p['cat']) . '</span></a></article>';
}

function s181_group_head(array $group): string
{
    $first = $group['items'][0];
    $l = $group['league'];
    return '<header class="s181-assembly-head s181-hue-' . esc_attr($first['game'] ?? 'all') . '"><h3 class="s181-assembly-name">' . esc_html($l['name']) . ' <small>' . esc_html(s181_stage_vi($first['stage'] ?? '')) . '</small></h3><span class="s181-assembly-count">' . esc_html($l['country']) . ', ' . count($group['items']) . ' trận</span></header>';
}

function s181_bars(): string
{
    $html = '';
    foreach (array_keys(S181_GAMES) as $game) {
        $html .= '<i class="s181-hue-' . esc_attr($game) . '"></i>';
    }
    return '<div class="s181-bars" aria-hidden="true">' . $html . '</div>';
}

function s181_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s181-canvas-head">' . s181_crumbs() . '<div class="s181-canvas-top"><h1 class="s181-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s181-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' . s181_bars() . '</header>';
}

function s181_screens(array $today, array $next, array $past): array
{
    $set = array();
    foreach (array_keys(S181_GAMES) as $game) {
        $mine = fn (array $items) => array_values(array_filter($items, fn ($e) => $e['game'] === $game));
        $now = $mine($today);
        $live = s181_event_pick($now, 'live');
        $soon = array_merge(s181_event_pick($now, 'ns'), $mine($next));
        $done = $mine($past);
        $set[$game] = array('game' => $game, 'today' => count($now), 'live' => count($live), 'rows' => array_merge($live, array_slice($soon, 0, 5), array_slice($done, 0, 6)), 'soon' => count($soon));
    }
    uasort($set, fn ($a, $b) => array($b['live'], $b['today'], $b['soon'], count($b['rows'])) <=> array($a['live'], $a['today'], $a['soon'], count($a['rows'])));
    return array_values($set);
}

function s181_screen(array $s, int $rows, string $size): string
{
    $name = S181_GAMES[$s['game']][2];
    $head = '<header class="s181-monitor-head"><h2>' . esc_html($name) . '</h2><span>' . ($s['live'] ? '<em>' . $s['live'] . ' đang đấu</em>' : ($s['today'] ? $s['today'] . ' trận hôm nay' : 'hôm nay nghỉ')) . '</span></header>';
    $class = 's181-monitor s181-monitor-' . $size . ' s181-hue-' . esc_attr($s['game']);
    if (!$s['rows']) {
        return '<section class="' . $class . ' s181-monitor-off">' . $head . '<p class="s181-monitor-none">Không có tín hiệu. Nguồn chưa xếp trận nào của bộ môn này trong mười ngày qua và một tuần tới.</p></section>';
    }
    $e = $s['rows'][0];
    $team = fn (array $t) => '<span class="s181-prime-team' . ($t['win'] ? ' s181-stream-won' : '') . '">' . s181_tag($t) . '<b>' . esc_html(trim($t['name'])) . '</b></span>';
    $main = s181_event_open($e, 's181-prime-shot') . '<span class="s181-prime-league">' . esc_html(implode(', ', array_filter(array($e['league']['name'], s181_stage_vi($e['stage'] ?? ''), $e['format'] ?? '')))) . '</span><span class="s181-prime-duel">' . $team($e['home']) . '<strong>' . esc_html($e['state'] === 'ns' ? s181_time('H:i', $e['ts']) : s181_event_score($e, ':')) . '</strong>' . $team($e['away']) . '</span><span class="s181-prime-when">' . esc_html($e['state'] === 'ns' ? s181_day_label(s181_time('Y-m-d', $e['ts'])) : $e['label'] . ($e['state'] === 'ft' ? ', ' . s181_time('d/m', $e['ts']) : '')) . '</span>' . s181_event_close($e);
    $list = '';
    foreach (array_slice($s['rows'], 1, $rows) as $r) {
        $list .= '<li>' . s181_event_open($r, 's181-wire') . '<time>' . esc_html($r['state'] === 'ft' ? 'xong' : ($r['state'] === 'live' ? 'live' : s181_time(s181_time('Y-m-d', $r['ts']) === s181_day() ? 'H:i' : 'd/m', $r['ts']))) . '</time><span class="' . ($r['home']['win'] ? 's181-stream-won' : '') . '">' . esc_html(trim($r['home']['name'])) . '</span><b>' . esc_html($r['state'] === 'ns' ? 'gặp' : s181_event_score($r, ':')) . '</b><span class="' . ($r['away']['win'] ? 's181-stream-won' : '') . '">' . esc_html(trim($r['away']['name'])) . '</span>' . s181_event_close($r) . '</li>';
    }
    return '<section class="' . $class . '">' . $head . $main . ($list !== '' ? '<ul class="s181-wires">' . $list . '</ul>' : '') . '</section>';
}
