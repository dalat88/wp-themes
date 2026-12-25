<?php
defined('ABSPATH') || exit;

function s129_ui_event(array $e): string
{
    $score = s129_event_score($e);
    $open = $score === '–';
    $side = fn (array $t) => '<span class="s129-pass-team' . ($t['win'] ? ' s129-pass-won' : '') . '">' . s129_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span>' . ($open ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    $stub = $open ? s129_time('H:i', $e['ts']) : ($e['state'] === 'live' ? $e['label'] : s129_time('d/m', $e['ts']));
    $note = $e['state'] === 'ns' ? s129_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? 'đã diễn' : ($e['state'] === 'live' ? 'đang diễn' : $e['label']));
    return s129_event_open($e, 's129-pass') . '<span class="s129-pass-main">' . $side($e['home']) . $side($e['away']) . '</span><span class="s129-pass-stub"><b>' . esc_html($stub) . '</b><small>' . esc_html($note) . '</small></span>' . s129_event_close($e);
}

function s129_ui_post(array $p): string
{
    return '<article class="s129-turn"><a href="' . esc_url($p['url']) . '"><p>' . esc_html($p['cat']) . '</p><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s129_time('c', $p['ts'])) . '">' . esc_html(s129_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s129_club_link(array $club): string
{
    return $club['url'] !== '' ? '<a href="' . esc_url($club['url']) . '">' . esc_html($club['name']) . '</a>' : esc_html($club['name']);
}

function s129_limelight(array $items): string
{
    $top = max(1, (int) $items[0]['goals']);
    $html = '';
    foreach (array(1, 0, 2) as $i) {
        if (!isset($items[$i])) {
            continue;
        }
        $p = $items[$i];
        $goals = (int) $p['goals'];
        $tall = (int) round(70 + 190 * ($goals / $top) ** 1.4) - 14 * $i;
        $photo = $p['photo'] !== '' ? '<img class="s129-lit-photo" src="' . esc_url($p['photo']) . '" alt="" width="128" height="128" decoding="async">' : '<span class="s129-lit-photo s129-lit-none" aria-hidden="true">' . esc_html(mb_substr((string) $p['name'], 0, 1)) . '</span>';
        $html .= '<li class="s129-lit s129-lit-' . ($i + 1) . '"><svg class="s129-beam" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="M42 0h16l40 100H2z"/></svg>' . $photo . '<h3>' . esc_html($p['name']) . '</h3><p>' . s129_club_link($p['club']) . '</p><div class="s129-plinth"><svg width="100%" height="' . $tall . '" aria-hidden="true"><rect width="100%" height="100%"/></svg><p><b>' . $goals . '</b><span>bàn</span></p></div><span class="s129-lit-more">' . (int) $p['apps'] . ' trận, ' . (int) $p['assists'] . ' kiến tạo</span></li>';
    }
    return '<ol class="s129-limelight">' . $html . '</ol>';
}

function s129_trails(array $items, int $top, int $from): string
{
    $html = '';
    $wide = 20 * max(10, $top);
    foreach ($items as $i => $p) {
        $balls = '';
        for ($g = 0; $g < (int) $p['goals']; $g++) {
            $x = 10 + $g * 20;
            $balls .= '<circle cx="' . $x . '" cy="10" r="8"/><path d="M' . $x . ' 6l3.800 2.800-1.500 4.500h-4.600l-1.500-4.500z"/>';
        }
        $html .= '<li><span class="s129-pathway-no">' . ($from + $i) . '</span><span class="s129-pathway-who"><b>' . esc_html($p['name']) . '</b><small>' . s129_club_link($p['club']) . ', ' . (int) $p['apps'] . ' trận</small></span><svg viewBox="0 0 ' . $wide . ' 20" preserveAspectRatio="xMinYMid meet" aria-hidden="true">' . $balls . '</svg><b class="s129-pathway-sum">' . (int) $p['goals'] . '</b></li>';
    }
    return $html === '' ? '' : '<ol class="s129-trails">' . $html . '</ol>';
}

function s129_scorer_table(array $items): string
{
    return '<div class="s129-stage-page">' . s129_limelight($items) . '</div>' . s129_trails(array_slice($items, 3), (int) $items[0]['goals'], 4);
}

function s129_credits(array $races): array
{
    $all = array();
    foreach ($races as $list) {
        foreach ($list['items'] as $p) {
            if ((int) $p['goals'] > 3 && (int) $p['mins'] > 0) {
                $all[] = array('pace' => (int) $p['mins'] / (int) $p['goals'], 'league' => $list['league']['name']) + $p;
            }
        }
    }
    usort($all, fn ($a, $b) => $a['pace'] <=> $b['pace']);
    return array_slice($all, 0, 8);
}

function s129_top_next(int $max): array
{
    $top = array_flip(S129_SITE['top_leagues']);
    $items = array_values(array_filter(s129_fb_hot(1000)['items'], fn ($e) => $e['state'] === 'ns' && isset($top[$e['league']['id']])));
    usort($items, fn ($a, $b) => array(s129_time('Y-m-d', $a['ts']), -$a['hot']) <=> array(s129_time('Y-m-d', $b['ts']), -$b['hot']));
    return array_slice($items, 0, $max);
}

function s129_crowd(): string
{
    $d = 'M0 120V92';
    for ($i = 0; $i < 24; $i++) {
        $x = $i * 60;
        $y = 44 + crc32('ghế' . $i) % 22;
        $d .= 'L' . $x . ' ' . ($y + 48) . 'Q' . ($x + 4) . ' ' . ($y + 32) . ' ' . ($x + 20) . ' ' . ($y + 28) . 'C' . ($x + 6) . ' ' . ($y - 8) . ' ' . ($x + 54) . ' ' . ($y - 8) . ' ' . ($x + 40) . ' ' . ($y + 28) . 'Q' . ($x + 56) . ' ' . ($y + 32) . ' ' . ($x + 60) . ' ' . ($y + 48);
    }
    return $d . 'V120z';
}

function s129_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s129-sheetpage-head">' . s129_crumbs() . '<div class="s129-letters"><h1>' . esc_html($title) . '</h1></div>' . ($lead !== '' ? '<p class="s129-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}
