<?php
defined('ABSPATH') || exit;

const S165_TIERS = array('db' => 'Đặc biệt', 'g1' => 'Nhất', 'g2' => 'Nhì', 'g3' => 'Ba');

function s165_ui_post(array $p): string
{
    return '<article class="s165-wing"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ' <time datetime="' . esc_attr(s165_time('c', $p['ts'])) . '">' . esc_html(s165_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s165_duet(string $a, string $b): string
{
    return '<span class="s165-duet"><b>' . esc_html($a) . '</b> <b>' . esc_html($b) . '</b></span>';
}

function s165_sets(array $sets): string
{
    $html = '';
    foreach (S165_TIERS as $key => $name) {
        if (!empty($sets[$key])) {
            $html .= '<div class="s165-tier s165-tier-' . $key . '"><dt>' . $name . '</dt><dd>' . implode('', array_map(fn ($pair) => s165_duet((string) $pair[0], (string) ($pair[1] ?? '')), array_chunk((array) $sets[$key], 2))) . '</dd></div>';
        }
    }
    return '<dl class="s165-tiers">' . $html . '</dl>';
}

function s165_slope(array $items): string
{
    $html = '';
    foreach (array_reverse($items, true) as $i => $d) {
        $pair = array_map('intval', (array) ($d['sets']['db'] ?? array()));
        if (count($pair) === 2) {
            $a = round(390 - 380 * $pair[0] / 999, 1);
            $b = round(390 - 380 * $pair[1] / 999, 1);
            $html .= '<g' . ($i === 0 ? ' class="s165-slope-new"' : '') . '><title>Kỳ #' . esc_html($d['ky'] . ': ' . $d['sets']['db'][0] . ' và ' . $d['sets']['db'][1]) . '</title><path class="s165-slope-touch" d="M0 ' . $a . 'L1000 ' . $b . '"/><path class="s165-slope-line" d="M0 ' . $a . 'L1000 ' . $b . '"/></g>';
        }
    }
    $axis = '<ol class="s165-slope-axis" aria-hidden="true"><li>999</li><li>750</li><li>500</li><li>250</li><li>000</li></ol>';
    return '<div class="s165-slope">' . $axis . '<svg viewBox="0 0 1000 400" preserveAspectRatio="none" role="img" aria-label="Mỗi đường nối bộ thứ nhất với bộ thứ hai của giải Đặc biệt trong ' . count($items) . ' kỳ">' . $html . '</svg>' . $axis . '</div>';
}

function s165_lot_summary(array $s, string $word = 'lần'): string
{
    $count = array(array_fill(0, 10, 0), array_fill(0, 10, 0));
    foreach ($s['list']['items'] as $d) {
        foreach ($d['sets'] as $group) {
            foreach (array_values((array) $group) as $i => $set) {
                foreach (str_split((string) $set) as $n) {
                    $count[$i % 2][(int) $n]++;
                }
            }
        }
    }
    $max = max(1, max($count[0]), max($count[1]));
    $html = '';
    for ($n = 0; $n < 10; $n++) {
        $a = round(100 - 82 * $count[0][$n] / $max, 1);
        $b = round(82 * $count[1][$n] / $max, 1);
        $html .= '<li><span class="s165-sr">Chữ số ' . $n . ': bộ trước ' . $count[0][$n] . ', bộ sau ' . $count[1][$n] . '</span><svg width="100%" height="190" aria-hidden="true"><line x1="50%" y1="100%" x2="50%" y2="' . $a . '%"/><text x="50%" y="' . $a . '%" dy="-9">' . $count[0][$n] . '</text></svg><b aria-hidden="true">' . $n . '</b><svg width="100%" height="190" aria-hidden="true"><line x1="50%" y1="0" x2="50%" y2="' . $b . '%"/><text x="50%" y="' . $b . '%" dy="21">' . $count[1][$n] . '</text></svg></li>';
    }
    return '<section class="s165-mirror"><h2>Chữ số của bộ trước và bộ sau</h2><ol>' . $html . '</ol></section>';
}

function s165_heat(array $count, string $word = 'lần'): string
{
    $sum = max(1, array_sum($count));
    $html = '';
    foreach ($count as $n => $k) {
        $html .= '<li><b>' . esc_html((string) $n) . '</b><span>' . (int) $k . ' ' . esc_html($word) . '<small>' . s165_number(100 * $k / $sum, 1) . '%</small></span></li>';
    }
    return '<p class="s165-helpline">Cộng cả hai bộ. Nếu quay đều, mỗi chữ số chiếm khoảng 10%.</p><ol class="s165-tens">' . $html . '</ol>';
}

function s165_balls(array $numbers, string $special = '', string $class = ''): string
{
    $html = '';
    foreach ($numbers as $n) {
        $html .= '<li>' . esc_html($n) . '</li>';
    }
    if ($special !== '') {
        $html .= '<li class="s165-bits-extra"><span class="s165-sr">Số đặc biệt </span>' . esc_html($special) . '</li>';
    }
    return '<ol class="s165-bits' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . $html . '</ol>';
}

function s165_ui_draw(string $game, array $draw): string
{
    $money = '';
    foreach ($draw['jackpots'] as $i => $v) {
        $money .= '<li>Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . ' <b>' . esc_html(s165_money($v)) . '</b></li>';
    }
    return '<article class="s165-fold s165-fold-' . esc_attr($game) . '"><p><b>#' . esc_html($draw['ky']) . '</b><time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s165_weekday($draw['day']) . ', ' . s165_time('d/m/Y', s165_day_ts($draw['day']))) . '</time></p>' . ($draw['numbers'] ? s165_balls($draw['numbers'], $draw['special'], 's165-bits-big') : s165_sets($draw['sets'])) . ($money !== '' ? '<ul>' . $money . '</ul>' : '') . s165_pot_note($draw) . '</article>';
}

function s165_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s165-sheetpage-head">' . s165_crumbs() . '<div class="s165-sheetpage-pair"><h1 class="s165-sheetpage-title">' . esc_html($title) . '</h1></div>' . ($lead !== '' ? '<p class="s165-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}
