<?php
defined('ABSPATH') || exit;

const S296_AGES = array('u17' => array('U17', 'Hạt giống', '1[5-7]'), 'u20' => array('U20', 'Cây non', '1[89]|20'), 'u23' => array('U23', 'Cây trưởng thành', '2[1-3]'));

function s296_age(array $e): string
{
    foreach (array($e['league']['name'], $e['home']['name'] . ' ' . $e['away']['name']) as $text) {
        foreach (S296_AGES as $key => [, , $match]) {
            if (preg_match('/\bU ?(?:' . $match . ')\b/iu', $text)) {
                return $key;
            }
        }
    }
    return preg_match('/primavera/i', $e['league']['name']) ? 'u20' : 'u23';
}

function s296_plant(string $key, int $size = 220): string
{
    $leaf = fn (int $x, int $y, int $turn, string $tone, float $big = 1) => '<path fill="' . $tone . '" transform="translate(' . $x . ' ' . $y . ') rotate(' . $turn . ') scale(' . $big . ')" d="M0 0C8-26 34-34 58-26 52-2 28 12 0 0z"/>';
    $root = fn (string $d, float $w) => '<path fill="none" stroke="#f0dcc0" stroke-width="' . $w . '" stroke-linecap="round" d="' . $d . '"/>';
    $art = array(
        'u17' => $root('M110 206v30M110 214l-12 14M110 216l13 12', 2.5) . '<ellipse cx="110" cy="200" rx="15" ry="11" fill="#e9c27b" transform="rotate(-18 110 200)"/><path d="M110 192c-2-18 0-28 0-44" fill="none" stroke="#5b9a35" stroke-width="6" stroke-linecap="round"/>' . $leaf(110, 150, -6, '#6fae3f', .62) . $leaf(110, 150, -118, '#8cc65b', .5),
        'u20' => $root('M110 176v52M110 186l-26 24M110 190l28 22M110 206l-16 24M110 208l18 22', 3.5) . '<path d="M110 178C108 130 112 100 110 62" fill="none" stroke="#4d8a2c" stroke-width="7" stroke-linecap="round"/>' . $leaf(110, 148, -10, '#6fae3f') . $leaf(110, 136, -138, '#5b9a35') . $leaf(110, 112, -18, '#8cc65b', .9) . $leaf(110, 100, -130, '#7bb84b', .9) . $leaf(110, 68, -40, '#6fae3f', .75) . $leaf(110, 66, -108, '#8cc65b', .7),
        'u23' => $root('M110 176v56M108 180 64 218M112 180l46 36M108 190l-22 42M112 190l24 42M72 211l-26 6M150 210l26 8', 5) . '<path fill="#7f5539" d="M98 180c4-30 4-50 2-76h20c-2 26-2 46 4 76z"/><path d="M110 120 82 92M112 112l30-26" stroke="#7f5539" stroke-width="7" stroke-linecap="round"/><circle cx="72" cy="82" r="36" fill="#4d8a2c"/><circle cx="148" cy="80" r="38" fill="#5b9a35"/><circle cx="110" cy="52" r="44" fill="#6fae3f"/><circle cx="108" cy="92" r="30" fill="#5b9a35"/><g fill="#f28ab2"><circle cx="66" cy="70" r="7"/><circle cx="92" cy="38" r="7"/><circle cx="128" cy="50" r="7"/><circle cx="158" cy="76" r="7"/><circle cx="106" cy="84" r="7"/><circle cx="140" cy="98" r="7"/><circle cx="78" cy="102" r="7"/></g>',
    )[$key];
    return '<svg class="s296-plant" width="' . $size . '" height="' . $size . '" viewBox="0 0 220 240" aria-hidden="true">' . $art . '</svg>';
}

function s296_ui_event(array $e): string
{
    $leaf = fn (array $t, string $at) => '<span class="s296-vine-leaf s296-vine-' . $at . ($t['win'] ? ' s296-vine-won' : '') . '">' . s296_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    $when = $e['state'] === 'live' || $e['state'] === 'off' ? $e['label'] : s296_time('H:i', $e['ts']);
    return s296_event_open($e, 's296-vine') . $leaf($e['home'], 'home') . '<b class="s296-vine-bud">' . esc_html($e['home']['score'] === '' ? $when : s296_event_score($e, '-')) . '</b>' . $leaf($e['away'], 'away') . '<small class="s296-vine-note"><span>' . esc_html($e['league']['name']) . '</span> <time datetime="' . esc_attr(s296_time('c', $e['ts'])) . '">' . esc_html(($e['home']['score'] === '' ? '' : $when . ', ') . s296_time($e['ts'] < strtotime('-200 days') ? 'd/m/Y' : 'd/m', $e['ts'])) . '</time></small>' . s296_event_close($e);
}

function s296_ui_post(array $p): string
{
    return '<article class="s296-packet"><p>' . esc_html($p['cat']) . '</p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><time datetime="' . esc_attr(s296_time('c', $p['ts'])) . '">' . s296_time('d/m/Y', $p['ts']) . '</time></article>';
}

function s296_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s296-folio-head"><div class="s296-folio-pot" aria-hidden="true">' . s296_plant('u20', 150) . '</div><div class="s296-folio-words">' . s296_crumbs() . '<h1 class="s296-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s296-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s296_last_final(int $league, int $season): array
{
    $list = s296_fb_league($league, $season);
    $set = array_values(array_filter($list['items'], fn ($e) => $e['round'] === 'Chung kết' && $e['state'] === 'ft' && $e['home']['score'] !== ''));
    if (!$set) {
        return array();
    }
    $e = end($set);
    $pens = preg_match('/^Luân lưu (\d+)-(\d+)/u', $e['note'], $m) ? $m[1] - $m[2] : 0;
    $gap = (int) $e['home']['score'] - (int) $e['away']['score'] ?: $pens;
    return $gap ? array('won' => $e[$gap > 0 ? 'home' : 'away'], 'lost' => $e[$gap > 0 ? 'away' : 'home'], 'ts' => $e['ts'], 'note' => $pens ? mb_strtolower($e['note']) : '', 'league' => $list['league']) : array();
}
