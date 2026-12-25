<?php
defined('ABSPATH') || exit;

function s136_cache_headers(int $ttl): void
{
    if (headers_sent() || $ttl < 0) {
        return;
    }
    if (is_user_logged_in() || http_response_code() >= 400) {
        nocache_headers();
        return;
    }
    $ttl = max(15, $ttl);
    header('Cache-Control: public, max-age=' . min($ttl, 60) . ', s-maxage=' . $ttl);
    header('X-LiteSpeed-Cache-Control: public,max-age=' . $ttl);
    header('X-Accel-Expires: ' . $ttl);
    if ($ttl < 600 && !defined('DONOTCACHEPAGE')) {
        define('DONOTCACHEPAGE', true);
    }
}

function s136_purge_pages(): void
{
    foreach (array(
        fn () => do_action('litespeed_purge_all'),
        fn () => function_exists('rocket_clean_domain') && rocket_clean_domain(),
        fn () => function_exists('w3tc_flush_all') && w3tc_flush_all(),
        fn () => function_exists('wp_cache_clear_cache') && wp_cache_clear_cache(is_multisite() ? get_current_blog_id() : 0),
        fn () => do_action('cache_enabler_clear_complete_cache'),
        fn () => do_action('rt_nginx_helper_purge_all'),
    ) as $purge) {
        try {
            $purge();
        } catch (Throwable) {
            continue;
        }
    }
}
add_action('after_switch_theme', 's136_purge_pages', 95);
add_action('switch_theme', 's136_purge_pages', 95);
add_action('s136_admin_flushed', 's136_purge_pages');
