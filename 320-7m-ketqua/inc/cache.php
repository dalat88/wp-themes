<?php
defined('ABSPATH') || exit;

defined('SVKQ_PAGE_CACHE_MIN') || define('SVKQ_PAGE_CACHE_MIN', 600);

function svkq_is_refresh(): bool {
    return isset($_SERVER['HTTP_X_SVKQ_REFRESH']);
}

function svkq_page_ttl(string $route, array $ctx): int {
    $by_day = static function (string $day, int $today): int {
        return match (true) {
            $day < svkq_day(-1) => DAY_IN_SECONDS,
            $day > svkq_day(1) => 15 * MINUTE_IN_SECONDS,
            default => $today,
        };
    };
    return match ($route) {
        'home' => 60,
        'streams', 'odds-live' => 30,
        'stream' => 0,
        'fixtures' => $by_day((string) ($ctx['day'] ?? ''), 120),
        'results' => $by_day((string) ($ctx['day'] ?? ''), 60),
        'odds' => $by_day((string) ($ctx['day'] ?? ''), 180),
        'match' => match ($ctx['match']['state'] ?? '') {
            'live' => 30,
            'done' => ($ctx['match']['ts'] ?? 0) < time() - DAY_IN_SECONDS ? DAY_IN_SECONDS : 600,
            default => 300,
        },
        'league' => 300,
        'standings', 'standings-index', 'video' => 600,
        'leagues' => HOUR_IN_SECONDS,
        default => 0,
    };
}

function svkq_cache_off(): void {
    defined('DONOTCACHEPAGE') || define('DONOTCACHEPAGE', true);
    if (defined('LSCWP_V')) {
        do_action('litespeed_control_set_nocache', '7m-ketqua: dynamic');
    }
    if (!headers_sent()) {
        nocache_headers();
        header('X-Accel-Expires: 0');
        header('CDN-Cache-Control: no-store');
    }
}

function svkq_cache_for(int $ttl): void {
    if ($ttl <= 0) {
        svkq_cache_off();
        return;
    }
    if ($ttl < SVKQ_PAGE_CACHE_MIN) {
        defined('DONOTCACHEPAGE') || define('DONOTCACHEPAGE', true);
        add_filter('do_rocket_generate_caching_files', '__return_false');
    }
    if (defined('LSCWP_V')) {
        do_action('litespeed_control_set_ttl', $ttl);
    }
    if (!headers_sent()) {
        header('Cache-Control: public, max-age=' . min($ttl, 60) . ', s-maxage=' . $ttl);
        header('X-Accel-Expires: ' . $ttl);
        header('CDN-Cache-Control: max-age=' . $ttl);
        header('X-LiteSpeed-Cache-Control: public,max-age=' . $ttl);
    }
}

add_action('template_redirect', static function () {
    $route = svkq_route();
    if (!$route) {
        return;
    }
    $ctx = svkq_ctx();
    if ($ctx === null || is_404() || is_user_logged_in() || is_preview() || svkq_is_refresh()) {
        svkq_cache_off();
        return;
    }
    svkq_cache_for(svkq_page_ttl($route, $ctx));
}, 20);

add_filter('rest_post_dispatch', static function ($response, $server, $request) {
    if ($response instanceof WP_REST_Response && str_starts_with((string) $request->get_route(), '/7m-ketqua/v1/')) {
        $cc = (string) ($response->get_headers()['Cache-Control'] ?? '');
        $ttl = preg_match('/max-age=(\d+)/', $cc, $m) ? (int) $m[1] : 0;
        $response->header('X-Accel-Expires', (string) $ttl);
        $response->header('CDN-Cache-Control', $ttl ? 'max-age=' . $ttl : 'no-store');
    }
    return $response;
}, 10, 3);

function svkq_purge_page_cache(): void {
    do_action('litespeed_purge_all');
    if (function_exists('rocket_clean_domain')) {
        rocket_clean_domain();
    }
    if (function_exists('w3tc_flush_all')) {
        w3tc_flush_all();
    }
    if (function_exists('wp_cache_clear_cache')) {
        wp_cache_clear_cache();
    }
    do_action('wpfc_clear_all_cache');
    do_action('cache_enabler_clear_complete_cache');
    if (function_exists('sg_cachepress_purge_cache')) {
        sg_cachepress_purge_cache();
    }
    do_action('breeze_clear_all_cache');
    do_action('wphb_clear_page_cache');
    do_action('rt_nginx_helper_purge_all');
}

function svkq_purge_transients(): void {
    global $wpdb;
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_svkq\\_%' OR option_name LIKE '\\_transient\\_timeout\\_svkq\\_%'");
    foreach (['svkq_active_lg', 'svkq_streams'] as $key) {
        delete_transient($key);
    }
    wp_cache_delete('alloptions', 'options');
}

function svkq_cache_legacy(): void {
    $dir = wp_get_upload_dir()['basedir'] . '/7m-ketqua-cache';
    if (!is_dir($dir)) {
        return;
    }
    foreach ((array) glob($dir . '/{,.}*', GLOB_BRACE) as $file) {
        if (is_file($file)) {
            @unlink($file);
        }
    }
    @rmdir($dir);
}

function svkq_cache_sig(): string {
    $files = [SVKQ_DIR . '/functions.php', SVKQ_DIR . '/assets/css/app.css', SVKQ_DIR . '/assets/js/app.js'];
    foreach (['inc', 'inc/modules', 'parts', 'templates'] as $dir) {
        $files = array_merge($files, (array) glob(SVKQ_DIR . "/$dir/*.php"));
    }
    $mtime = 0;
    foreach ($files as $f) {
        $mtime = max($mtime, (int) @filemtime($f));
    }
    return SVKQ_VERSION . '|' . $mtime;
}

function svkq_cache_reset(): void {
    svkq_purge_page_cache();
    svkq_purge_transients();
    svkq_cache_legacy();
    update_option('svkq_cache_sig', svkq_cache_sig(), true);
}

add_action('after_switch_theme', 'svkq_cache_reset', 99);
add_action('customize_save_after', 'svkq_purge_page_cache');
add_action('init', static function () {
    if (get_option('svkq_cache_sig') !== svkq_cache_sig() && !get_transient('svkq_cache_reset_lock')) {
        set_transient('svkq_cache_reset_lock', 1, MINUTE_IN_SECONDS);
        svkq_cache_reset();
    }
}, 99);
