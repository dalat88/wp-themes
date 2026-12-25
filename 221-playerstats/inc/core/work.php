<?php
defined('ABSPATH') || exit;

const S285_WORK_SECONDS = 25;
const S285_WORK_STALE = 90;

function s285_work_key(): string
{
    return hash_hmac('sha256', 's285_work', wp_salt('nonce'));
}

function s285_work_start(): void
{
    update_option('s285_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 's285_work', 'key' => s285_work_key()),
    ));
}

function s285_work_step(int $seconds = S285_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 's285_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!s285_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('s285_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('s285_work', false, $until);
    update_option('s285_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function s285_work_request(): void
{
    if (!hash_equals(s285_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (s285_work_step()) {
        s285_work_start();
    }
    wp_die();
}
add_action('wp_ajax_s285_work', 's285_work_request');
add_action('wp_ajax_nopriv_s285_work', 's285_work_request');

function s285_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    s285_work_start();
}, 90);
add_action('s285_content_imported', fn ($state, $mode) => s285_is_arriving() ? null : s285_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('s285_work', 0);
    if (!$at || $at > time() - S285_WORK_STALE || wp_doing_ajax() || !s285_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        s285_work_step(15);
        return;
    }
    s285_work_start();
});
