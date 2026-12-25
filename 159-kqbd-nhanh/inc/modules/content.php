<?php
defined('ABSPATH') || exit;

function kzna_meta(int $post_id, string $name): string
{
    return (string) get_post_meta($post_id, '_kzna_' . $name, true);
}

add_action('after_switch_theme', 'kzna_migrate_legacy', 1);
add_action('init', function () {
    if (kzna_is_active() && get_option('kzna_migrated_v1') !== '1') {
        kzna_migrate_legacy();
    }
}, 1);

function kzna_migrate_legacy(): void
{
    global $wpdb;

    $options = array(
        'bd_pages' => array('kzna_pages', true),
        'bd_mail' => array('kzna_mail', true),
        'bd_mail_ok' => array('kzna_mail_ok', false),
        'bd_mail_error' => array('kzna_mail_error', false),
        'bd_contact_email' => array('kzna_contact_email', true),
        'bd_category_seo' => array('kzna_category_seo', false),
    );
    foreach ($options as $old => [$new, $autoload]) {
        $value = get_option($old, null);
        if ($value !== null && get_option($new, null) === null) {
            add_option($new, $value, '', $autoload);
        }
    }

    $wpdb->query("UPDATE {$wpdb->postmeta} SET meta_key = CONCAT('_kzna_', SUBSTRING(meta_key, 5)) WHERE meta_key IN ('_bd_match', '_bd_cover_title', '_bd_cover_label', '_bd_cover_league', '_bd_page_sum')");
    $wpdb->query("UPDATE {$wpdb->usermeta} SET meta_key = 'kzna_avatar' WHERE meta_key = 'bd_avatar'");

    $markers = array(
        '"bd-fig' => '"kzna-fig', ' bd-fig' => ' kzna-fig', '"bd-toc' => '"kzna-toc', ' bd-toc' => ' kzna-toc', '>bd-theme<' => '>kzna-theme<',
        '[bd_tran' => '[kzna_tran', '[/bd_tran' => '[/kzna_tran', '[bd_domain' => '[kzna_domain', '[bd_email' => '[kzna_email',
    );
    foreach ($markers as $old => $new) {
        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->posts} SET post_content = REPLACE(post_content, %s, %s) WHERE post_content LIKE %s", $old, $new, '%' . $wpdb->esc_like($old) . '%'));
    }

    $table = fn (string $name): bool => $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($name))) === $name;
    $old_table = $wpdb->prefix . 'bd_chat';
    $new_table = kznac_chat_table();
    if ($table($old_table) && !$table($new_table)) {
        $wpdb->query("RENAME TABLE `{$old_table}` TO `{$new_table}`");
    }

    $old_dir = WP_CONTENT_DIR . '/bd-data';
    $new_dir = WP_CONTENT_DIR . '/' . dirname(KZNAC_AVATAR_DIR);
    if (is_dir($old_dir) && !file_exists($new_dir)) {
        @rename($old_dir, $new_dir);
    }

    update_option('kzna_migrated_v1', '1', true);
    wp_cache_flush();
}

const KZNA_HOME_PAGE = 'trang-chu';

function kzna_page_path(string $view): string
{
    return $view === 'home' ? KZNA_HOME_PAGE : (KZNA_PATHS[$view] ?? '');
}

function kzna_intro(string $view): string
{
    if (function_exists('kzna_seo_page') && kzna_seo_page() !== $view) {
        return '';
    }
    $path = kzna_page_path($view);
    $page = kzna_post_by_path($path);
    if (!$page || $page->post_status !== 'publish' || trim($page->post_content) === '') {
        return '';
    }
    $edit = current_user_can('edit_page', $page->ID) ? '<a class="kzna-prose-edit" href="' . esc_url(get_edit_post_link($page->ID)) . '">Sửa</a>' : '';
    return '<section class="kzna-shelf kzna-prose">' . $edit . apply_filters('the_content', $page->post_content) . '</section>';
}

add_action('template_redirect', function () {
    if (is_page(KZNA_HOME_PAGE) && !is_front_page()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}, 4);
add_filter('wp_sitemaps_posts_query_args', function ($args, $type) {
    if ($type === 'page') {
        $ids = array();
        foreach (array_merge(array_map('kzna_page_path', array_keys(KZNA_SEO_PAGES)), array(KZNA_HOME_PAGE)) as $path) {
            if (($p = get_page_by_path($path)) && $p->ID !== (int) get_option('page_on_front')) {
                $ids[] = $p->ID;
            }
        }
        $args['post__not_in'] = array_merge((array) ($args['post__not_in'] ?? array()), $ids);
    }
    return $args;
}, 10, 2);
add_filter('wp_sitemaps_add_provider', fn ($provider, $name) => $name === 'users' ? false : $provider, 10, 2);
add_filter('rank_math/sitemap/entry', fn ($url, $type, $post) => $post instanceof WP_Post && $post->post_type === 'page' && $post->post_name === KZNA_HOME_PAGE && $post->ID !== (int) get_option('page_on_front') ? false : $url, 10, 3);
