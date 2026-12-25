<?php
defined('ABSPATH') || exit;

const S295_ELEVEN = array(1542 => array('vn', 340), 1564 => array('th', 296), 1546 => array('sg', 368), 1538 => array('my', 278), 1571 => array('id', 274), 1555 => array('ph', 765), 1543 => array('kh', 410), 1556 => array('mm', 588), 1558 => array('la', 647), 5537 => array('', 0), 5538 => array('', 0));

function s295_ui_event(array $e): string
{
    $side = fn (array $t, string $at) => '<span class="s295-wave-team s295-wave-' . $at . ($t['win'] ? ' s295-wave-won' : '') . '">' . s295_logo($t, 28) . '<span>' . esc_html($t['name']) . '</span></span>';
    $when = $e['state'] === 'live' || $e['state'] === 'off' ? $e['label'] : s295_time($e['ts'] < strtotime('-200 days') ? 'd/m/Y' : 'd/m', $e['ts']);
    return s295_event_open($e, 's295-wave') . '<time class="s295-wave-time" datetime="' . esc_attr(s295_time('c', $e['ts'])) . '"><b>' . s295_time('H:i', $e['ts']) . '</b> ' . esc_html($when) . '</time>' . $side($e['home'], 'home') . '<b class="s295-wave-mid">' . esc_html($e['home']['score'] === '' ? 'gặp' : s295_event_score($e, '-')) . '</b>' . $side($e['away'], 'away') . '<small class="s295-wave-note">' . s295_league_mark($e['league']) . '<span>' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s295_small_first((string) preg_replace('/ lượt$/u', '', $e['round'])) : '')) . '</span></small>' . s295_event_close($e);
}

function s295_ui_post(array $p): string
{
    return '<article class="s295-letter"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . ' <time datetime="' . esc_attr(s295_time('c', $p['ts'])) . '">' . s295_time('d/m/Y', $p['ts']) . '</time></p></article>';
}

function s295_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s295-sheetpage-head"><span class="s295-sun" aria-hidden="true"></span>' . s295_crumbs() . '<h1 class="s295-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s295-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s295_cup_path(array $events, int $id): array
{
    $last = null;
    $seen = 0;
    foreach ($events as $e) {
        if ($e['state'] === 'ft' && ($e['home']['id'] === $id || $e['away']['id'] === $id)) {
            $last = $e;
            $seen++;
        }
    }
    if (!$last) {
        return array(9, 'Chưa có trận nào');
    }
    if ($last['round'] === 'Chung kết') {
        $sum = 0;
        foreach ($events as $e) {
            if ($e['round'] === 'Chung kết' && $e['home']['score'] !== '') {
                $sum += ((int) $e['home']['score'] - (int) $e['away']['score']) * ($e['home']['id'] === $id ? 1 : -1);
            }
        }
        return $sum > 0 ? array(0, 'Vô địch') : ($sum < 0 ? array(1, 'Á quân') : array(1, 'Vào chung kết'));
    }
    return $last['round'] === 'Bán kết' ? array(2, 'Vào bán kết') : ($seen > 2 ? array(3, 'Dừng ở vòng bảng') : array(4, 'Dừng ở vòng loại'));
}

function s295_boat(array $team, string $flag, string $line, int $week): string
{
    $sail = $flag !== '' ? s295_flag($flag . '.svg', $team['name']) : s295_logo($team, 92);
    $body = '<span class="s295-boat-sail">' . $sail . '</span><svg class="s295-boat-hull" viewBox="0 0 200 62" aria-hidden="true"><path class="s295-boat-wood" d="M2 8q10 4 18 4h160q8 0 18-8-4 54-44 54H48Q10 58 2 8z"/><path class="s295-boat-trim" d="M5 17q8 3 16 3h158q8 0 16-6l-1 6q-8 6-16 6H22q-8 0-15-3z"/><circle cx="178" cy="36" r="8" fill="#ffffff"/><circle cx="180" cy="36" r="4" fill="#0b2c33"/></svg><b>' . esc_html($team['name']) . '</b><span class="s295-boat-line">' . esc_html($line) . '</span><small>' . ($week ? 'Sắp đá ' . $week . ' trận' : 'Chưa có lịch gần') . '</small>';
    return '<li>' . ($team['url'] !== '' ? '<a class="s295-boat" href="' . esc_url($team['url']) . '">' . $body . '</a>' : '<div class="s295-boat">' . $body . '</div>') . '</li>';
}

function s295_raft(array $table, int $max = 5): string
{
    if (!$table['items']) {
        return '';
    }
    $rows = '';
    foreach (array_slice($table['items'][0]['rows'], 0, $max) as $r) {
        $rows .= '<li>' . s295_who($r['team']) . '<b>' . (int) $r['pts'] . '</b></li>';
    }
    $l = $table['league'];
    return '<section class="s295-raft"><h3>' . s295_league_mark($l) . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name'])) . '</h3><ol>' . $rows . '</ol></section>';
}
