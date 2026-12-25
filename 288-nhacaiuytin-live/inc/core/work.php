<?php
defined('ABSPATH') || exit;

const UTLV_WORK_SECONDS = 25;
const UTLV_WORK_STALE = 90;

function utlv_work_key(): string
{
    return hash_hmac('sha256', 'utlv_work', wp_salt('nonce'));
}

function utlv_work_start(): void
{
    update_option('utlv_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 'utlv_work', 'key' => utlv_work_key()),
    ));
}

function utlv_work_step(int $seconds = UTLV_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 'utlv_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!utlv_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('utlv_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('utlv_work', false, $until);
    $more = utlv_work_pictures($until) || $more;
    update_option('utlv_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function utlv_work_request(): void
{
    if (!hash_equals(utlv_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (utlv_work_step()) {
        utlv_work_start();
    }
    wp_die();
}
add_action('wp_ajax_utlv_work', 'utlv_work_request');
add_action('wp_ajax_nopriv_utlv_work', 'utlv_work_request');

function utlv_work_pictures(float $until): bool
{
    global $wpdb;
    if (!has_filter('utlv_draw_picture')) {
        return false;
    }
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s AND o.meta_value = %s
         LEFT JOIN {$wpdb->postmeta} t ON t.post_id = p.ID AND t.meta_key = '_thumbnail_id'
         LEFT JOIN {$wpdb->postmeta} x ON x.post_id = p.ID AND x.meta_key = '_utlv_no_picture' AND x.meta_value > %d
         WHERE p.post_type IN ('" . implode("', '", UTLV_SITE['cover']['types'] ?? array('post', 'page')) . "') AND p.post_status IN ('publish', 'future') AND t.meta_id IS NULL AND x.meta_id IS NULL
         ORDER BY p.post_status = 'future', p.post_type = 'page', IF(p.post_status = 'future', p.post_date, 0), p.post_date DESC",
        UTLV_OWNER_META,
        UTLV_STORE,
        time() - 6 * HOUR_IN_SECONDS
    ));
    foreach ($ids as $i => $id) {
        if (microtime(true) > $until) {
            return $i > 0;
        }
        if (!apply_filters('utlv_draw_picture', 0, (int) $id)) {
            update_post_meta((int) $id, '_utlv_no_picture', time());
        }
    }
    return false;
}

function utlv_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    delete_post_meta_by_key('_utlv_no_picture');
    utlv_work_start();
}, 90);
add_action('utlv_content_imported', fn ($state, $mode) => utlv_is_arriving() ? null : utlv_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('utlv_work', 0);
    if (!$at || $at > time() - UTLV_WORK_STALE || wp_doing_ajax() || !utlv_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        utlv_work_step(15);
        return;
    }
    utlv_work_start();
});
