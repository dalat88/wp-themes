<?php
defined('ABSPATH') || exit;

const S196_WORK_SECONDS = 25;
const S196_WORK_STALE = 90;

function s196_work_key(): string
{
    return hash_hmac('sha256', 's196_work', wp_salt('nonce'));
}

function s196_work_start(): void
{
    update_option('s196_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 's196_work', 'key' => s196_work_key()),
    ));
}

function s196_work_step(int $seconds = S196_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 's196_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!s196_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('s196_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('s196_work', false, $until);
    update_option('s196_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function s196_work_request(): void
{
    if (!hash_equals(s196_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (s196_work_step()) {
        s196_work_start();
    }
    wp_die();
}
add_action('wp_ajax_s196_work', 's196_work_request');
add_action('wp_ajax_nopriv_s196_work', 's196_work_request');

function s196_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    s196_work_start();
}, 90);
add_action('s196_content_imported', fn ($state, $mode) => s196_is_arriving() ? null : s196_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('s196_work', 0);
    if (!$at || $at > time() - S196_WORK_STALE || wp_doing_ajax() || !s196_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        s196_work_step(15);
        return;
    }
    s196_work_start();
});
