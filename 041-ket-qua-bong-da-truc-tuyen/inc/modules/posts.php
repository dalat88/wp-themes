<?php
defined('ABSPATH') || exit;

function s103_post_item(WP_Post $post): array
{
    $cat = get_the_category($post->ID)[0] ?? null;
    return array('id' => $post->ID, 'title' => get_the_title($post), 'url' => (string) get_permalink($post), 'cat' => $cat ? $cat->name : '', 'cat_url' => $cat ? (string) get_category_link($cat) : '', 'ts' => (int) get_post_timestamp($post), 'ready' => s103_post_ready($post), 'lead' => wp_trim_words((string) $post->post_excerpt, 28));
}

function s103_post_ready(WP_Post $post): bool
{
    return trim(wp_strip_all_tags((string) $post->post_content)) !== '';
}

function s103_posts(int $max = 6, string $cat = '', int $skip = 0): array
{
    $args = array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $max, 'offset' => $skip, 'ignore_sticky_posts' => true, 'no_found_rows' => true);
    if ($cat !== '') {
        $args['category_name'] = $cat;
    }
    if (!is_single()) {
        return array_map('s103_post_item', get_posts($args));
    }
    $here = get_queried_object();
    $args = array('offset' => 0, 'post__not_in' => array($here->ID)) + $args;
    $list = get_posts($args + array('date_query' => array(array('before' => $here->post_date))));
    if (count($list) < $max) {
        $args['post__not_in'] = array_merge($args['post__not_in'], array_column($list, 'ID'));
        $list = array_merge($list, get_posts(array('posts_per_page' => $max - count($list)) + $args));
    }
    return array_map('s103_post_item', $list);
}

function s103_post_cats(): array
{
    $own = array_keys(s103_content_json('categories.json'));
    $out = array();
    foreach ($own as $slug) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term) {
            $out[] = array('slug' => $slug, 'name' => $term->name, 'url' => (string) get_category_link($term), 'count' => (int) $term->count);
        }
    }
    return $out;
}

function s103_pages_links(): string
{
    $links = paginate_links(array('type' => 'array', 'mid_size' => 1, 'prev_text' => s103_icon('left', 16) . '<span class="s103-sr">Trang trước</span>', 'next_text' => s103_icon('right', 16) . '<span class="s103-sr">Trang sau</span>'));
    return $links ? '<nav class="s103-pager" aria-label="Phân trang">' . implode('', $links) . '</nav>' : '';
}

function s103_cat_nav(string $here = ''): string
{
    $html = '';
    foreach (s103_post_cats() as $c) {
        $html .= '<a href="' . esc_url($c['url']) . '"' . ($c['slug'] === $here ? ' aria-current="page"' : '') . '>' . esc_html($c['name']) . ' <small>' . $c['count'] . '</small></a>';
    }
    return '<nav class="s103-cats" aria-label="Chuyên mục bài viết">' . $html . '</nav>';
}
