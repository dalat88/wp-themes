<?php
defined('ABSPATH') || exit;

defined('SVPL_PAGE_CACHE_MIN') || define('SVPL_PAGE_CACHE_MIN', 600);

function svpl_is_refresh(): bool {
    return isset($_SERVER['HTTP_X_SVPL_REFRESH']);
}

function svpl_page_ttl(string $route, array $ctx): int {
    $by_day = static function (string $day, int $today): int {
        return match (true) {
            $day < svpl_day(-1) => DAY_IN_SECONDS,
            $day > svpl_day(1) => 15 * MINUTE_IN_SECONDS,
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

function svpl_cache_off(): void {
    defined('DONOTCACHEPAGE') || define('DONOTCACHEPAGE', true);
    if (defined('LSCWP_V')) {
        do_action('litespeed_control_set_nocache', '7m-play: dynamic');
    }
    if (!headers_sent()) {
        nocache_headers();
        header('X-Accel-Expires: 0');
        header('CDN-Cache-Control: no-store');
    }
}

function svpl_cache_for(int $ttl): void {
    if ($ttl <= 0) {
        svpl_cache_off();
        return;
    }
    if ($ttl < SVPL_PAGE_CACHE_MIN) {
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
    $route = svpl_route();
    if (!$route) {
        return;
    }
    $ctx = svpl_ctx();
    if ($ctx === null || is_404() || is_user_logged_in() || is_preview() || svpl_is_refresh()) {
        svpl_cache_off();
        return;
    }
    svpl_cache_for(svpl_page_ttl($route, $ctx));
}, 20);

add_filter('rest_post_dispatch', static function ($response, $server, $request) {
    if ($response instanceof WP_REST_Response && str_starts_with((string) $request->get_route(), '/7m-play/v1/')) {
        $cc = (string) ($response->get_headers()['Cache-Control'] ?? '');
        $ttl = preg_match('/max-age=(\d+)/', $cc, $m) ? (int) $m[1] : 0;
        $response->header('X-Accel-Expires', (string) $ttl);
        $response->header('CDN-Cache-Control', $ttl ? 'max-age=' . $ttl : 'no-store');
    }
    return $response;
}, 10, 3);

function svpl_purge_page_cache(): void {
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

function svpl_purge_transients(): void {
    global $wpdb;
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_svpl\\_%' OR option_name LIKE '\\_transient\\_timeout\\_svpl\\_%'");
    foreach (['svpl_active_lg', 'svpl_streams'] as $key) {
        delete_transient($key);
    }
    wp_cache_delete('alloptions', 'options');
}

function svpl_cache_legacy(): void {
    $dir = wp_get_upload_dir()['basedir'] . '/7m-play-cache';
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

function svpl_cache_sig(): string {
    $files = [SVPL_DIR . '/functions.php', SVPL_DIR . '/assets/css/app.css', SVPL_DIR . '/assets/js/app.js'];
    foreach (['inc', 'inc/modules', 'parts', 'templates'] as $dir) {
        $files = array_merge($files, (array) glob(SVPL_DIR . "/$dir/*.php"));
    }
    $mtime = 0;
    foreach ($files as $f) {
        $mtime = max($mtime, (int) @filemtime($f));
    }
    return SVPL_VERSION . '|' . $mtime;
}

function svpl_cache_reset(): void {
    svpl_purge_page_cache();
    svpl_purge_transients();
    svpl_cache_legacy();
    update_option('svpl_cache_sig', svpl_cache_sig(), true);
}

add_action('after_switch_theme', 'svpl_cache_reset', 99);
add_action('customize_save_after', 'svpl_purge_page_cache');
add_action('init', static function () {
    if (get_option('svpl_cache_sig') !== svpl_cache_sig() && !get_transient('svpl_cache_reset_lock')) {
        set_transient('svpl_cache_reset_lock', 1, MINUTE_IN_SECONDS);
        svpl_cache_reset();
    }
}, 99);
