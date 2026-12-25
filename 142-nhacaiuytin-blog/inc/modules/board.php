<?php
defined('ABSPATH') || exit;

function ncb_print_row(array $m): string
{
    $team = fn (array $t) => ncb_img('teams', $t['logo'], 'Logo ' . $t['name'], 18) . '<b>' . esc_html($t['name']) . '</b>';
    return '<tr><td class="ncb-pricelist-time">' . ncb_mk_when($m) . '</td><td class="ncb-pricelist-match"><a class="ncb-pair" href="' . esc_url(ncb_match_url($m)) . '"><span>' . $team($m['home']) . '</span><span>' . $team($m['away']) . '</span></a></td>'
        . ncb_mk_tds($m, 'mw') . ncb_mk_tds($m, 'ah') . ncb_mk_tds($m, 'ou') . '</tr>';
}

add_filter('ncb_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => ncb_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'ncb_print_row', '', 11);
    return ncb_mk_board($date, $rest, $group, ncb_mk_table(array(), ncb_mk_head(array('Giờ', 'Trận đấu'), array('mw', 'ah', 'ou')), 'ncb_print_row', 'ncb-so-head', 11));
}, 10, 3);

function ncb_column_posts(string $slug, int $limit): array
{
    $category = get_category_by_slug($slug);
    return $category ? get_posts(array('category' => $category->term_id, 'numberposts' => $limit)) : array();
}

function ncb_story(WP_Post $post, bool $large = false): string
{
    $category = get_the_category($post->ID)[0] ?? null;
    return '<article class="ncb-feature' . ($large ? ' ncb-so-lead' : '') . '"><a class="ncb-feature-media" href="' . esc_url(get_permalink($post)) . '" tabindex="-1" aria-hidden="true">'
        . get_the_post_thumbnail($post, $large ? 'large' : 'ncb-unit', array('alt' => get_the_title($post), 'loading' => $large ? 'eager' : 'lazy', 'decoding' => 'async')) . '</a>'
        . '<div>' . ($category ? '<a class="ncb-toptag" href="' . esc_url(get_category_link($category)) . '">' . esc_html($category->name) . '</a>' : '')
        . '<h2><a href="' . esc_url(get_permalink($post)) . '">' . esc_html(get_the_title($post)) . '</a></h2>'
        . '<p>' . esc_html(get_the_excerpt($post)) . '</p></div></article>';
}

function ncb_column(string $slug): string
{
    $posts = ncb_column_posts($slug, 4);
    if (!$posts) {
        return '';
    }
    $category = get_category_by_slug($slug);
    $links = implode('', array_map(fn ($p) => '<li><a href="' . esc_url(get_permalink($p)) . '">' . esc_html(get_the_title($p)) . '</a></li>', array_slice($posts, 1)));
    return '<section class="ncb-column"><h2 class="ncb-column-nametext"><a href="' . esc_url(get_category_link($category)) . '">' . esc_html($category->name) . '</a></h2>' . ncb_story($posts[0]) . '<ul>' . $links . '</ul></section>';
}

const NCB_FIRST_READS = array(
    array('nha-cai-uy-tin-la-gi', 'Uy tín nghĩa là gì, và ai chứng minh được?'),
    array('doc-danh-gia-the-nao', 'Một bài đánh giá được viết cho ai đọc?'),
    array('lua-dao-ca-cuoc', 'Những lời mời nào nên dừng lại ngay?'),
    array('choi-co-trach-nhiem', 'Làm sao giữ được giới hạn của mình?'),
);
