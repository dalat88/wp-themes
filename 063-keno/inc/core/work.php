<?php
defined('ABSPATH') || exit;

const S166_WORK_SECONDS = 25;
const S166_WORK_STALE = 90;

function s166_work_key(): string
{
    return hash_hmac('sha256', 's166_work', wp_salt('nonce'));
}

function s166_work_start(): void
{
    update_option('s166_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 's166_work', 'key' => s166_work_key()),
    ));
}

function s166_work_step(int $seconds = S166_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 's166_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!s166_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('s166_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('s166_work', false, $until);
    update_option('s166_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function s166_work_request(): void
{
    if (!hash_equals(s166_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (s166_work_step()) {
        s166_work_start();
    }
    wp_die();
}
add_action('wp_ajax_s166_work', 's166_work_request');
add_action('wp_ajax_nopriv_s166_work', 's166_work_request');

function s166_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    s166_work_start();
}, 90);
add_action('s166_content_imported', fn ($state, $mode) => s166_is_arriving() ? null : s166_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('s166_work', 0);
    if (!$at || $at > time() - S166_WORK_STALE || wp_doing_ajax() || !s166_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        s166_work_step(15);
        return;
    }
    s166_work_start();
});
