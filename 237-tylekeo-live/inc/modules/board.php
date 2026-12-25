<?php
defined('ABSPATH') || exit;

const TLL_BOARD_MARKETS = array('ou', 'mw', 'ah', 'h1_ou', 'h1_ah', 'btts');

function tll_quote(array $m): string
{
    $html = '';
    foreach (TLL_BOARD_MARKETS as $mk) {
        $cells = tll_mk_cells($m, $mk);
        [, $sides, $line] = TLL_MK_MARKETS[$mk];
        $names = $line ? array_merge(array('Kèo'), $sides) : $sides;
        $html .= '<span class="tll-quote-bazaar" data-of="' . $mk . '">' . ($cells ? implode('', array_map(fn ($n, $c) => '<span><small>' . esc_html($n) . '</small>' . $c . '</span>', $names, $cells)) : '<em>Chưa có giá</em>') . '</span>';
    }
    return '<li class="tll-quote">' . tll_mk_when($m) . tll_mk_teams($m) . $html . '</li>';
}

function tll_market_switch(): string
{
    $html = '';
    foreach (TLL_BOARD_MARKETS as $mk) {
        $html .= '<button type="button" data-market-pick="' . $mk . '" aria-pressed="' . ($mk === 'ou' ? 'true' : 'false') . '">' . esc_html(TLL_MK_MARKETS[$mk][0]) . '</button>';
    }
    return '<div class="tll-flip" role="toolbar" aria-label="Chọn thị trường">' . $html . '</div>';
}

add_filter('tll_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => '<section class="tll-cluster">' . tll_league_head($g['league'], tll_group_count(count($g['matches']))) . '<ul class="tll-quotes">' . implode('', array_map('tll_quote', $g['matches'])) . '</ul></section>';
    $board = tll_mk_board($date, $rest, $group, tll_market_switch());
    return $rest ? $board : preg_replace('/ data-day-card=/', ' data-market="ou"$0', $board, 1);
}, 10, 3);
