<?php
defined('ABSPATH') || exit;

const S123_WORK_SECONDS = 25;
const S123_WORK_STALE = 90;

function s123_work_key(): string
{
    return hash_hmac('sha256', 's123_work', wp_salt('nonce'));
}

function s123_work_start(): void
{
    update_option('s123_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 's123_work', 'key' => s123_work_key()),
    ));
}

function s123_work_step(int $seconds = S123_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 's123_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!s123_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('s123_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('s123_work', false, $until);
    update_option('s123_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function s123_work_request(): void
{
    if (!hash_equals(s123_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (s123_work_step()) {
        s123_work_start();
    }
    wp_die();
}
add_action('wp_ajax_s123_work', 's123_work_request');
add_action('wp_ajax_nopriv_s123_work', 's123_work_request');

function s123_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    s123_work_start();
}, 90);
add_action('s123_content_imported', fn ($state, $mode) => s123_is_arriving() ? null : s123_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('s123_work', 0);
    if (!$at || $at > time() - S123_WORK_STALE || wp_doing_ajax() || !s123_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        s123_work_step(15);
        return;
    }
    s123_work_start();
});
