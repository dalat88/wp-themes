<?php
defined('ABSPATH') || exit;

function nch_change_cell(array $m): string
{
    [, $mk, $side, , , $pct] = nch_mk_moves(array($m))[0] ?? array(null, '', '', '', '', 0.0);
    if (!$pct) {
        return '<td class="nch-bazaar-first nch-bazaar-none">—</td>';
    }
    return '<td class="nch-bazaar-first"><b class="nch-change nch-be-' . ($pct > 0 ? 'up' : 'down') . '" title="' . esc_attr(NCH_MK_MARKETS[$mk][0] . ' · ' . $side) . '">' . ($pct > 0 ? '▲' : '▼') . ' ' . esc_html(number_format(abs($pct), 0)) . '%</b></td>';
}

function nch_news_row(array $m): string
{
    return '<tr><td class="nch-bazaar-time">' . nch_mk_when($m) . '</td><td class="nch-bazaar-match">' . nch_mk_teams($m) . '</td>'
        . nch_mk_tds($m, 'ou') . nch_mk_tds($m, 'mw') . nch_mk_tds($m, 'ah') . nch_change_cell($m) . '</tr>';
}

function nch_news_head(): string
{
    return preg_replace('~</tr>~', '<th class="nch-bazaar-first" rowspan="2">Đổi</th></tr>', nch_mk_head(array('Giờ', 'Trận đấu'), array('ou', 'mw', 'ah')), 1);
}

add_filter('nch_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => nch_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'nch_news_row', '', 12);
    return nch_mk_board($date, $rest, $group, nch_mk_table(array(), nch_news_head(), 'nch_news_row', 'nch-be-head', 12));
}, 10, 3);

function nch_desk_posts(string $slug, int $limit): array
{
    $category = get_category_by_slug($slug);
    return $category ? get_posts(array('category' => $category->term_id, 'numberposts' => $limit)) : array();
}

function nch_headline(WP_Post $post, bool $large = false): string
{
    return '<a class="nch-headpic' . ($large ? ' nch-be-lead' : '') . '" href="' . esc_url(get_permalink($post)) . '">'
        . get_the_post_thumbnail($post, $large ? 'large' : 'nch-sheet', array('alt' => get_the_title($post), 'loading' => $large ? 'eager' : 'lazy', 'decoding' => 'async'))
        . '<span><small>' . esc_html(get_the_category($post->ID)[0]->name ?? '') . '</small><b>' . esc_html(get_the_title($post)) . '</b>' . ($large ? '<em>' . esc_html(get_the_excerpt($post)) . '</em>' : '') . '</span></a>';
}

function nch_wire(int $limit): string
{
    $html = $day = '';
    foreach (get_posts(array('numberposts' => $limit)) as $post) {
        $date = get_the_date('d/m', $post);
        $html .= $date === $day ? '' : '<li class="nch-wire-dayone">' . esc_html($date === nch_today('d/m') ? 'Hôm nay' : 'Ngày ' . $date) . '</li>';
        $day = $date;
        $html .= '<li><time datetime="' . esc_attr(get_the_date(DATE_ATOM, $post)) . '">' . esc_html(get_the_date('H:i', $post)) . '</time><a href="' . esc_url(get_permalink($post)) . '">' . esc_html(get_the_title($post)) . '</a></li>';
    }
    return $html === '' ? '' : nch_card('Dòng tin', '<ol class="nch-wire">' . $html . '</ol>', nch_url('news'));
}

function nch_runner(array $moves): string
{
    $html = '';
    foreach ($moves as [$m, $mk, $side, $was, $now, $pct]) {
        $html .= '<a href="' . esc_url(nch_match_url($m)) . '"><b>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</b> <small>' . esc_html(NCH_MK_MARKETS[$mk][0] . ' ' . $side) . '</small> <s>' . esc_html($was) . '</s> <span class="nch-change nch-be-' . ($pct > 0 ? 'up' : 'down') . '">' . ($pct > 0 ? '▲' : '▼') . ' ' . esc_html($now) . '</span></a>';
    }
    return $html === '' ? '' : '<nav class="nch-runner" aria-label="Giá vừa đổi">' . $html . '</nav>';
}
