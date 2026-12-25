<?php
defined('ABSPATH') || exit;

function utdc_is_front(): bool
{
    static $front = null;
    if ($front === null) {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
        $front = !is_admin() && !wp_doing_ajax() && !wp_doing_cron() && PHP_SAPI !== 'cli'
            && !str_contains($uri, '/' . rest_get_url_prefix() . '/') && !isset($_GET['rest_route']);
    }
    return $front;
}

add_action('init', function () {
    if (utdc_is_front()) {
        remove_action('init', '_register_theme_block_patterns');
    }
}, 0);

remove_action('wp_head', 'wp_print_font_faces', 50);
remove_action('wp_head', 'wp_print_font_faces_from_style_variations', 50);

remove_action('wp_head', 'rest_output_link_wp_head', 10);
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'wp_oembed_add_host_js');
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('template_redirect', 'rest_output_link_header', 11);
remove_action('template_redirect', 'wp_shortlink_header', 11);
add_filter('feed_links_show_comments_feed', '__return_false');
add_action('after_setup_theme', fn () => remove_action('wp_head', 'generate_pingback_header'), 30);

add_filter('pings_open', '__return_false');
add_filter('wp_headers', function ($headers) {
    unset($headers['X-Pingback']);
    return $headers;
});

add_action('wp_enqueue_scripts', fn () => wp_dequeue_style('generate-comments'), 30);

add_filter('language_attributes', fn ($attr) => preg_replace('/lang="[^"]*"/', 'lang="vi"', $attr));
add_filter('document_title_separator', fn () => '|');

add_filter('document_title_parts', function ($parts) {
    if (utdc_view() !== '') {
        return $parts;
    }
    if (is_search()) {
        $parts['title'] = 'Kết quả tìm kiếm “' . get_search_query(false) . '”';
    } elseif (is_404()) {
        $parts['title'] = 'Không tìm thấy trang';
    } elseif (is_date() || is_author()) {
        $parts['title'] = wp_strip_all_tags(get_the_archive_title());
    } elseif (is_category() || is_tag()) {
        $term = get_queried_object();
        $seo = trim(preg_replace('/%[a-z_]+%/', '', (string) get_term_meta($term->term_id, 'rank_math_title', true)));
        $parts['title'] = $seo !== '' ? $seo : (is_tag() ? $term->name . ': tin tức, nhận định mới nhất' : $term->name);
    }
    if (isset($parts['page'])) {
        $parts['page'] = 'Trang ' . max(2, (int) get_query_var('paged'), (int) get_query_var('page'));
    }
    if (is_singular() && utdc_seo_plugin() === '' && ($seo = utdc_post_seo('title')) !== '') {
        return array('title' => $seo);
    }
    return $parts;
});

function utdc_post_seo(string $field): string
{
    $key = array('title' => 'rank_math_title', 'desc' => 'rank_math_description', 'keywords' => 'rank_math_focus_keyword')[$field] ?? '';
    $id = (int) get_queried_object_id();
    if ($key === '' || !$id) {
        return '';
    }
    return trim((string) preg_replace(array('/%[a-z_]+%/', '/\s+/u'), array('', ' '), (string) get_post_meta($id, $key, true)));
}

add_filter('wp_lazy_loading_enabled', fn ($on, $tag, $context) => $context === 'the_content' ? false : $on, 10, 3);

add_filter('the_content', fn ($html) => str_contains($html, '<table') ? (string) preg_replace('~<table(?![^>]*class="(?:[^"]*\s)?utdc-)(?:\s[^>]*)?>.*?</table>~is', '<div class="utdc-sheetwrap">$0</div>', $html) : $html, 30);

add_filter('get_the_archive_title_prefix', '__return_empty_string');
add_filter('get_the_archive_title', function ($title) {
    if (is_year()) {
        return 'Năm ' . get_the_date('Y');
    }
    if (is_month()) {
        return 'Tháng ' . get_the_date('m/Y');
    }
    if (is_day()) {
        return 'Ngày ' . get_the_date('d/m/Y');
    }
    if (is_author()) {
        return 'Bài viết của ' . get_the_author_meta('display_name', (int) get_query_var('author'));
    }
    return $title;
});

function utdc_faq_page(): string
{
    return (string) apply_filters('utdc_faq_page', 'cau-hoi-thuong-gap');
}

function utdc_post_faq(string $html, bool $whole = false): array
{
    if (!$whole) {
        if (!preg_match('~<h2[^>]*>\s*Câu hỏi thường gặp.*?</h2>(.*?)(?=<h2|$)~uis', $html, $sec)) {
            return array();
        }
        $html = $sec[1];
    }
    preg_match_all('~<h3[^>]*>(.*?)</h3>(.*?)(?=<h[23]|$)~uis', $html, $m, PREG_SET_ORDER);
    $out = array();
    foreach ($m as [, $q, $a]) {
        $q = trim(html_entity_decode(wp_strip_all_tags($q), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $a = trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags($a), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($q !== '' && $a !== '') {
            $out[] = array($q, $a);
        }
    }
    return $out;
}

const UTDC_LEGAL_PAGES = array('dieu-khoan-su-dung', 'chinh-sach-bao-mat', 'chinh-sach-cookie', 'mien-tru-trach-nhiem', 'ban-quyen', 'chinh-sach-bien-tap', 'quy-tac-cong-dong');

function utdc_brand(): string
{
    return mb_strtoupper(get_bloginfo('name') ?: 'NHÀ CÁI UY TÍN ĐỐI CHIẾU');
}

function utdc_domain(): string
{
    return (string) preg_replace('/^www\./', '', (string) wp_parse_url(home_url(), PHP_URL_HOST));
}

function utdc_contact_email(): string
{
    return sanitize_email((string) get_option('utdc_contact_email', '')) ?: 'lienhe@' . utdc_domain();
}

add_shortcode('utdc_domain', fn () => esc_html(utdc_domain()));
add_shortcode('utdc_email', function () {
    $email = antispambot(utdc_contact_email());
    return '<a href="mailto:' . $email . '">' . $email . '</a>';
});

add_action('admin_init', function () {
    register_setting('general', 'utdc_contact_email', array('type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => ''));
    add_settings_field('utdc_contact_email', 'Email liên hệ công khai', function () {
        $default = 'lienhe@' . utdc_domain();
        printf(
            '<input name="utdc_contact_email" id="utdc-contact-email" type="email" class="regular-text" value="%s" placeholder="%s"><p class="description">Hiện trên trang Liên hệ và các trang chính sách (shortcode <code>[utdc_email]</code>). Để trống: %s</p>',
            esc_attr((string) get_option('utdc_contact_email', '')),
            esc_attr($default),
            esc_html($default)
        );
    }, 'general', 'default', array('label_for' => 'utdc_contact_email'));
});

add_action('admin_init', function () {
    $current = (int) get_option('wp_page_for_privacy_policy');
    if ($current && get_post_status($current) === 'publish') {
        return;
    }
    $page = get_page_by_path('chinh-sach-bao-mat');
    if ($page && $page->post_status === 'publish') {
        update_option('wp_page_for_privacy_policy', $page->ID);
    }
});

const UTDC_CATEGORY_SEO = array(
    'nhan-dinh' => array('Nhận định bóng đá hôm nay, dự đoán tỷ số trận đấu', 'Nhận định bóng đá hôm nay: phân tích phong độ, lịch sử đối đầu, lực lượng, bảng xếp hạng và tỷ lệ kèo của từng trận, kèm dự đoán tỷ số từ Nhà Cái Uy Tín Đối Chiếu.'),
    'cam-nang' => array('Cẩm nang bóng đá: xem tỷ số, lịch thi đấu, BXH', 'Cẩm nang dùng Nhà Cái Uy Tín Đối Chiếu hiệu quả: cách xem tỷ số trực tiếp, đọc lịch thi đấu, bảng xếp hạng, tỷ lệ kèo và theo dõi giải đấu yêu thích nhanh nhất.'),
    'kien-thuc-bong-da' => array('Kiến thức bóng đá: luật, chiến thuật, thuật ngữ', 'Kiến thức bóng đá dễ hiểu: luật thi đấu, việt vị, VAR, sơ đồ chiến thuật, thuật ngữ và các chỉ số thống kê như xG, kiểm soát bóng, cú sút trúng đích.'),
    'giai-dau-lon' => array('Giải đấu lớn: Ngoại hạng Anh, La Liga, Cúp C1', 'Cẩm nang các giải bóng đá lớn: Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Champions League, World Cup và V-League: thể thức, lịch sử, đội mạnh.'),
);

function utdc_category_seo_fill(): void
{
    foreach (UTDC_CATEGORY_SEO as $slug => [$title, $desc]) {
        $term = get_category_by_slug($slug);
        if (!$term) {
            continue;
        }
        if (trim($term->description) === '') {
            wp_update_term($term->term_id, 'category', array('description' => $desc));
        }
        if ((string) get_term_meta($term->term_id, 'rank_math_title', true) === '') {
            update_term_meta($term->term_id, 'rank_math_title', $title);
        }
        if ((string) get_term_meta($term->term_id, 'rank_math_description', true) === '') {
            update_term_meta($term->term_id, 'rank_math_description', $desc);
        }
    }
}
add_action('import_end', 'utdc_category_seo_fill', 20);
add_action('admin_init', function () {
    if (get_option('utdc_category_seo') !== '1') {
        utdc_category_seo_fill();
        update_option('utdc_category_seo', '1', false);
    }
});

add_action('init', function () {
    if (wp_doing_ajax() || time() < (int) get_option('utdc_future_next', 0)) {
        return;
    }
    global $wpdb;
    $now = gmdate('Y-m-d H:i:s');
    $ids = $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_status = 'future' AND post_type = 'post' AND post_date_gmt <= %s LIMIT 20", $now));
    foreach ($ids as $id) {
        wp_publish_post((int) $id);
    }
    $next = $wpdb->get_var("SELECT MIN(post_date_gmt) FROM {$wpdb->posts} WHERE post_status = 'future' AND post_type = 'post'");
    $at = $next ? strtotime($next . ' UTC') : 0;
    update_option('utdc_future_next', $at > time() ? min($at, time() + HOUR_IN_SECONDS) : time() + MINUTE_IN_SECONDS, true);
}, 20);
add_action('transition_post_status', function ($new, $old) {
    if ($new === 'future' || $old === 'future') {
        update_option('utdc_future_next', 0, true);
    }
}, 10, 2);
