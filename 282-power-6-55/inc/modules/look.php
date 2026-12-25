<?php
defined('ABSPATH') || exit;

function s161_ui_post(array $p): string
{
    return '<article class="s161-ingot"><a href="' . esc_url($p['url']) . '"><small>' . esc_html($p['cat']) . '</small><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s161_time('c', $p['ts'])) . '">' . esc_html(s161_time('d.m.Y', $p['ts'])) . '</time></a></article>';
}

function s161_coins($value): string
{
    return number_format((float) preg_replace('/\D/', '', (string) $value), 0, ',', '.');
}

function s161_vault(array $numbers, string $special): string
{
    $bolts = $arms = $balls = '';
    for ($i = 0; $i < 24; $i++) {
        $a = deg2rad($i * 15 + 7.5);
        $bolts .= '<circle cx="' . round(300 + 268 * cos($a), 1) . '" cy="' . round(300 + 268 * sin($a), 1) . '" r="8"/>';
    }
    foreach (array_values($numbers) as $i => $n) {
        $a = deg2rad($i * 60 - 90);
        $b = deg2rad($i * 60 - 60);
        $x = round(300 + 164 * cos($a), 1);
        $y = round(300 + 164 * sin($a), 1);
        $arms .= '<line x1="300" y1="300" x2="' . round(300 + 178 * cos($b), 1) . '" y2="' . round(300 + 178 * sin($b), 1) . '"/><circle cx="' . round(300 + 178 * cos($b), 1) . '" cy="' . round(300 + 178 * sin($b), 1) . '" r="15"/>';
        $balls .= '<circle cx="' . $x . '" cy="' . $y . '" r="54"/><text x="' . $x . '" y="' . $y . '" dy="3">' . esc_html($n) . '</text>';
    }
    return '<svg class="s161-vault" viewBox="0 0 600 600" role="img" aria-label="' . esc_attr('Sáu số ' . implode(', ', $numbers) . ', số thứ bảy ' . $special) . '"><defs><radialGradient id="s161-gold" cx="0.35" cy="0.28" r="0.8"><stop offset="0" stop-color="#fff1c4"/><stop offset="0.35" stop-color="#f0b429"/><stop offset="1" stop-color="#8a5a06"/></radialGradient><linearGradient id="s161-steel" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#574a3f"/><stop offset="0.5" stop-color="#2b241f"/><stop offset="1" stop-color="#453a31"/></linearGradient></defs><circle class="s161-vault-rim" cx="300" cy="300" r="296"/><g class="s161-vault-bolts">' . $bolts . '</g><circle class="s161-vault-door" cx="300" cy="300" r="240"/><circle class="s161-vault-line" cx="300" cy="300" r="226"/><g class="s161-vault-arms">' . $arms . '</g><g class="s161-vault-balls">' . $balls . '</g><circle class="s161-vault-hub" cx="300" cy="300" r="66"/><text class="s161-vault-extra" x="300" y="300" dy="3">' . esc_html($special) . '</text></svg>';
}

function s161_bullion(array $items): string
{
    $items = array_reverse(array_values(array_filter($items, fn ($d) => (bool) $d['jackpots'])));
    $sums = array_map(fn ($d) => (float) preg_replace('/\D/', '', (string) $d['jackpots'][0]), $items);
    if (count($sums) < 3) {
        return '';
    }
    $max = max($sums);
    $html = '';
    foreach ($items as $i => $d) {
        $fall = isset($sums[$i + 1]) && $sums[$i + 1] < $sums[$i];
        $label = $i === array_search($max, $sums, true) || $i === count($sums) - 1;
        $y = round(100 - 88 * $sums[$i] / $max, 1);
        $html .= '<li' . ($fall ? ' class="s161-is-fall"' : '') . '><a href="' . esc_url($d['url']) . '"><span class="s161-sr">Kỳ ' . esc_html($d['ky'] . ', ' . s161_money($d['jackpots'][0])) . '</span><svg width="100%" height="100%" aria-hidden="true"><title>Kỳ #' . esc_html($d['ky'] . ', ' . s161_time('d/m', s161_day_ts($d['day'])) . ': ' . s161_money($d['jackpots'][0])) . '</title><rect width="100%" height="100%"/><line x1="50%" y1="100%" x2="50%" y2="' . $y . '%"/>' . ($label ? '<text x="' . ($i > count($sums) / 2 ? '100%' : '0') . '" y="' . $y . '%" dy="-9"' . ($i > count($sums) / 2 ? ' class="s161-is-end"' : '') . '>' . esc_html(s161_money($d['jackpots'][0])) . '</text>' : '') . '</svg></a></li>';
    }
    return '<ol class="s161-bullion">' . $html . '</ol><p class="s161-bullion-ends"><span>' . esc_html(s161_time('d/m/Y', s161_day_ts($items[0]['day']))) . '</span><span class="s161-bullion-key">Kỳ cuối trước khi hũ giảm</span><span>' . esc_html(s161_time('d/m/Y', s161_day_ts($items[count($items) - 1]['day']))) . '</span></p>';
}

function s161_lockers(array $count, array $open = array()): string
{
    $max = max(1, max($count ?: array(1)));
    $min = min($count ?: array(0));
    $html = '';
    foreach ($count as $n => $k) {
        $tone = 1 + (int) round(4 * ($k - $min) / max(1, $max - $min));
        $html .= '<li class="s161-locker-' . $tone . (in_array(sprintf('%02d', $n), $open, true) ? ' s161-is-drawn' : '') . '"><b>' . esc_html((string) $n) . '</b><span>' . (int) $k . ' lần</span></li>';
    }
    return '<ol class="s161-lockers' . (count($count) < 12 ? ' s161-lockers-few' : '') . '">' . $html . '</ol>';
}

function s161_heat(array $count, string $word = 'lần'): string
{
    return s161_lockers($count);
}

function s161_balls(array $numbers, string $special = '', string $class = ''): string
{
    $html = '';
    foreach ($numbers as $n) {
        $html .= '<li>' . esc_html($n) . '</li>';
    }
    if ($special !== '') {
        $html .= '<li class="s161-metal-red"><span class="s161-sr">Số đặc biệt </span>' . esc_html($special) . '</li>';
    }
    return '<ol class="s161-metal' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . $html . '</ol>';
}

function s161_ui_draw(string $game, array $draw): string
{
    $money = '';
    foreach ($draw['jackpots'] as $i => $v) {
        $money .= '<p><span>Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . '</span><b>' . esc_html(s161_coins($v)) . '</b>đồng</p>';
    }
    return '<article class="s161-strong s161-strong-' . esc_attr($game) . '"><header><b>Kỳ #' . esc_html($draw['ky']) . '</b><time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s161_weekday($draw['day']) . ', ' . s161_time('d/m/Y', s161_day_ts($draw['day']))) . '</time></header>' . ($draw['numbers'] ? s161_balls($draw['numbers'], $draw['special'], 's161-metal-big') : s161_sets($draw['sets'])) . ($money !== '' ? '<div class="s161-strong-money">' . $money . '</div>' : '') . s161_pot_note($draw) . '</article>';
}

function s161_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s161-leaf-head"><svg viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="92"/><circle cx="100" cy="100" r="74"/><path d="M100 26v148M36 63l128 74M36 137l128-74"/><circle cx="100" cy="100" r="24"/></svg>' . s161_crumbs() . '<h1 class="s161-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s161-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}
