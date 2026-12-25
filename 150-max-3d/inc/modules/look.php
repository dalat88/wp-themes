<?php
defined('ABSPATH') || exit;

const S164_RANKS = array('db' => 'Đặc biệt', 'g1' => 'Giải Nhất', 'g2' => 'Giải Nhì', 'g3' => 'Giải Ba');

function s164_ui_post(array $p): string
{
    return '<article class="s164-pay"><a href="' . esc_url($p['url']) . '"><small>' . esc_html($p['cat']) . '</small><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s164_time('c', $p['ts'])) . '">' . esc_html(s164_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s164_tri(string $set): string
{
    return '<span class="s164-tri"><span class="s164-sr">' . esc_html($set) . '</span>' . implode('', array_map(fn ($d) => '<i aria-hidden="true">' . esc_html($d) . '</i>', str_split($set))) . '</span>';
}

function s164_reels(string $set): string
{
    $html = '';
    foreach (str_split($set) as $i => $digit) {
        $strip = implode('', array_map(fn ($n) => '<b>' . $n . '</b>', array(9, 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 0)));
        $html .= '<span class="s164-carousel"><span class="s164-ribbon s164-at-' . (int) $digit . '" data-reel>' . $strip . '</span></span>';
    }
    return '<div class="s164-reels" aria-hidden="true">' . $html . '</div>';
}

function s164_sets(array $sets): string
{
    $html = '';
    foreach (S164_RANKS as $key => $name) {
        if (!empty($sets[$key])) {
            $html .= '<div class="s164-rank s164-rank-' . $key . '"><dt>' . $name . '</dt><dd>' . implode('', array_map(fn ($n) => s164_tri((string) $n), (array) $sets[$key])) . '</dd></div>';
        }
    }
    return '<dl class="s164-ranks">' . $html . '</dl>';
}

function s164_places_count(array $items): array
{
    $count = array_fill(0, 3, array_fill(0, 10, 0));
    $kinds = array(1 => 0, 2 => 0, 3 => 0);
    foreach ($items as $d) {
        foreach ($d['sets'] as $group) {
            foreach ((array) $group as $set) {
                $digits = str_split((string) $set);
                foreach ($digits as $i => $n) {
                    $count[$i][(int) $n]++;
                }
                $kinds[count(array_unique($digits))]++;
            }
        }
    }
    return array('count' => $count, 'kinds' => $kinds);
}

function s164_bars(array $count): string
{
    $max = max(1, max($count ?: array(1)));
    $mean = round(84 * array_sum($count) / max(1, count($count)) / $max, 2);
    $html = '';
    foreach ($count as $n => $k) {
        $end = round(84 * $k / $max, 2);
        $html .= '<li' . ($k === $max ? ' class="s164-is-top"' : '') . '><b>' . esc_html((string) $n) . '</b><svg width="100%" height="30" aria-hidden="true"><title>Chữ số ' . esc_html((string) $n) . ': ' . (int) $k . ' lần</title><line class="s164-bars-fill" x1="0" y1="15" x2="' . $end . '%" y2="15"/><line class="s164-bars-mean" x1="' . $mean . '%" y1="0" x2="' . $mean . '%" y2="30"/><text x="100%" y="15">' . (int) $k . '</text></svg><span class="s164-sr">' . (int) $k . ' lần</span></li>';
    }
    return '<ol class="s164-bars">' . $html . '</ol>';
}

function s164_lot_summary(array $s, string $word = 'lần'): string
{
    $places = s164_places_count($s['list']['items'])['count'];
    $html = '';
    foreach (array('Hàng trăm', 'Hàng chục', 'Hàng đơn vị') as $i => $name) {
        $html .= '<section><h2>' . $name . '</h2>' . s164_bars($places[$i]) . '</section>';
    }
    return '<div class="s164-place-axes">' . $html . '</div>';
}

function s164_heat(array $count, string $word = 'lần'): string
{
    return '<p class="s164-clue">Vạch dọc là mức trung bình. Mỗi bộ ba góp ba chữ số vào phép đếm này.</p>' . s164_bars($count);
}

function s164_balls(array $numbers, string $special = '', string $class = ''): string
{
    $html = '';
    foreach ($numbers as $n) {
        $html .= '<li>' . (strlen($n) === 3 ? s164_tri($n) : '<b>' . esc_html($n) . '</b>') . '</li>';
    }
    if ($special !== '') {
        $html .= '<li class="s164-cells-extra"><span class="s164-sr">Số đặc biệt </span><b>' . esc_html($special) . '</b></li>';
    }
    return '<ol class="s164-cells' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . $html . '</ol>';
}

function s164_ui_draw(string $game, array $draw): string
{
    $money = '';
    foreach ($draw['jackpots'] as $i => $v) {
        $money .= '<li>Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . '<b>' . esc_html(s164_money($v)) . '</b></li>';
    }
    return '<article class="s164-block s164-block-' . esc_attr($game) . '"><p><b>Kỳ #' . esc_html($draw['ky']) . '</b><time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s164_weekday($draw['day']) . ', ' . s164_time('d/m/Y', s164_day_ts($draw['day']))) . '</time></p>' . ($draw['numbers'] ? s164_balls($draw['numbers'], $draw['special'], 's164-cells-big') : s164_sets($draw['sets'])) . ($money !== '' ? '<ul>' . $money . '</ul>' : '') . s164_pot_note($draw) . '</article>';
}

function s164_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s164-view-head">' . s164_crumbs() . '<div class="s164-view-window"><h1 class="s164-view-title">' . esc_html($title) . '</h1></div>' . ($lead !== '' ? '<p class="s164-view-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}
