<?php
defined('ABSPATH') || exit;

function svat_is_account_page(): bool
{
    static $is = null;
    if ($is === null) {
        $path = (string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
        $is = !is_admin() && trailingslashit($path) === (string) wp_parse_url(svatc_account_url(), PHP_URL_PATH);
    }
    return $is;
}

add_action('wp', function () {
    if (svat_is_account_page()) {
        svatc_account_state();
        $GLOBALS['wp_query']->is_404 = false;
        status_header(200);
    }
}, 0);

add_filter('redirect_canonical', fn ($url) => svat_is_account_page() ? false : $url);
add_filter('template_include', fn ($file) => svat_is_account_page() ? get_stylesheet_directory() . '/templates/account.php' : $file, 1000);
add_filter('document_title_parts', fn ($parts) => svat_is_account_page() ? array('title' => 'Tài khoản của tôi') : $parts, 1000);
add_filter('wp_robots', fn ($robots) => svat_is_account_page() ? array('noindex' => true) : $robots, 1000);
add_filter('svat_member_page', fn ($on) => $on || svat_is_account_page());
add_filter('body_class', fn ($classes) => svat_is_account_page() ? array_merge($classes, array('m7-is-account')) : $classes);
