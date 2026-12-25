<?php
defined('ABSPATH') || exit;

function s151_ui_post(array $p): string
{
    return '<article class="s151-coupon"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s151_time('c', $p['ts'])) . '"><b>' . esc_html(s151_time('d', $p['ts'])) . '</b>Th. ' . esc_html(s151_time('n', $p['ts'])) . '</time><span class="s151-coupon-text"><span class="s151-coupon-cat">' . esc_html($p['cat']) . '</span><strong>' . esc_html($p['title']) . '</strong></span></a></article>';
}

function s151_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s151-sheetpage-head s151-sheen">' . s151_crumbs() . '<h1 class="s151-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s151-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '<span class="s151-sheen-seal" aria-hidden="true"></span></header>';
}

function s151_slip_numbers(array $board, string $key, string $region): string
{
    [$many, $digits] = S151_SIZES[$region === 'mb' ? 'mb' : 'mn'][$key];
    $html = '';
    for ($i = 0; $i < $many; $i++) {
        $n = (string) ($board['prizes'][$key][$i] ?? '');
        $html .= preg_match('/^\d+$/', $n) ? '<span>' . esc_html($n) . '</span>' : '<span class="s151-hold" aria-label="Chưa quay">' . str_repeat('•', $digits) . '</span>';
    }
    return $html;
}

function s151_ui_board(array $draw): string
{
    $region = $draw['region'];
    $short = array('g1' => 'Nhất', 'g2' => 'Nhì', 'g3' => 'Ba', 'g4' => 'Tư', 'g5' => 'Năm', 'g6' => 'Sáu', 'g7' => 'Bảy', 'g8' => 'Tám');
    $many = count($draw['boards']);
    $tops = $head = $rows = $tails = '';
    foreach ($draw['boards'] as $b) {
        $name = esc_html($b['name']);
        $tops .= '<li class="s151-vat"><span class="s151-vat-name">' . s151_lot_place_link((string) $b['id'], $name) . '<small>Giải đặc biệt</small></span><b class="s151-vat-number">' . s151_slip_numbers($b, 'db', $region) . '</b></li>';
        $head .= '<th scope="col">' . $name . '</th>';
        $tails .= '<div><h3>' . $name . '</h3>' . s151_tails($b) . '</div>';
    }
    foreach (array_slice(array_keys(S151_SIZES[$region === 'mb' ? 'mb' : 'mn']), 1) as $key) {
        $rows .= '<tr class="s151-slip-' . $key . '"><th scope="row"><span class="s151-sr">Giải </span>' . $short[$key] . '</th>';
        foreach ($draw['boards'] as $b) {
            $rows .= '<td><div class="s151-slip-set">' . s151_slip_numbers($b, $key, $region) . '</div></td>';
        }
        $rows .= '</tr>';
    }
    return '<div class="s151-slip s151-slip-many-' . $many . ($region === 'mb' ? ' s151-slip-north' : '') . '"><ul class="s151-vats">' . $tops . '</ul><table class="s151-slip-rest">' . ($many > 1 ? '<thead><tr><th scope="col">Giải</th>' . $head . '</tr></thead>' : '') . '<tbody>' . $rows . '</tbody></table><details class="s151-slip-tails"><summary>Đầu và đuôi hai số cuối</summary><div>' . $tails . '</div></details></div>';
}

function s151_ui_draw(string $game, array $draw): string
{
    $money = '';
    foreach ($draw['jackpots'] as $i => $j) {
        $money .= '<span><small>Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . '</small><b>' . esc_html(s151_money($j)) . '</b></span>';
    }
    return '<div class="s151-etic"><p class="s151-etic-ky">Kỳ #' . esc_html($draw['ky']) . '<time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s151_weekday($draw['day'], true) . ' ' . s151_time('d/m/Y', s151_day_ts($draw['day']))) . '</time></p>' . ($draw['numbers'] ? s151_balls($draw['numbers'], $draw['special']) : s151_sets($draw['sets'])) . ($money !== '' ? '<p class="s151-etic-money">' . $money . '</p>' : '') . s151_pot_note($draw) . '</div>';
}

function s151_next_lines(): string
{
    $html = '';
    $list = array();
    foreach (array_keys(S151_REGIONS) as $region) {
        $list[$region] = s151_region_next($region);
    }
    asort($list);
    foreach ($list as $region => $ts) {
        $html .= '<li><a href="' . esc_url(s151_url('lot-region', array($region))) . '"><span>' . esc_html(S151_REGIONS[$region][0]) . '</span><b>' . esc_html(s151_time('H:i', $ts)) . '</b><small>' . esc_html(s151_day_label(s151_time('Y-m-d', $ts))) . '</small></a></li>';
    }
    return '<ol class="s151-turns">' . $html . '</ol>';
}

function s151_sheet(string $region): string
{
    $list = s151_lot_history($region, 1);
    $draw = $list['items'][0] ?? null;
    $name = S151_REGIONS[$region][0];
    return '<section class="s151-sheet"><header><h2>' . esc_html($name) . '</h2>' . ($draw ? '<time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s151_weekday($draw['day']) . ', ' . s151_time('d/m/Y', s151_day_ts($draw['day']))) . '</time>' : '') . '<a href="' . esc_url(s151_url('lot-region', array($region))) . '">Các kỳ trước</a></header>' . ($draw ? s151_ui_board($draw) : s151_none($list, 'Chưa có kỳ ' . $name . ' nào để in lên tờ dò.')) . '</section>';
}
