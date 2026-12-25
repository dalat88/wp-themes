<?php
defined('ABSPATH') || exit;

defined('SVNT_PAGE_CACHE_MIN') || define('SVNT_PAGE_CACHE_MIN', 600);

function svnt_is_refresh(): bool {
    return isset($_SERVER['HTTP_X_SVNT_REFRESH']);
}

function svnt_page_ttl(string $route, array $ctx): int {
    $by_day = static function (string $day, int $today): int {
        return match (true) {
            $day < svnt_day(-1) => DAY_IN_SECONDS,
            $day > svnt_day(1) => 15 * MINUTE_IN_SECONDS,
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

function svnt_cache_off(): void {
    defined('DONOTCACHEPAGE') || define('DONOTCACHEPAGE', true);
    if (defined('LSCWP_V')) {
        do_action('litespeed_control_set_nocache', '7m-90: dynamic');
    }
    if (!headers_sent()) {
        nocache_headers();
        header('X-Accel-Expires: 0');
        header('CDN-Cache-Control: no-store');
    }
}

function svnt_cache_for(int $ttl): void {
    if ($ttl <= 0) {
        svnt_cache_off();
        return;
    }
    if ($ttl < SVNT_PAGE_CACHE_MIN) {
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
    $route = svnt_route();
    if (!$route) {
        return;
    }
    $ctx = svnt_ctx();
    if ($ctx === null || is_404() || is_user_logged_in() || is_preview() || svnt_is_refresh()) {
        svnt_cache_off();
        return;
    }
    svnt_cache_for(svnt_page_ttl($route, $ctx));
}, 20);

add_filter('rest_post_dispatch', static function ($response, $server, $request) {
    if ($response instanceof WP_REST_Response && str_starts_with((string) $request->get_route(), '/7m-90/v1/')) {
        $cc = (string) ($response->get_headers()['Cache-Control'] ?? '');
        $ttl = preg_match('/max-age=(\d+)/', $cc, $m) ? (int) $m[1] : 0;
        $response->header('X-Accel-Expires', (string) $ttl);
        $response->header('CDN-Cache-Control', $ttl ? 'max-age=' . $ttl : 'no-store');
    }
    return $response;
}, 10, 3);

function svnt_purge_page_cache(): void {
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

function svnt_purge_transients(): void {
    global $wpdb;
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_svnt\\_%' OR option_name LIKE '\\_transient\\_timeout\\_svnt\\_%'");
    foreach (['svnt_active_lg', 'svnt_streams'] as $key) {
        delete_transient($key);
    }
    wp_cache_delete('alloptions', 'options');
}

function svnt_cache_legacy(): void {
    $dir = wp_get_upload_dir()['basedir'] . '/7m-90-cache';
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

function svnt_cache_sig(): string {
    $files = [SVNT_DIR . '/functions.php', SVNT_DIR . '/assets/css/app.css', SVNT_DIR . '/assets/js/app.js'];
    foreach (['inc', 'inc/modules', 'parts', 'templates'] as $dir) {
        $files = array_merge($files, (array) glob(SVNT_DIR . "/$dir/*.php"));
    }
    $mtime = 0;
    foreach ($files as $f) {
        $mtime = max($mtime, (int) @filemtime($f));
    }
    return SVNT_VERSION . '|' . $mtime;
}

function svnt_cache_reset(): void {
    svnt_purge_page_cache();
    svnt_purge_transients();
    svnt_cache_legacy();
    update_option('svnt_cache_sig', svnt_cache_sig(), true);
}

add_action('after_switch_theme', 'svnt_cache_reset', 99);
add_action('customize_save_after', 'svnt_purge_page_cache');
add_action('init', static function () {
    if (get_option('svnt_cache_sig') !== svnt_cache_sig() && !get_transient('svnt_cache_reset_lock')) {
        set_transient('svnt_cache_reset_lock', 1, MINUTE_IN_SECONDS);
        svnt_cache_reset();
    }
}, 99);
