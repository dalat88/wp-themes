<?php
defined('ABSPATH') || exit;

const S299_MOVES = array(
    '4-3-3' => array(array(9, 170, 60), array(11, 170, -60), array(2, 240, -60)),
    '4-2-3-1' => array(array(8, 150, 50), array(10, 150, -50), array(5, 190, 0)),
    '4-4-2' => array(array(6, 190, -10), array(9, 190, 10), array(10, 130, 60)),
    '3-5-2' => array(array(5, 230, 0), array(9, 230, 0), array(10, 130, 50)),
    '3-4-3' => array(array(9, 140, 50), array(10, 140, 0), array(11, 140, -50)),
    '5-3-2' => array(array(10, 150, -95), array(11, 150, 95)),
    '4-1-4-1' => array(array(7, 190, 30), array(10, 190, -30), array(6, 90, 0)),
    '4-5-1' => array(array(6, 210, 30), array(10, 210, -30)),
);

function s299_spots(string $shape, bool $mirror = false): array
{
    $lines = S299_SHAPES[$shape][0];
    $spots = array();
    foreach ($lines as $i => $count) {
        for ($k = 1; $k <= $count; $k++) {
            $x = 62 + round($i * 415 / (count($lines) - 1));
            $spots[] = array((int) ($mirror ? 1050 - $x : $x), (int) round($k * 680 / ($count + 1)));
        }
    }
    return $spots;
}

function s299_moves(string $shape, bool $mirror = false): string
{
    $spots = s299_spots($shape, $mirror);
    $path = '';
    foreach (S299_MOVES[$shape] as [$no, $dx, $dy]) {
        [$x, $y] = $spots[$no - 1];
        $turn = $mirror ? -1 : 1;
        $tipx = $x + $dx * $turn;
        $tipy = $y + $dy;
        $path .= 'M' . ($x + 34 * $turn) . ' ' . $y . 'q' . round($dx * .4 * $turn) . ' ' . round($dy * .1) . ' ' . ($dx - 34) * $turn . ' ' . $dy;
        $way = atan2($dy * .9, $dx * .6 * $turn);
        foreach (array(2.5, -2.5) as $bend) {
            $path .= 'M' . $tipx . ' ' . $tipy . 'l' . round(14 * cos($way + $bend), 1) . ' ' . round(14 * sin($way + $bend), 1);
        }
    }
    return $path;
}

function s299_magnet_board(string $red, string $blue): string
{
    $side = function (string $shape, string $tone, bool $mirror): string {
        $html = '<path class="s299-arrow s299-arrow-' . $tone . '" data-arrow="' . $tone . '" d="' . s299_moves($shape, $mirror) . '"/>';
        foreach (s299_spots($shape, $mirror) as $i => [$x, $y]) {
            $html .= '<g class="s299-magnet s299-magnet-' . $tone . '" data-magnet="' . $tone . '" transform="translate(' . $x . ' ' . $y . ')"><circle r="27"/><text y="9">' . ($i + 1) . '</text></g>';
        }
        return $html;
    };
    $pick = function (string $tone, string $name, string $here, bool $mirror): string {
        $html = '';
        foreach (array_keys(S299_SHAPES) as $shape) {
            $html .= '<button type="button" data-team="' . $tone . '" data-shape="' . esc_attr($shape) . '" data-spots="' . esc_attr((string) wp_json_encode(s299_spots($shape, $mirror))) . '" data-path="' . esc_attr(s299_moves($shape, $mirror)) . '" aria-pressed="' . ($shape === $here ? 'true' : 'false') . '">' . esc_html($shape) . '</button>';
        }
        return '<div class="s299-picked-team s299-picked-' . $tone . '" role="group" aria-label="' . esc_attr('Sơ đồ ' . $name) . '"><b>' . esc_html($name) . '</b><div>' . $html . '</div></div>';
    };
    return '<div class="s299-magnet-board">' . $pick('red', 'Đội đỏ', $red, false)
        . '<svg viewBox="0 0 1050 680" role="img" aria-label="' . esc_attr('Sân bóng với đội đỏ đá ' . $red . ' và đội xanh đá ' . $blue) . '"><path class="s299-chalk" d="M12 12h1026v656H12zM525 12v656M12 150h165v380H12M1038 150H873v380h165M12 250h58v180H12M1038 250h-58v180h58M177 275a80 80 0 0 1 0 130M873 275a80 80 0 0 0 0 130"/><circle class="s299-chalk" cx="525" cy="340" r="92"/>' . $side($red, 'red', false) . $side($blue, 'blue', true) . '</svg>' . $pick('blue', 'Đội xanh', $blue, true) . '</div>';
}

function s299_ui_event(array $e): string
{
    $team = fn (array $t, string $at) => '<span class="s299-begin-team s299-begin-' . $at . '"><i>' . s299_logo($t, 26) . '</i><span>' . esc_html($t['name']) . '</span></span>';
    $open = $e['home']['score'] === '';
    $way = $e['home']['win'] ? ' s299-begin-right' : ($e['away']['win'] ? ' s299-begin-left' : '');
    return s299_event_open($e, 's299-begin' . $way) . $team($e['home'], 'home') . '<span class="s299-begin-line"><b>' . esc_html($open ? s299_time('H:i', $e['ts']) : s299_event_score($e, '-')) . '</b></span>' . $team($e['away'], 'away') . '<small class="s299-begin-note"><time datetime="' . esc_attr(s299_time('c', $e['ts'])) . '">' . s299_time($e['ts'] < strtotime('-200 days') ? 'd/m/Y' : 'd/m', $e['ts']) . ($open ? '' : ' ' . s299_time('H:i', $e['ts'])) . '</time> ' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s299_small_first($e['round']) : '')) . ($e['state'] === 'live' || $e['state'] === 'off' ? ' <em>' . esc_html($e['label']) . '</em>' : '') . '</small>' . s299_event_close($e);
}

function s299_ui_post(array $p): string
{
    return '<article class="s299-clipnote"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . ' <time datetime="' . esc_attr(s299_time('c', $p['ts'])) . '">' . s299_time('d/m/Y', $p['ts']) . '</time></p></article>';
}

function s299_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s299-document-head"><svg class="s299-document-box" viewBox="0 0 420 260" aria-hidden="true"><path class="s299-chalk" d="M420 4H10v252h410M420 60H250v140h170M250 100a44 44 0 0 0 0 60"/><circle class="s299-document-red" cx="150" cy="190" r="19"/><circle class="s299-document-blue" cx="206" cy="110" r="19"/><circle class="s299-document-red" cx="318" cy="130" r="19"/><path class="s299-document-run" d="M170 180c40-16 70-20 112-40M270 134l14 6-8 13"/></svg><div>' . s299_crumbs() . '<h1 class="s299-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s299-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}
