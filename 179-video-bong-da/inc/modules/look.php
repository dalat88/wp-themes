<?php
defined('ABSPATH') || exit;

function s150_ui_event(array $e): string
{
    $num = s150_event_score($e, '-');
    $side = fn (array $t) => '<span class="s150-admit-team' . ($t['win'] ? ' s150-admit-won' : '') . '">' . s150_logo($t, 28) . '<span>' . esc_html($t['name']) . '</span></span>';
    $say = match ($e['state']) {
        'ns' => s150_weekday(s150_time('Y-m-d', $e['ts'])) . ', ' . s150_time('d/m', $e['ts']),
        'ft' => 'Đã chiếu xong',
        default => $e['label'],
    };
    return s150_event_open($e, 's150-admit')
        . '<span class="s150-admit-main">' . $side($e['home']) . $side($e['away']) . '<small>' . esc_html($e['league']['name']) . '</small></span>'
        . '<span class="s150-admit-stub"><b>' . esc_html($num === '-' ? s150_time('H:i', $e['ts']) : $num) . '</b><small>' . esc_html($say) . '</small></span>'
        . s150_event_close($e);
}

function s150_ui_post(array $p): string
{
    $i = array_search($p['cat'], array_column(s150_post_cats(), 'name'), true);
    return '<article class="s150-coverpic s150-coverpic-' . ((int) $i % 5 + 1) . '"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s150_time('c', $p['ts'])) . '">' . esc_html(s150_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s150_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s150-leader">' . s150_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s150_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s150-hall">' . s150_league_mark($l) . '<h3>' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span>' . esc_html(($l['country'] !== '' ? $l['country'] . ', ' : '') . count($group['items']) . ' suất') . '</span></header>';
}

function s150_film_row(string $letter, string $title, string $say, array $list): string
{
    if (!$list['items']) {
        return '';
    }
    return '<section class="s150-filmrow" data-filmrow><header><i aria-hidden="true">' . esc_html($letter) . '</i><div><h2>' . esc_html($title) . '</h2><p>' . esc_html($say) . '</p></div><div class="s150-filmrow-turn"><button type="button" data-seat="-1" aria-label="' . esc_attr('Lùi hàng ' . $letter) . '">' . s150_icon('left', 24) . '</button><button type="button" data-seat="1" aria-label="' . esc_attr('Tiến hàng ' . $letter) . '">' . s150_icon('right', 24) . '</button></div></header><div class="s150-filmrow-run" tabindex="0" role="group" aria-label="' . esc_attr($title) . '">' . implode('', array_map('s150_video_card', $list['items'])) . '</div></section>';
}

function s150_seats(): string
{
    $html = '';
    foreach (array(array(17, 84, 0, 1), array(14, 103, 44, 2)) as [$n, $w, $y, $row]) {
        $html .= '<g class="s150-seats-' . $row . '">';
        for ($i = 0; $i < $n; $i++) {
            $x = $i * $w + ($row === 2 ? -8 : 6);
            $s = $w - 8;
            $html .= '<path d="M' . $x . ' ' . ($y + 120) . 'V' . ($y + 34) . 'q0-26 26-26h' . ($s - 52) . 'q26 0 26 26v86z"/><path d="M' . ($x + 10) . ' ' . ($y + 120) . 'V' . ($y + 38) . 'q0-20 20-20h' . ($s - 60) . 'q20 0 20 20v82z"/>';
        }
        $html .= '</g>';
    }
    return '<svg class="s150-seats" viewBox="0 0 1432 130" preserveAspectRatio="xMidYMax slice" aria-hidden="true">' . $html . '</svg>';
}
