<?php
defined('ABSPATH') || exit;

function ckgd_is_account_page(): bool
{
    static $is = null;
    if ($is === null) {
        $path = (string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
        $is = !is_admin() && trailingslashit($path) === (string) wp_parse_url(ckgdc_account_url(), PHP_URL_PATH);
    }
    return $is;
}

add_action('wp', function () {
    if (ckgd_is_account_page()) {
        ckgdc_account_state();
        $GLOBALS['wp_query']->is_404 = false;
        status_header(200);
    }
}, 0);

add_filter('redirect_canonical', fn ($url) => ckgd_is_account_page() ? false : $url);
add_filter('template_include', fn ($file) => ckgd_is_account_page() ? get_stylesheet_directory() . '/templates/account.php' : $file, 1000);
add_filter('document_title_parts', fn ($parts) => ckgd_is_account_page() ? array('title' => 'Tài khoản của tôi') : $parts, 1000);
add_filter('wp_robots', fn ($robots) => ckgd_is_account_page() ? array('noindex' => true) : $robots, 1000);
add_filter('ckgd_member_page', fn ($on) => $on || ckgd_is_account_page());
add_filter('body_class', fn ($classes) => ckgd_is_account_page() ? array_merge($classes, array('ckgd-is-account')) : $classes);
