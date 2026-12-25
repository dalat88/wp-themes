<?php
defined('ABSPATH') || exit;

function s299_seo(): array
{
    static $memo = null;
    if ($memo !== null && did_action('wp_head')) {
        return $memo;
    }
    $view = s299_view();
    $brand = get_bloginfo('name') ?: S299_SITE['brand'];
    $seo = array('title' => '', 'desc' => '', 'url' => '', 'index' => true, 'type' => 'website', 'name' => $brand);
    if (is_404()) {
        return $memo = array('title' => 'Không tìm thấy trang', 'index' => false) + $seo;
    }
    if (is_front_page()) {
        $seo = array('title' => S299_SITE['title'], 'desc' => S299_SITE['desc'], 'url' => home_url('/')) + $seo;
    } elseif ($view['view'] !== '') {
        $seo = array('title' => $view['title'], 'desc' => $view['desc'] ?: $view['lead'], 'url' => $view['canonical'] ?: (string) get_permalink(), 'index' => $view['index'] && !array_diff(array_keys($_GET), array('utm_source', 'utm_medium', 'utm_campaign', 'fbclid', 'gclid'))) + $seo;
    } elseif (is_singular()) {
        $post = get_queried_object();
        $ready = trim(wp_strip_all_tags((string) $post->post_content)) !== '';
        $seo = array('title' => get_the_title($post), 'desc' => $post->post_excerpt ?: wp_trim_words(wp_strip_all_tags((string) $post->post_content), 28), 'url' => (string) get_permalink($post), 'index' => $ready, 'type' => is_single() ? 'article' : 'website') + $seo;
    } elseif (is_category() || is_tag() || is_tax()) {
        $term = get_queried_object();
        $page = max(1, (int) get_query_var('paged'));
        $url = (string) get_term_link($term);
        $seo = array('title' => $term->name . ($page > 1 ? ', trang ' . $page : ''), 'desc' => wp_strip_all_tags((string) $term->description), 'url' => $page > 1 ? trailingslashit($url) . 'page/' . $page . '/' : $url, 'index' => is_category() && s299_seo_ready()) + $seo;
    } elseif (is_home()) {
        $page = max(1, (int) get_query_var('paged'));
        $url = (string) get_permalink((int) get_option('page_for_posts'));
        $seo = array('title' => get_the_title((int) get_option('page_for_posts')) . ($page > 1 ? ', trang ' . $page : ''), 'desc' => (string) get_post_field('post_excerpt', (int) get_option('page_for_posts')), 'url' => $page > 1 ? $url . 'page/' . $page . '/' : $url, 'index' => s299_seo_ready()) + $seo;
    } elseif (is_search()) {
        $seo = array('title' => 'Tìm: ' . get_search_query(false), 'index' => false) + $seo;
    } else {
        $seo = array('title' => wp_strip_all_tags(get_the_archive_title()), 'index' => false) + $seo;
    }
    return $memo = $seo;
}

function s299_seo_ready(): bool
{
    global $wp_query;
    foreach ((array) $wp_query->posts as $post) {
        if (trim(wp_strip_all_tags((string) $post->post_content)) !== '') {
            return true;
        }
    }
    return false;
}

function s299_seo_plugin(): bool
{
    return defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION');
}

function s299_seo_owned(): bool
{
    $view = s299_view()['view'];
    return $view !== '' && $view !== 'doc';
}

function s299_seo_title(): string
{
    $seo = s299_seo();
    return is_front_page() || mb_strlen($seo['title']) > 52 ? $seo['title'] : $seo['title'] . ' | ' . $seo['name'];
}

add_filter('pre_get_document_title', fn ($title) => s299_seo_plugin() && !s299_seo_owned() ? $title : s299_seo_title(), 30);
add_filter('rank_math/frontend/title', fn ($title) => s299_seo_owned() && (!is_front_page() || trim((string) $title) === '') ? s299_seo_title() : $title, 20);
add_filter('rank_math/frontend/description', fn ($desc) => s299_seo_owned() && (!is_front_page() || trim((string) $desc) === '') ? s299_seo()['desc'] : $desc, 20);
add_filter('rank_math/frontend/canonical', fn ($url) => s299_seo_owned() && s299_seo()['url'] !== '' ? s299_seo()['url'] : $url, 20);
add_filter('rank_math/opengraph/url', fn ($url) => s299_seo_owned() && s299_seo()['url'] !== '' ? s299_seo()['url'] : $url, 20);
add_filter('rank_math/frontend/robots', fn ($robots) => s299_seo()['index'] ? $robots : array('index' => 'noindex', 'follow' => 'follow'), 20);

remove_action('wp_head', 'rel_canonical');
add_filter('wp_robots', function (array $robots): array {
    if (!s299_seo()['index']) {
        unset($robots['max-image-preview']);
        unset($robots['index']);
        $robots['noindex'] = true;
        if (empty($robots['nofollow'])) {
            $robots['follow'] = true;
        } else {
            unset($robots['follow']);
        }
        return $robots;
    }
    return $robots;
}, 20);

add_action('wp_head', function () {
    $seo = s299_seo();
    if (!s299_seo_plugin()) {
        if ($seo['desc'] !== '') {
            echo '<meta name="description" content="' . esc_attr($seo['desc']) . '">' . "\n";
        }
        if ($seo['url'] !== '') {
            echo '<link rel="canonical" href="' . esc_url($seo['url']) . '">' . "\n";
        }
        $image = is_singular() ? (string) get_the_post_thumbnail_url(null, 'large') : '';
        foreach (array('og:locale' => 'vi_VN', 'og:type' => $seo['type'], 'og:site_name' => $seo['name'], 'og:title' => $seo['title'], 'og:description' => $seo['desc'], 'og:url' => $seo['url'], 'og:image' => $image ?: s299_theme_file_url(is_file(get_stylesheet_directory() . '/assets/img/og-default.jpg') ? 'assets/img/og-default.jpg' : 'assets/img/share.png')) as $key => $value) {
            if ($value !== '') {
                echo '<meta property="' . $key . '" content="' . esc_attr($value) . '">' . "\n";
            }
        }
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    }
    $graph = s299_schema($seo);
    if ($graph) {
        echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $graph), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>' . "\n";
    }
}, 3);

function s299_schema(array $seo): array
{
    if ($seo['url'] === '') {
        return array();
    }
    $graph = array();
    $home = home_url('/');
    if (!s299_seo_plugin()) {
        $graph[] = array('@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home, 'name' => $seo['name'], 'inLanguage' => 'vi', 'potentialAction' => array('@type' => 'SearchAction', 'target' => $home . '?s={search_term_string}', 'query-input' => 'required name=search_term_string'));
        if (is_single() && $seo['index']) {
            $post = get_queried_object();
            $graph[] = array('@type' => 'Article', 'headline' => $seo['title'], 'mainEntityOfPage' => $seo['url'], 'datePublished' => get_the_date('c', $post), 'dateModified' => get_the_modified_date('c', $post), 'inLanguage' => 'vi', 'publisher' => array('@type' => 'Organization', 'name' => $seo['name'], 'url' => $home));
        }
    }
    $crumbs = s299_crumb_list();
    if (count($crumbs) > 1 && (!s299_seo_plugin() || s299_seo_owned())) {
        $list = array();
        foreach ($crumbs as $i => [$name, $url]) {
            $list[] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => $url ?: $seo['url']);
        }
        $graph[] = array('@type' => 'BreadcrumbList', 'itemListElement' => $list);
    }
    return array_merge($graph, s299_view()['schema']);
}

function s299_crumb_list(): array
{
    $list = array(array('Trang chủ', home_url('/')));
    $view = s299_view();
    if (is_front_page() || is_404()) {
        return $list;
    }
    $news = (int) get_option('page_for_posts');
    if ($view['view'] !== '') {
        return array_merge($list, $view['crumbs'], array(array($view['title'], '')));
    }
    if ((is_single() || is_category()) && $news) {
        $list[] = array(get_the_title($news), (string) get_permalink($news));
    }
    if (is_single()) {
        $cat = get_the_category()[0] ?? null;
        if ($cat) {
            $list[] = array($cat->name, (string) get_category_link($cat));
        }
    }
    $list[] = array(s299_seo()['title'], '');
    return $list;
}

function s299_crumbs(): string
{
    $html = '';
    foreach (s299_crumb_list() as [$name, $url]) {
        $html .= '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . esc_html($name) . '</a>' : '<span aria-current="page">' . esc_html($name) . '</span>') . '</li>';
    }
    return '<nav class="s299-crumbs" aria-label="Đường dẫn"><ol>' . $html . '</ol></nav>';
}

add_filter('wp_sitemaps_posts_query_args', function (array $args): array {
    global $wpdb;
    $ids = array_map('intval', $wpdb->get_col("SELECT ID FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type IN ('post', 'page') AND post_content = ''"));
    $keep = array_filter(array_map('s299_view_page', array_keys(S299_SITE['views'])));
    $keep[] = (int) get_option('page_on_front');
    $args['post__not_in'] = array_merge((array) ($args['post__not_in'] ?? array()), array_values(array_diff($ids, $keep)));
    return $args;
});
add_filter('rank_math/sitemap/entry', function ($entry, $type, $object) {
    if ($type === 'post' && $object instanceof stdClass && isset($object->ID, $object->post_content) && trim((string) $object->post_content) === '' && !in_array((int) $object->ID, array_map('s299_view_page', array_keys(S299_SITE['views'])), true)) {
        return false;
    }
    return $entry;
}, 10, 3);
add_filter('wp_sitemaps_add_provider', fn ($provider, $name) => $name === 'users' ? false : $provider, 10, 2);
