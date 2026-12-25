<?php
defined('ABSPATH') || exit;

const S170_WORK_SECONDS = 25;
const S170_WORK_STALE = 90;

function s170_work_key(): string
{
    return hash_hmac('sha256', 's170_work', wp_salt('nonce'));
}

function s170_work_start(): void
{
    update_option('s170_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 's170_work', 'key' => s170_work_key()),
    ));
}

function s170_work_step(int $seconds = S170_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 's170_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!s170_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('s170_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('s170_work', false, $until);
    update_option('s170_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function s170_work_request(): void
{
    if (!hash_equals(s170_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (s170_work_step()) {
        s170_work_start();
    }
    wp_die();
}
add_action('wp_ajax_s170_work', 's170_work_request');
add_action('wp_ajax_nopriv_s170_work', 's170_work_request');

function s170_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    s170_work_start();
}, 90);
add_action('s170_content_imported', fn ($state, $mode) => s170_is_arriving() ? null : s170_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('s170_work', 0);
    if (!$at || $at > time() - S170_WORK_STALE || wp_doing_ajax() || !s170_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        s170_work_step(15);
        return;
    }
    s170_work_start();
});
