<?php
defined('ABSPATH') || exit;

const S236_WORK_SECONDS = 25;
const S236_WORK_STALE = 90;

function s236_work_key(): string
{
    return hash_hmac('sha256', 's236_work', wp_salt('nonce'));
}

function s236_work_start(): void
{
    update_option('s236_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 's236_work', 'key' => s236_work_key()),
    ));
}

function s236_work_step(int $seconds = S236_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 's236_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!s236_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('s236_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('s236_work', false, $until);
    update_option('s236_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function s236_work_request(): void
{
    if (!hash_equals(s236_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (s236_work_step()) {
        s236_work_start();
    }
    wp_die();
}
add_action('wp_ajax_s236_work', 's236_work_request');
add_action('wp_ajax_nopriv_s236_work', 's236_work_request');

function s236_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    s236_work_start();
}, 90);
add_action('s236_content_imported', fn ($state, $mode) => s236_is_arriving() ? null : s236_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('s236_work', 0);
    if (!$at || $at > time() - S236_WORK_STALE || wp_doing_ajax() || !s236_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        s236_work_step(15);
        return;
    }
    s236_work_start();
});
