<?php
defined('ABSPATH') || exit;

function knp_card_market(array $m, string $mk): string
{
    $cells = knp_mk_cells($m, $mk);
    if (!$cells && $mk === 'ah') {
        return '';
    }
    [$label, $sides, $line] = KNP_MK_MARKETS[$mk];
    $names = $line ? array_merge(array('Kèo'), $sides) : $sides;
    $short = fn (string $n) => $n === 'Kèo' ? '' : '<small>' . esc_html(mb_substr($n, 0, 1)) . '</small>';
    return '<div class="knp-deal-quotes"><b>' . esc_html($label) . '</b>' . ($cells ? implode('', array_map(fn ($n, $c) => '<span title="' . esc_attr($n) . '">' . $short($n) . $c . '</span>', $names, $cells)) : '<em>Chưa có giá</em>') . '</div>';
}

function knp_deal(array $m): string
{
    return '<article class="knp-deal"><header>' . knp_mk_when($m) . knp_mk_chance($m) . '</header>' . knp_mk_teams($m, 24)
        . implode('', array_map(fn ($mk) => knp_card_market($m, $mk), array('ou', 'mw', 'ah'))) . '</article>';
}

function knp_deals(array $league, array $matches): string
{
    return '<section class="knp-batch">' . knp_league_head($league, knp_group_count(count($matches))) . '<div class="knp-deals">' . implode('', array_map('knp_deal', $matches)) . '</div></section>';
}

add_filter('knp_odds_board', fn ($html, string $date, bool $rest): string => knp_mk_board($date, $rest, fn (array $g) => knp_deals($g['league'], $g['matches'])), 10, 3);

function knp_league_column(array $rows): string
{
    $count = array();
    foreach ($rows as $m) {
        $count[$m['league']] ??= array($m['league_rec'], 0);
        $count[$m['league']][1]++;
    }
    $html = '';
    foreach (array_slice($count, 0, 28) as [$league, $n]) {
        $html .= '<li><a href="' . esc_url(knp_league_url($league)) . '">' . knp_img('leagues', $league['logo'], 'Logo ' . $league['name'], 20) . '<span>' . esc_html($league['name']) . '</span><b>' . $n . '</b></a></li>';
    }
    return $html === '' ? '' : knp_card('Giải có kèo', '<ul class="knp-lglist">' . $html . '</ul>', knp_url('leagues'));
}
