<?php
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
    if (smb_is_news()) {
        smb_news_style();
    }
}, 30);

function smb_news_style(): void
{
    wp_enqueue_style('smb-bulletin', smb_theme_file_url('assets/css/news.css'), array('smb-app'), null);
}

function smb_is_news(): bool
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

function smb_news_crumbs(array $items): string
{
    $html = '<nav class="smb-bulletin-pathway" aria-label="Đường dẫn"><ol><li><a href="' . esc_url(home_url('/')) . '">Trang chủ</a></li>';
    foreach ($items as [$label, $url]) {
        $html .= $url !== '' ? '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>' : '<li aria-current="page">' . esc_html($label) . '</li>';
    }
    return $html . '</ol></nav>';
}

function smb_news_time(int $id): string
{
    return '<time datetime="' . esc_attr(get_the_date(DATE_ATOM, $id)) . '">' . esc_html(get_the_date('H:i d/m/Y', $id)) . '</time>';
}

function smb_news_picture(int $id, string $size, bool $first, string $sizes): string
{
    return get_the_post_thumbnail($id, $size, array(
        'alt' => get_the_title($id),
        'loading' => $first ? 'eager' : 'lazy',
        'decoding' => 'async',
        'sizes' => $sizes,
    ) + ($first ? array('fetchpriority' => 'high') : array()));
}

function smb_news_card(int $id, bool $first = false): string
{
    $cats = get_the_category($id);
    $url = get_permalink($id);
    $picture = smb_news_picture($id, 'medium_large', $first, '(max-width: 640px) 94vw, 340px');
    return '<article class="smb-bulletin-plate">'
        . ($picture !== '' ? '<a class="smb-bulletin-plate-image" href="' . esc_url($url) . '" tabindex="-1" aria-hidden="true">' . $picture . '</a>' : '')
        . '<div class="smb-bulletin-plate-core">'
        . ($cats ? '<a class="smb-bulletin-category" href="' . esc_url(get_category_link($cats[0])) . '">' . esc_html($cats[0]->name) . '</a>' : '')
        . '<h2 class="smb-bulletin-plate-topic"><a href="' . esc_url($url) . '">' . esc_html(get_the_title($id)) . '</a></h2>'
        . '<p class="smb-bulletin-plate-prose">' . esc_html(wp_html_excerpt(get_the_excerpt($id), 120, '…')) . '</p>'
        . '<p class="smb-bulletin-extra">' . smb_news_time($id) . '</p>'
        . '</div></article>';
}

function smb_news_grid(array $ids, bool $first = false): string
{
    $html = '<div class="smb-bulletin-mesh">';
    foreach ($ids as $i => $id) {
        $html .= smb_news_card((int) $id, $first && $i === 0);
    }
    return $html . '</div>';
}

function smb_news_aside(): string
{
    $html = '<aside class="smb-bulletin-aside" aria-label="Bài mới và chuyên mục">';
    $ids = get_posts(array('numberposts' => 6, 'fields' => 'ids', 'exclude' => is_singular('post') ? array(get_queried_object_id()) : array()));
    if ($ids) {
        $html .= '<section class="smb-bulletin-container"><h2>Bài mới</h2><ul class="smb-bulletin-postlist">';
        foreach ($ids as $id) {
            $html .= '<li><a href="' . esc_url(get_permalink($id)) . '">' . smb_news_picture($id, 'medium', false, '96px') . '<span>' . esc_html(get_the_title($id)) . '</span></a></li>';
        }
        $html .= '</ul></section>';
    }
    $cats = array_filter(get_categories(array('orderby' => 'count', 'order' => 'DESC')), fn ($cat) => (int) $cat->term_id !== (int) get_option('default_category') || $cat->count > 0);
    if ($cats) {
        $html .= '<section class="smb-bulletin-container"><h2>Chuyên mục</h2><ul class="smb-bulletin-cats">';
        foreach ($cats as $cat) {
            $html .= '<li><a href="' . esc_url(get_category_link($cat)) . '">' . esc_html($cat->name) . '</a><b>' . (int) $cat->count . '</b></li>';
        }
        $html .= '</ul></section>';
    }
    return $html . '</aside>';
}

function smb_news_page(string $main): void
{
    get_header();
    $frame = apply_filters('smb_news_frame', '', $main);
    echo $frame !== '' ? $frame : '<div class="smb-bulletin"><main class="smb-bulletin-content" id="main">' . $main . '</main>' . smb_news_aside() . '</div>';
    get_footer();
}

function smb_news_list(string $title, string $lead, array $crumbs): string
{
    global $wp_query;
    $html = smb_news_crumbs($crumbs) . '<header class="smb-bulletin-frontline"><h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . '</header>';
    $ids = wp_list_pluck($wp_query->posts, 'ID');
    if (!$ids) {
        return $html . '<div class="smb-bulletin-container smb-bulletin-blankbox"><p>Chưa có bài viết phù hợp. Bạn thử từ khóa khác hoặc quay lại sau.</p>' . get_search_form(false) . '</div>';
    }
    $links = paginate_links(array('prev_text' => 'Trước', 'next_text' => 'Sau', 'mid_size' => 1));
    return $html . smb_news_grid($ids, true) . ($links ? '<nav class="smb-bulletin-leaves" aria-label="Phân trang">' . $links . '</nav>' : '');
}

function smb_news_archive(): void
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
    smb_news_page(smb_news_list($title, $lead, array_merge($crumbs, array(array($title, '')))));
}

function smb_news_single(): void
{
    the_post();
    $id = (int) get_the_ID();
    $cats = get_the_category($id);
    $crumbs = $cats ? array(array($cats[0]->name, get_category_link($cats[0]))) : array();
    $edited = get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('H:i d/m/Y')) : '';
    $html = smb_news_crumbs(array_merge($crumbs, array(array(get_the_title(), ''))))
        . '<article class="smb-bulletin-chronicle"><header class="smb-bulletin-frontline"><h1>' . esc_html(get_the_title()) . '</h1>'
        . (has_excerpt() ? '<p>' . esc_html(get_the_excerpt()) . '</p>' : '')
        . '<p class="smb-bulletin-extra">' . smb_news_time($id) . ' · Ban biên tập ' . esc_html(SMB_SITE['brand']) . $edited . '</p></header>';
    $picture = smb_news_picture($id, 'full', true, '(max-width: 820px) 94vw, 780px');
    if ($picture !== '') {
        $caption = wp_get_attachment_caption((int) get_post_thumbnail_id());
        $html .= '<figure class="smb-bulletin-jacket">' . $picture . ($caption ? '<figcaption>' . esc_html($caption) . '</figcaption>' : '') . '</figure>';
    }
    $html .= '<div class="entry-content smb-bulletin-prose">' . apply_filters('the_content', get_the_content()) . '</div>';
    $tags = get_the_tags();
    if ($tags) {
        $html .= '<p class="smb-bulletin-chips">';
        foreach ($tags as $tag) {
            $html .= '<a href="' . esc_url(get_tag_link($tag)) . '" rel="tag">' . esc_html($tag->name) . '</a>';
        }
        $html .= '</p>';
    }
    $html .= '</article>';
    $more = $cats ? get_posts(array('numberposts' => 3, 'fields' => 'ids', 'exclude' => array($id), 'category__in' => wp_list_pluck($cats, 'term_id'))) : array();
    if ($more) {
        $html .= '<section class="smb-bulletin-further"><h2>Bài viết liên quan</h2>' . smb_news_grid($more) . '</section>';
    }
    if (comments_open() || get_comments_number()) {
        ob_start();
        comments_template();
        $html .= ob_get_clean();
    }
    smb_news_page($html);
}

