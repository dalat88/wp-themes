<?php
defined('ABSPATH') || exit;

// Active child only. Bind verification to the configured site and exact host.
(static function () {
    $home = wp_parse_url(home_url('/'));
    $host = strtolower($home['host'] ?? '');
    $allowed = defined('THEME_GOOGLE_HOSTS') ? THEME_GOOGLE_HOSTS : ['1gom.zone'];
    $local = defined('TC') && $host === 'theme.local';
    if (!$host || strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]) !== $host
        || (!$local && (wp_get_environment_type() !== 'production' || !in_array($host, (array) $allowed, true)))) {
        return;
    }

    add_action('init', static function () use ($home) {
        $file = 'googlebc16e61491d3b4b7.html';
        $method = $_SERVER['REQUEST_METHOD'] ?? '';
        if (!in_array($method, ['GET', 'HEAD'], true)
            || explode('?', $_SERVER['REQUEST_URI'] ?? '')[0] !== rtrim($home['path'] ?? '', '/') . '/' . $file) {
            return;
        }
        status_header(200);
        nocache_headers();
        header('Content-Type: text/html; charset=UTF-8');
        if ($method === 'GET') {
            echo 'google-site-verification: ' . $file;
        }
        exit;
    }, -9999);

    if ($local || is_admin()) {
        return;
    }
    add_action('wp_head', static function () {
        static $printed = false;
        if ($printed || is_preview() || is_customize_preview() || is_feed()
            || (function_exists('wp_has_consent') && !wp_has_consent('statistics'))
            || !apply_filters('theme_google_ga4_enabled', true)) {
            return;
        }
        $printed = true;
        ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-3QJPFGH6N7"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-3QJPFGH6N7');
</script>
        <?php
    }, 20);
})();
