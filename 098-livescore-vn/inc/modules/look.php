<?php
defined('ABSPATH') || exit;

function s202_minute(array $e): int
{
    if (preg_match('/(\d+)/', $e['label'], $m)) {
        return min(120, (int) $m[1]);
    }
    return 45;
}

function s202_strip_body(array $e, string $no = ''): string
{
    $side = fn (array $t) => '<span class="s202-stripe-team' . ($t['win'] ? ' s202-stripe-won' : '') . '">' . s202_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span><b>' . ($t['score'] === '' ? '' : esc_html((string) $t['score'])) . '</b></span>';
    $old = s202_is_old($e);
    $big = $e['state'] === 'live' ? $e['label'] : s202_time($old ? 'd/m' : 'H:i', $e['ts']);
    $small = match ($e['state']) {
        'live' => 'đang đá',
        'ns' => s202_time('d/m', $e['ts']),
        default => $old ? s202_time('Y', $e['ts']) : $e['label'],
    };
    return ($no !== '' ? '<span class="s202-stripe-no">' . esc_html($no) . '</span>' : '')
        . '<span class="s202-stripe-when"><b' . (preg_match('/\d/', $big) ? '' : ' class="s202-stripe-word"') . '>' . esc_html($big) . '</b><small>' . esc_html($small) . '</small></span>'
        . '<span class="s202-stripe-teams">' . $side($e['home']) . $side($e['away']) . '</span>';
}

function s202_is_old(array $e): bool
{
    return $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
}

function s202_ui_event(array $e): string
{
    return s202_event_open($e, 's202-stripe') . s202_strip_body($e) . ($e['note'] !== '' ? '<span class="s202-stripe-note">' . esc_html($e['note']) . '</span>' : '') . s202_event_close($e);
}

function s202_ui_post(array $p): string
{
    return '<article class="s202-logline"><time datetime="' . esc_attr(s202_time('c', $p['ts'])) . '">' . esc_html(s202_time('d/m H:i', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><span>' . esc_html($p['cat']) . '</span></article>';
}

function s202_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s202-folio-head"><div class="s202-folio-sky" aria-hidden="true"><i></i></div><div class="s202-folio-say">' . s202_crumbs() . '<h1 class="s202-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s202-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s202_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s202-pool-head"><span class="s202-pool-count">' . sprintf('%02d', count($group['items'])) . '</span><h3 class="s202-pool-name">' . $name . ($l['country'] !== '' ? ' <small>' . esc_html($l['country']) . '</small>' : '') . '</h3>' . s202_league_mark($l) . '</header>';
}

function s202_radar(array $events): string
{
    $grid = '';
    foreach (array(52 => "60'", 96 => "30'", 140 => "0'", 206 => '') as $r => $name) {
        $grid .= '<circle class="s202-radar-ring' . ($r === 140 ? ' s202-radar-edge' : '') . '" r="' . $r . '"/>' . ($name !== '' ? '<text class="s202-radar-mark" x="4" y="' . (-$r - 4) . '">' . $name . '</text>' : '');
    }
    foreach (range(0, 330, 30) as $a) {
        $c = cos(deg2rad($a));
        $s = sin(deg2rad($a));
        $grid .= '<line class="s202-radar-tick" x1="' . round(206 * $c, 1) . '" y1="' . round(206 * $s, 1) . '" x2="' . round(($a % 90 ? 198 : 12) * $c, 1) . '" y2="' . round(($a % 90 ? 198 : 12) * $s, 1) . '"/>';
    }
    $blips = '';
    foreach ($events as $i => $e) {
        $live = $e['state'] === 'live';
        $r = $live ? 14 + (90 - min(90, s202_minute($e))) / 90 * 126 : 152 + min(1, max(0, $e['ts'] - time()) / (10 * HOUR_IN_SECONDS)) * 42;
        $a = deg2rad(-70 + $i * 137.5);
        $x = round($r * cos($a), 1);
        $y = round($r * sin($a), 1);
        $mark = '<circle class="s202-blip-halo" cx="' . $x . '" cy="' . $y . '" r="17"/><circle class="s202-blip-dot" cx="' . $x . '" cy="' . $y . '" r="11"/><text x="' . $x . '" y="' . ($y + 4.2) . '" text-anchor="middle">' . ($i + 1) . '</text>';
        $class = 's202-blip' . ($live ? ' s202-blip-live' : '');
        $blips .= $e['url'] !== '' ? '<a class="' . $class . '" href="' . esc_url($e['url']) . '" data-blip="' . ($i + 1) . '" aria-label="' . esc_attr(s202_event_words($e)) . '">' . $mark . '</a>' : '<g class="' . $class . '" data-blip="' . ($i + 1) . '">' . $mark . '</g>';
    }
    return '<div class="s202-radar"><span class="s202-radar-sweep" aria-hidden="true"></span><svg viewBox="-212 -212 424 424" role="group" aria-label="Màn radar: càng gần tâm, trận càng gần hết giờ">' . $grid . $blips . '</svg></div>';
}

function s202_rack(array $events): string
{
    $html = '';
    foreach ($events as $i => $e) {
        $no = (string) ($i + 1);
        $html .= '<li>' . str_replace(' data-state=', ' data-blip="' . $no . '" data-state=', s202_event_open($e, 's202-stripe s202-stripe-rack')) . s202_strip_body($e, $no) . '<span class="s202-stripe-league">' . esc_html($e['league']['name']) . '</span>' . s202_event_close($e) . '</li>';
    }
    return '<ol class="s202-rack">' . $html . '</ol>';
}
