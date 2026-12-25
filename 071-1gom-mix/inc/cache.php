<?php
defined('ABSPATH') || exit;

defined('GOMX_PAGE_CACHE_MIN') || define('GOMX_PAGE_CACHE_MIN', 600);

function gomx_page_cache_ttl(int $ttl): void
{
    if (headers_sent()) {
        return;
    }
    $ttl = max(1, $ttl);
    header('Cache-Control: public, max-age=' . min($ttl, 60) . ', s-maxage=' . $ttl);
    header('X-LiteSpeed-Cache-Control: public,max-age=' . $ttl);
    header('X-Accel-Expires: ' . $ttl);
    header('CDN-Cache-Control: max-age=' . $ttl);
    if (defined('LSCWP_V')) {
        do_action('litespeed_control_set_ttl', $ttl);
    }
    if ($ttl < GOMX_PAGE_CACHE_MIN) {
        gomx_skip_file_caches();
        add_filter('litespeed_const_DONOTCACHEPAGE', 'gomx_lscwp_keep_ttl', PHP_INT_MAX);
    }
}

function gomx_no_cache(bool $private = false): void
{
    gomx_mark_no_cache();
    if (headers_sent()) {
        return;
    }
    if (!$private) {
        nocache_headers();
        return;
    }
    header('Cache-Control: private, no-cache');
    header('X-LiteSpeed-Cache-Control: no-cache');
    header('X-Accel-Expires: 0');
    header('CDN-Cache-Control: no-store');
}

function gomx_mark_no_cache(): void
{
    gomx_skip_file_caches();
    remove_filter('litespeed_const_DONOTCACHEPAGE', 'gomx_lscwp_keep_ttl', PHP_INT_MAX);
    do_action('litespeed_control_set_nocache', 'gomx no-cache');
}

function gomx_skip_file_caches(): void
{
    if (!defined('DONOTCACHEPAGE')) {
        define('DONOTCACHEPAGE', true);
    }
    add_filter('do_rocket_generate_caching_files', '__return_false', PHP_INT_MAX);
    add_filter('cache_enabler_bypass_cache', '__return_true', PHP_INT_MAX);
}

function gomx_lscwp_keep_ttl($value)
{
    return false;
}

add_filter('nocache_headers', function ($headers) {
    gomx_mark_no_cache();
    return array_merge((array) $headers, array(
        'X-LiteSpeed-Cache-Control' => 'no-cache',
        'X-Accel-Expires' => '0',
        'CDN-Cache-Control' => 'no-store',
    ));
});

add_filter('rest_post_dispatch', function ($response, $server, $request) {
    if (!$response instanceof WP_REST_Response || !str_starts_with((string) $request->get_route(), '/gomx/v1/')) {
        return $response;
    }
    $cc = (string) ($response->get_headers()['Cache-Control'] ?? '');
    if ($response->get_status() >= 400) {
        gomx_mark_no_cache();
        foreach (array('Cache-Control' => 'no-store, private', 'X-LiteSpeed-Cache-Control' => 'no-cache', 'X-Accel-Expires' => '0', 'CDN-Cache-Control' => 'no-store') as $k => $v) {
            $response->header($k, $v);
        }
    } elseif (str_contains($cc, 'public') && preg_match('/\bmax-age=(\d+)/', $cc, $m)) {
        $ttl = max(1, (int) $m[1]);
        $response->header('X-LiteSpeed-Cache-Control', 'public,max-age=' . $ttl);
        $response->header('X-Accel-Expires', (string) $ttl);
        $response->header('CDN-Cache-Control', 'max-age=' . $ttl);
        if (defined('LSCWP_V')) {
            do_action('litespeed_control_set_ttl', $ttl);
        }
    }
    return $response;
}, 20, 3);

add_action('gomx_cache_gc', function () {
    $now = time();
    foreach ((array) glob(gomx_store_dir('og') . '/league-*.jpg') as $f) {
        if (!str_ends_with($f, '-' . wp_date('Ym') . '.jpg')) {
            @unlink($f);
        }
    }
    foreach (array_merge((array) glob(gomx_store_dir('scores') . '/*'), (array) glob(gomx_store_dir('search') . '/*.tmp')) as $f) {
        if (basename($f) !== 'index.html' && $now - (int) @filemtime($f) > DAY_IN_SECONDS) {
            @unlink($f);
        }
    }
});

add_action('switch_theme', function () {
    foreach (array('gomx_media_missing', 'gomx_future_next', 'gomx_rewrite_version', 'gomx_cache_sig') as $name) {
        delete_option($name);
    }
});

function gomx_purge_page_cache(bool $theme_data = false): void
{
    static $done = array();
    if (isset($done[(int) $theme_data])) {
        return;
    }
    $done[(int) $theme_data] = true;
    $calls = array(
        fn () => do_action('litespeed_purge_all'),
        fn () => function_exists('rocket_clean_domain') && rocket_clean_domain(),
        fn () => function_exists('w3tc_flush_all') && w3tc_flush_all(),
        fn () => function_exists('wp_cache_clear_cache') && wp_cache_clear_cache(is_multisite() ? get_current_blog_id() : 0),
        fn () => function_exists('wpfc_clear_all_cache') ? wpfc_clear_all_cache(true) : do_action('wpfc_clear_all_cache'),
        fn () => do_action('cache_enabler_clear_complete_cache'),
        fn () => function_exists('sg_cachepress_purge_cache') && sg_cachepress_purge_cache(),
        fn () => do_action('breeze_clear_all_cache'),
        fn () => do_action('wphb_clear_page_cache'),
        fn () => do_action('rt_nginx_helper_purge_all'),
    );
    foreach ($calls as $call) {
        try {
            $call();
        } catch (Throwable $e) {
        }
    }
    if ($theme_data) {
        foreach ((array) glob(WP_CONTENT_DIR . '/cache/' . GOMX_STORE . '/scores/*.json') as $f) {
            @unlink($f);
        }
        delete_transient('gomx_league_slugs');
    }
}

add_action('after_switch_theme', fn () => gomx_purge_page_cache(true));
add_action('switch_theme', fn () => gomx_purge_page_cache());
add_action('customize_save_after', fn () => gomx_purge_page_cache());
add_action('add_option_' . GOMX_DESIGN_OPTION, fn () => gomx_purge_page_cache());
add_action('update_option_' . GOMX_DESIGN_OPTION, fn () => gomx_purge_page_cache());

add_action('init', function () {
    if (!gomx_is_active()) {
        return;
    }
    $sig = GOMX_VERSION . '/' . GOMX_FEED_SCHEMA;
    foreach (array('style.css', 'assets/css/app.css', 'assets/js/app.js') as $file) {
        $sig .= '/' . (int) @filemtime(GOMX_DIR . '/' . $file);
    }
    if (get_option('gomx_cache_sig') !== $sig && update_option('gomx_cache_sig', $sig, true)) {
        gomx_purge_page_cache(true);
    }
}, 99);
