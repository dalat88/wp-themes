<?php
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
    if (sm_is_news()) {
        sm_news_style();
    }
}, 30);

function sm_news_style(): void
{
    wp_enqueue_style('m7-news', sm_theme_file_url('assets/css/news.css'), array('m7-app'), null);
}

function sm_is_news(): bool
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

function sm_news_crumbs(array $items): string
{
    $html = '<nav class="m7-news-crumbs" aria-label="Đường dẫn"><ol><li><a href="' . esc_url(home_url('/')) . '">Trang chủ</a></li>';
    foreach ($items as [$label, $url]) {
        $html .= $url !== '' ? '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>' : '<li aria-current="page">' . esc_html($label) . '</li>';
    }
    return $html . '</ol></nav>';
}

function sm_news_time(int $id): string
{
    return '<time datetime="' . esc_attr(get_the_date(DATE_ATOM, $id)) . '">' . esc_html(get_the_date('H:i d/m/Y', $id)) . '</time>';
}

function sm_news_picture(int $id, string $size, bool $first, string $sizes): string
{
    return get_the_post_thumbnail($id, $size, array(
        'alt' => get_the_title($id),
        'loading' => $first ? 'eager' : 'lazy',
        'decoding' => 'async',
        'sizes' => $sizes,
    ) + ($first ? array('fetchpriority' => 'high') : array()));
}

function sm_news_card(int $id, bool $first = false): string
{
    $cats = get_the_category($id);
    $url = get_permalink($id);
    $picture = sm_news_picture($id, 'medium_large', $first, '(max-width: 640px) 94vw, 340px');
    return '<article class="m7-news-card">'
        . ($picture !== '' ? '<a class="m7-news-card-pic" href="' . esc_url($url) . '" tabindex="-1" aria-hidden="true">' . $picture . '</a>' : '')
        . '<div class="m7-news-card-body">'
        . ($cats ? '<a class="m7-news-cat" href="' . esc_url(get_category_link($cats[0])) . '">' . esc_html($cats[0]->name) . '</a>' : '')
        . '<h2 class="m7-news-card-title"><a href="' . esc_url($url) . '">' . esc_html(get_the_title($id)) . '</a></h2>'
        . '<p class="m7-news-card-text">' . esc_html(wp_html_excerpt(get_the_excerpt($id), 120, '…')) . '</p>'
        . '<p class="m7-news-meta">' . sm_news_time($id) . '</p>'
        . '</div></article>';
}

function sm_news_grid(array $ids, bool $first = false): string
{
    $html = '<div class="m7-news-grid">';
    foreach ($ids as $i => $id) {
        $html .= sm_news_card((int) $id, $first && $i === 0);
    }
    return $html . '</div>';
}

function sm_news_aside(): string
{
    $html = '<aside class="m7-news-aside" aria-label="Bài mới và chuyên mục">';
    $ids = get_posts(array('numberposts' => 6, 'fields' => 'ids', 'exclude' => is_singular('post') ? array(get_queried_object_id()) : array()));
    if ($ids) {
        $html .= '<section class="m7-news-box"><h2>Bài mới</h2><ul class="m7-news-latest">';
        foreach ($ids as $id) {
            $html .= '<li><a href="' . esc_url(get_permalink($id)) . '">' . sm_news_picture($id, 'medium', false, '96px') . '<span>' . esc_html(get_the_title($id)) . '</span></a></li>';
        }
        $html .= '</ul></section>';
    }
    $cats = array_filter(get_categories(array('orderby' => 'count', 'order' => 'DESC')), fn ($cat) => (int) $cat->term_id !== (int) get_option('default_category') || $cat->count > 0);
    if ($cats) {
        $html .= '<section class="m7-news-box"><h2>Chuyên mục</h2><ul class="m7-news-cats">';
        foreach ($cats as $cat) {
            $html .= '<li><a href="' . esc_url(get_category_link($cat)) . '">' . esc_html($cat->name) . '</a><b>' . (int) $cat->count . '</b></li>';
        }
        $html .= '</ul></section>';
    }
    return $html . '</aside>';
}

function sm_news_page(string $main): void
{
    get_header();
    $frame = apply_filters('sm_news_frame', '', $main);
    echo $frame !== '' ? $frame : '<div class="m7-news"><main class="m7-news-main" id="main">' . $main . '</main>' . sm_news_aside() . '</div>';
    get_footer();
}

function sm_news_list(string $title, string $lead, array $crumbs): string
{
    global $wp_query;
    $html = sm_news_crumbs($crumbs) . '<header class="m7-news-head"><h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . '</header>';
    $ids = wp_list_pluck($wp_query->posts, 'ID');
    if (!$ids) {
        return $html . '<div class="m7-news-box m7-news-none"><p>Chưa có bài viết phù hợp. Bạn thử từ khóa khác hoặc quay lại sau.</p>' . get_search_form(false) . '</div>';
    }
    $links = paginate_links(array('prev_text' => 'Trước', 'next_text' => 'Sau', 'mid_size' => 1));
    return $html . sm_news_grid($ids, true) . ($links ? '<nav class="m7-news-pages" aria-label="Phân trang">' . $links . '</nav>' : '');
}

function sm_news_archive(): void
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
    sm_news_page(sm_news_list($title, $lead, array_merge($crumbs, array(array($title, '')))));
}

function sm_news_single(): void
{
    the_post();
    $id = (int) get_the_ID();
    $cats = get_the_category($id);
    $crumbs = $cats ? array(array($cats[0]->name, get_category_link($cats[0]))) : array();
    $edited = get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('H:i d/m/Y')) : '';
    $html = sm_news_crumbs(array_merge($crumbs, array(array(get_the_title(), ''))))
        . '<article class="m7-news-story"><header class="m7-news-head"><h1>' . esc_html(get_the_title()) . '</h1>'
        . (has_excerpt() ? '<p>' . esc_html(get_the_excerpt()) . '</p>' : '')
        . '<p class="m7-news-meta">' . sm_news_time($id) . ' · Ban biên tập ' . esc_html(SM_SITE['brand']) . $edited . '</p></header>';
    $picture = sm_news_picture($id, 'full', true, '(max-width: 820px) 94vw, 780px');
    if ($picture !== '') {
        $caption = wp_get_attachment_caption((int) get_post_thumbnail_id());
        $html .= '<figure class="m7-news-cover">' . $picture . ($caption ? '<figcaption>' . esc_html($caption) . '</figcaption>' : '') . '</figure>';
    }
    $html .= '<div class="entry-content m7-news-text">' . apply_filters('the_content', get_the_content()) . '</div>';
    $tags = get_the_tags();
    if ($tags) {
        $html .= '<p class="m7-news-tags">';
        foreach ($tags as $tag) {
            $html .= '<a href="' . esc_url(get_tag_link($tag)) . '" rel="tag">' . esc_html($tag->name) . '</a>';
        }
        $html .= '</p>';
    }
    $html .= '</article>';
    $more = $cats ? get_posts(array('numberposts' => 3, 'fields' => 'ids', 'exclude' => array($id), 'category__in' => wp_list_pluck($cats, 'term_id'))) : array();
    if ($more) {
        $html .= '<section class="m7-news-more"><h2>Bài viết liên quan</h2>' . sm_news_grid($more) . '</section>';
    }
    if (comments_open() || get_comments_number()) {
        ob_start();
        comments_template();
        $html .= ob_get_clean();
    }
    sm_news_page($html);
}

function sm_news_missing(): void
{
    sm_news_style();
    $html = sm_news_crumbs(array(array('Không tìm thấy trang', '')))
        . '<header class="m7-news-head"><h1>Không tìm thấy trang</h1><p>Địa chỉ có thể đã thay đổi hoặc không còn tồn tại. Hãy tìm theo từ khóa hoặc xem các bài mới nhất.</p></header>'
        . '<div class="m7-news-box m7-news-none">' . get_search_form(false) . '</div>';
    $ids = get_posts(array('numberposts' => 6, 'fields' => 'ids'));
    sm_news_page($html . ($ids ? '<section class="m7-news-more"><h2>Bài mới</h2>' . sm_news_grid($ids) . '</section>' : ''));
}
