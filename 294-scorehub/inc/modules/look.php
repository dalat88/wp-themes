<?php
defined('ABSPATH') || exit;

function s207_cancel(string $big, string $small, string $class = ''): string
{
    return '<span class="' . esc_attr(trim('s207-cancel ' . $class)) . '"><svg viewBox="0 0 150 64" aria-hidden="true"><path d="M60 16q12-8 23 0t23 0 23 0 20 0M62 27q11-8 22 0t22 0 23 0 20 0M62 38q11-8 22 0t22 0 23 0 20 0M60 49q12-8 23 0t23 0 23 0 20 0"/><circle cx="32" cy="32" r="30"/><circle cx="32" cy="32" r="25"/></svg><b>' . esc_html($big) . '</b><small>' . esc_html($small) . '</small></span>';
}

function s207_mail_when(array $e): string
{
    $old = $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
    if ($e['state'] === 'live') {
        return $e['label'];
    }
    if ($e['state'] === 'off') {
        return 'Hoãn';
    }
    return $old ? s207_time('d/m/y', $e['ts']) : (s207_time('Y-m-d', $e['ts']) === s207_day() ? s207_time('H:i', $e['ts']) : s207_time('d/m', $e['ts']));
}

function s207_ui_event(array $e): string
{
    $line = fn (array $t) => '<span class="s207-mail-line' . ($t['win'] ? ' s207-mail-won' : '') . '">' . esc_html($t['name']) . '</span>';
    $score = $e['home']['score'] !== '' ? $e['home']['score'] . '-' . $e['away']['score'] : s207_time('H:i', $e['ts']);
    $under = $e['home']['score'] !== '' || s207_mail_when($e) !== $score ? s207_mail_when($e) : 'giờ đá';
    return s207_event_open($e, 's207-mail') . '<span class="s207-mail-lines">' . $line($e['home']) . $line($e['away']) . '</span><span class="s207-mail-ring"><b>' . esc_html($score) . '</b><small>' . esc_html($under) . '</small></span>' . s207_event_close($e);
}

function s207_stamp_card(array $land): string
{
    $e = $land['event'];
    $l = $e['league'];
    $face = s207_league_mark($l) ?: s207_icon('cup', 56);
    $line = fn (array $t) => '<span' . ($t['win'] ? ' class="s207-postage-won"' : '') . '>' . esc_html($t['name']) . '</span>';
    return '<div class="s207-postage-shade">' . s207_event_open($e, 's207-postage') . '<span class="s207-postage-face">' . $face . '</span>' . s207_cancel(s207_mail_when($e), $e['state'] === 'ft' ? 'xong' : ($e['state'] === 'live' ? 'đang đá' : 'sắp đá'), 's207-postage-mark')
        . '<span class="s207-postage-land">' . esc_html($l['country'] !== '' ? $l['country'] : 'Quốc tế') . ' <small>' . $land['count'] . ' trận</small></span><strong class="s207-postage-score">' . esc_html($e['home']['score'] !== '' ? $e['home']['score'] . '-' . $e['away']['score'] : 'vs') . '</strong><span class="s207-postage-teams">' . $line($e['home']) . $line($e['away']) . '</span>' . s207_event_close($e) . '</div>';
}

function s207_lands(array $events): array
{
    $lands = array();
    foreach (s207_event_groups($events) as $group) {
        $key = $group['league']['country'];
        usort($group['items'], fn ($a, $b) => array($b['hot'], $a['ts']) <=> array($a['hot'], $b['ts']));
        $lands[$key] ??= array('event' => $group['items'][0], 'count' => 0);
        $lands[$key]['count'] += count($group['items']);
    }
    return array_values($lands);
}

function s207_ui_post(array $p): string
{
    return '<article class="s207-letter"><p>' . esc_html($p['cat']) . '</p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><time datetime="' . esc_attr(s207_time('c', $p['ts'])) . '">Gửi ngày ' . esc_html(s207_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s207_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s207-canvas-head">' . s207_crumbs() . '<h1 class="s207-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s207-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '<span class="s207-canvas-stamp" aria-hidden="true"></span></header>';
}

function s207_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    $mark = s207_league_mark($l);
    return '<header class="s207-grouping-head"><h3 class="s207-grouping-name">' . $name . '</h3><span class="s207-grouping-count">' . esc_html(($l['country'] !== '' ? $l['country'] . ', ' : '') . count($group['items']) . ' trận') . '</span>' . ($mark !== '' ? '<span class="s207-grouping-stamp">' . $mark . '</span>' : '') . '</header>';
}

function s207_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s207-zone-' . $r['zone'][0] . '"' : '') . '><td class="s207-rank-no"><span>' . (int) $r['rk'] . '</span></td><th scope="row">' . s207_who($r['team']) . '</th><td class="s207-rank-points">' . (int) $r['pts'] . '</td><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s207-large">' . (int) $r['w'] . '</td><td class="s207-large">' . (int) $r['d'] . '</td><td class="s207-large">' . (int) $r['l'] . '</td><td class="s207-large">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? '<td class="s207-large">' . s207_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s207-scroller"><table class="s207-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">Số</abbr></th><th scope="col">Đội</th><th scope="col">Điểm</th><th scope="col">Trận</th>' . ($wide ? '<th scope="col" class="s207-large">Thắng</th><th scope="col" class="s207-large">Hòa</th><th scope="col" class="s207-large">Thua</th><th scope="col" class="s207-large">Bàn</th>' : '') . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s207-large">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}
