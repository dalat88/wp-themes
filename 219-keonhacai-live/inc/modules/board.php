<?php
defined('ABSPATH') || exit;

function knl_tiles(array $m, string $mk): string
{
    $cells = knl_mk_cells($m, $mk);
    [$label, $sides, $line] = KNL_MK_MARKETS[$mk];
    $names = $line ? array_merge(array($label), $sides) : $sides;
    if (!$cells) {
        return '<div class="knl-pricebox knl-as-empty"><small>' . esc_html($label) . '</small>—</div>';
    }
    return '<div class="knl-pricebox">' . implode('', array_map(fn ($n, $c) => '<span><small>' . esc_html($n) . '</small>' . $c . '</span>', $names, $cells)) . '</div>';
}

function knl_strip(array $m): string
{
    return '<li class="knl-ribbon">' . knl_mk_when($m) . knl_mk_teams($m, 20) . knl_tiles($m, 'ah') . knl_tiles($m, 'ou') . knl_tiles($m, 'mw') . '</li>';
}

function knl_strips(array $league, array $matches): string
{
    return '<section class="knl-cluster">' . knl_league_head($league, knl_group_count(count($matches))) . '<ul class="knl-strips">' . implode('', array_map('knl_strip', $matches)) . '</ul></section>';
}

add_filter('knl_odds_board', fn ($html, string $date, bool $rest): string => knl_mk_board($date, $rest, fn (array $g) => knl_strips($g['league'], $g['matches'])), 10, 3);

function knl_pane_matches(array $rows): string
{
    $html = '';
    $league = 0;
    foreach ($rows as $m) {
        if ($m['league'] !== $league) {
            $league = $m['league'];
            $html .= '<li class="knl-slot-series">' . knl_img('leagues', $m['league_rec']['logo'], 'Logo ' . $m['league_rec']['name'], 16) . esc_html($m['league_rec']['name']) . '</li>';
        }
        $line = $m['odds']['ah'][0] ?? null;
        $html .= '<li><a class="knl-slot" href="' . esc_url(knl_match_url($m)) . '">' . knl_mk_when($m) . '<span><b>' . esc_html($m['home']['name']) . '</b><b>' . esc_html($m['away']['name']) . '</b></span>' . (is_numeric($line) ? '<em title="Mức chấp">' . esc_html((string) (float) $line) . '</em>' : '') . '</a></li>';
    }
    return $html === '' ? knl_empty('Chưa có trận nào có kèo.') : '<ol class="knl-slots">' . $html . '</ol>';
}
