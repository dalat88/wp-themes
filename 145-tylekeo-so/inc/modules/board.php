<?php
defined('ABSPATH') || exit;

function tls_outcomes($market, bool $line): array
{
    $prices = array_slice(array_values((array) $market), (int) $line);
    return count($prices) > 1 && count(array_filter($prices, fn ($p) => is_numeric($p) && $p > 1)) === count($prices) ? $prices : array();
}

function tls_bar(array $m, string $mk): string
{
    [$label, $sides, $line] = TLS_MK_MARKETS[$mk];
    $now = tls_outcomes($m['odds'][$mk] ?? array(), $line);
    if (!$now) {
        return '<div class="tls-gauge tls-by-empty"><h4>' . esc_html($label) . '</h4><p>Chưa có giá</p></div>';
    }
    $same = !$line || (float) ($m['odds'][$mk][0] ?? 0) === (float) ($m['open'][$mk][0] ?? -99);
    $was = $same ? tls_outcomes($m['open'][$mk] ?? array(), $line) : array();
    $names = $mk === 'mw' ? array('Chủ', 'Hòa', 'Khách') : $sides;
    $now_pct = tls_fair($now);
    $was_pct = count($was) === count($now) ? tls_fair($was) : array();
    $html = '';
    foreach ($now_pct as $i => $p) {
        $move = $was_pct ? round(($p - $was_pct[$i]) * 100) : 0;
        $html .= '<li style="--tls-v:' . round($p * 100, 1) . '"><small>' . esc_html($names[$i]) . ' <s>' . esc_html((string) $now[$i]) . '</s></small><b>' . (int) round($p * 100) . '%</b>'
            . ($move ? '<em class="tls-by-' . ($move > 0 ? 'up' : 'down') . '">' . ($move > 0 ? '▲' : '▼') . abs($move) . '</em>' : '') . '</li>';
    }
    return '<div class="tls-gauge"><h4>' . esc_html($label) . ($line ? ' <b>' . esc_html((string) (float) $m['odds'][$mk][0]) . '</b>' : '') . '</h4><ul>' . $html . '</ul></div>';
}

function tls_meter(array $m): string
{
    return '<li class="tls-meter">' . tls_mk_when($m) . tls_mk_teams($m, 22) . '<div class="tls-gauges">' . tls_bar($m, 'mw') . tls_bar($m, 'ou') . tls_bar($m, 'ah') . '</div></li>';
}

function tls_meters(array $league, array $matches): string
{
    return '<section class="tls-cluster">' . tls_league_head($league, tls_group_count(count($matches))) . '<ul class="tls-meters">' . implode('', array_map('tls_meter', $matches)) . '</ul></section>';
}

add_filter('tls_odds_board', fn ($html, string $date, bool $rest): string => tls_mk_board($date, $rest, fn (array $g) => tls_meters($g['league'], $g['matches'])), 10, 3);

function tls_worked_example(array $m): string
{
    $prices = tls_outcomes($m['odds']['mw'] ?? array(), false);
    $raw = array_map(fn ($p) => 100 / (float) $p, $prices);
    $f = fn (float $v) => number_format($v, 1, ',', '');
    $step = fn (string $title, array $cells, string $note) => '<li><h3>' . esc_html($title) . '</h3><p>' . implode('', array_map(fn ($c) => '<b>' . esc_html($c) . '</b>', $cells)) . '</p><small>' . esc_html($note) . '</small></li>';
    return '<ol class="tls-phases">'
        . $step('Giá 1X2', array_map('strval', $prices), 'Chủ thắng, hòa, khách thắng')
        . $step('Lấy 100 chia giá', array_map(fn ($v) => $f($v) . '%', $raw), 'Cộng lại được ' . $f(array_sum($raw)) . '%, dư ra là biên')
        . $step('Bỏ phần biên', array_map(fn ($v) => $f($v * 100) . '%', tls_fair($prices)), 'Cộng lại đúng 100%')
        . '</ol>';
}
