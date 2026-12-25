<?php
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
    if (dvs_is_news()) {
        dvs_news_style();
    }
}, 30);

function dvs_news_style(): void
{
    wp_enqueue_style('dvs-dispatch', dvs_theme_file_url('assets/css/news.css'), array('dvs-app'), null);
}

function dvs_is_news(): bool
{
    return is_singular('post') || is_archive() || is_search() || (is_home() && !is_front_page());
}

add_action('pre_get_posts', function (WP_Query $query) {
    if (!is_admin() && $query->is_main_query() && ($query->is_archive() || $query->is_search() || $query->is_home())) {
        $query->set('posts_per_page', 12);
        if ($query->is_search()) {
            $query->set('post_type', 'post');
        }
    }
});

function dvs_news_crumbs(array $items): string
{
    $html = '<nav class="dvs-dispatch-breadline" aria-label="Đường dẫn"><ol><li><a href="' . esc_url(home_url('/')) . '">Trang chủ</a></li>';
    foreach ($items as [$label, $url]) {
        $html .= $url !== '' ? '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>' : '<li aria-current="page">' . esc_html($label) . '</li>';
    }
    return $html . '</ol></nav>';
}

function dvs_news_time(int $id): string
{
    return '<time datetime="' . esc_attr(get_the_date(DATE_ATOM, $id)) . '">' . esc_html(get_the_date('H:i d/m/Y', $id)) . '</time>';
}

function dvs_news_picture(int $id, string $size, bool $first, string $sizes): string
{
    return get_the_post_thumbnail($id, $size, array(
        'alt' => get_the_title($id),
        'loading' => $first ? 'eager' : 'lazy',
        'decoding' => 'async',
        'sizes' => $sizes,
    ) + ($first ? array('fetchpriority' => 'high') : array()));
}

function dvs_news_card(int $id, bool $first = false): string
{
    $cats = get_the_category($id);
    $url = get_permalink($id);
    $picture = dvs_news_picture($id, 'medium_large', $first, '(max-width: 640px) 94vw, 340px');
    return '<article class="dvs-dispatch-slab">'
        . ($picture !== '' ? '<a class="dvs-dispatch-slab-media" href="' . esc_url($url) . '" tabindex="-1" aria-hidden="true">' . $picture . '</a>' : '')
        . '<div class="dvs-dispatch-slab-core">'
        . ($cats ? '<a class="dvs-dispatch-kind" href="' . esc_url(get_category_link($cats[0])) . '">' . esc_html($cats[0]->name) . '</a>' : '')
        . '<h2 class="dvs-dispatch-slab-label"><a href="' . esc_url($url) . '">' . esc_html(get_the_title($id)) . '</a></h2>'
        . '<p class="dvs-dispatch-slab-phrase">' . esc_html(wp_html_excerpt(get_the_excerpt($id), 120, '…')) . '</p>'
        . '<p class="dvs-dispatch-particulars">' . dvs_news_time($id) . '</p>'
        . '</div></article>';
}

function dvs_news_grid(array $ids, bool $first = false): string
{
    $html = '<div class="dvs-dispatch-lattice">';
    foreach ($ids as $i => $id) {
        $html .= dvs_news_card((int) $id, $first && $i === 0);
    }
    return $html . '</div>';
}

function dvs_news_aside(): string
{
    $html = '<aside class="dvs-dispatch-aside" aria-label="Bài mới và chuyên mục">';
    $ids = get_posts(array('numberposts' => 6, 'fields' => 'ids', 'exclude' => is_singular('post') ? array(get_queried_object_id()) : array()));
    if ($ids) {
        $html .= '<section class="dvs-dispatch-crate"><h2>Bài mới</h2><ul class="dvs-dispatch-forecasts">';
        foreach ($ids as $id) {
            $html .= '<li><a href="' . esc_url(get_permalink($id)) . '">' . dvs_news_picture($id, 'medium', false, '96px') . '<span>' . esc_html(get_the_title($id)) . '</span></a></li>';
        }
        $html .= '</ul></section>';
    }
    $cats = array_filter(get_categories(array('orderby' => 'count', 'order' => 'DESC')), fn ($cat) => (int) $cat->term_id !== (int) get_option('default_category') || $cat->count > 0);
    if ($cats) {
        $html .= '<section class="dvs-dispatch-crate"><h2>Chuyên mục</h2><ul class="dvs-dispatch-cats">';
        foreach ($cats as $cat) {
            $html .= '<li><a href="' . esc_url(get_category_link($cat)) . '">' . esc_html($cat->name) . '</a><b>' . (int) $cat->count . '</b></li>';
        }
        $html .= '</ul></section>';
    }
    return $html . '</aside>';
}

function dvs_news_page(string $main): void
{
    get_header();
    $frame = apply_filters('dvs_news_frame', '', $main);
    echo $frame !== '' ? $frame : '<div class="dvs-dispatch"><main class="dvs-dispatch-content" id="main">' . $main . '</main>' . dvs_news_aside() . '</div>';
    get_footer();
}

function dvs_news_list(string $title, string $lead, array $crumbs): string
{
    global $wp_query;
    $html = dvs_news_crumbs($crumbs) . '<header class="dvs-dispatch-titlebar"><h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . '</header>';
    $ids = wp_list_pluck($wp_query->posts, 'ID');
    if (!$ids) {
        return $html . '<div class="dvs-dispatch-crate dvs-dispatch-nil"><p>Chưa có bài viết phù hợp. Bạn thử từ khóa khác hoặc quay lại sau.</p>' . get_search_form(false) . '</div>';
    }
    $links = paginate_links(array('prev_text' => 'Trước', 'next_text' => 'Sau', 'mid_size' => 1));
    return $html . dvs_news_grid($ids, true) . ($links ? '<nav class="dvs-dispatch-pagerow" aria-label="Phân trang">' . $links . '</nav>' : '');
}

function dvs_news_archive(): void
{
    $term = get_queried_object();
    if (is_search()) {
        $title = 'Tìm kiếm: ' . get_search_query(false);
        $lead = '';
    } elseif ($term instanceof WP_Term) {
        $title = $term->name;
        $lead = wp_strip_all_tags($term->description);
    } else {
        $title = is_home() ? 'Tin tức' : wp_strip_all_tags(get_the_archive_title());
        $lead = '';
    }
    $crumbs = $term instanceof WP_Term && $term->parent ? array(array(get_term($term->parent)->name, (string) get_term_link($term->parent))) : array();
    dvs_news_page(dvs_news_list($title, $lead, array_merge($crumbs, array(array($title, '')))));
}

function dvs_news_single(): void
{
    the_post();
    $id = (int) get_the_ID();
    $cats = get_the_category($id);
    $crumbs = $cats ? array(array($cats[0]->name, get_category_link($cats[0]))) : array();
    $edited = get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('H:i d/m/Y')) : '';
    $html = dvs_news_crumbs(array_merge($crumbs, array(array(get_the_title(), ''))))
        . '<article class="dvs-dispatch-longread"><header class="dvs-dispatch-titlebar"><h1>' . esc_html(get_the_title()) . '</h1>'
        . (has_excerpt() ? '<p>' . esc_html(get_the_excerpt()) . '</p>' : '')
        . '<p class="dvs-dispatch-particulars">' . dvs_news_time($id) . ' · Ban biên tập ' . esc_html(DVS_SITE['brand']) . $edited . '</p></header>';
    $picture = dvs_news_picture($id, 'full', true, '(max-width: 820px) 94vw, 780px');
    if ($picture !== '') {
        $caption = wp_get_attachment_caption((int) get_post_thumbnail_id());
        $html .= '<figure class="dvs-dispatch-coverart">' . $picture . ($caption ? '<figcaption>' . esc_html($caption) . '</figcaption>' : '') . '</figure>';
    }
    $html .= '<div class="entry-content dvs-dispatch-phrase">' . apply_filters('the_content', get_the_content()) . '</div>';
    $tags = get_the_tags();
    if ($tags) {
        $html .= '<p class="dvs-dispatch-tokens">';
        foreach ($tags as $tag) {
            $html .= '<a href="' . esc_url(get_tag_link($tag)) . '" rel="tag">' . esc_html($tag->name) . '</a>';
        }
        $html .= '</p>';
    }
    $html .= '</article>';
    $more = $cats ? get_posts(array('numberposts' => 3, 'fields' => 'ids', 'exclude' => array($id), 'category__in' => wp_list_pluck($cats, 'term_id'))) : array();
    if ($more) {
        $html .= '<section class="dvs-dispatch-others"><h2>Bài viết liên quan</h2>' . dvs_news_grid($more) . '</section>';
    }
    if (comments_open() || get_comments_number()) {
        ob_start();
        comments_template();
        $html .= ob_get_clean();
    }
    dvs_news_page($html);
}

