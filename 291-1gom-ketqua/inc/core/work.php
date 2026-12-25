<?php
defined('ABSPATH') || exit;

const GOKQ_WORK_SECONDS = 25;
const GOKQ_WORK_STALE = 90;

function gokq_work_key(): string
{
    return hash_hmac('sha256', 'gokq_work', wp_salt('nonce'));
}

function gokq_work_start(): void
{
    update_option('gokq_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 'gokq_work', 'key' => gokq_work_key()),
    ));
}

function gokq_work_step(int $seconds = GOKQ_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 'gokq_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!gokq_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('gokq_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('gokq_work', false, $until);
    $more = gokq_work_pictures($until) || $more;
    update_option('gokq_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function gokq_work_request(): void
{
    if (!hash_equals(gokq_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (gokq_work_step()) {
        gokq_work_start();
    }
    wp_die();
}
add_action('wp_ajax_gokq_work', 'gokq_work_request');
add_action('wp_ajax_nopriv_gokq_work', 'gokq_work_request');

function gokq_work_pictures(float $until): bool
{
    global $wpdb;
    if (!has_filter('gokq_draw_picture')) {
        return false;
    }
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s AND o.meta_value = %s
         LEFT JOIN {$wpdb->postmeta} t ON t.post_id = p.ID AND t.meta_key = '_thumbnail_id'
         LEFT JOIN {$wpdb->postmeta} x ON x.post_id = p.ID AND x.meta_key = '_gokq_no_picture' AND x.meta_value > %d
         WHERE p.post_type IN ('" . implode("', '", GOKQ_SITE['cover']['types'] ?? array('post', 'page')) . "') AND p.post_status IN ('publish', 'future') AND t.meta_id IS NULL AND x.meta_id IS NULL
         ORDER BY p.post_status = 'future', p.post_type = 'page', IF(p.post_status = 'future', p.post_date, 0), p.post_date DESC",
        GOKQ_OWNER_META,
        GOKQ_STORE,
        time() - 6 * HOUR_IN_SECONDS
    ));
    foreach ($ids as $i => $id) {
        if (microtime(true) > $until) {
            return $i > 0;
        }
        if (!apply_filters('gokq_draw_picture', 0, (int) $id)) {
            update_post_meta((int) $id, '_gokq_no_picture', time());
        }
    }
    return false;
}

function gokq_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    delete_post_meta_by_key('_gokq_no_picture');
    gokq_work_start();
}, 90);
add_action('gokq_content_imported', fn ($state, $mode) => gokq_is_arriving() ? null : gokq_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('gokq_work', 0);
    if (!$at || $at > time() - GOKQ_WORK_STALE || wp_doing_ajax() || !gokq_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        gokq_work_step(15);
        return;
    }
    gokq_work_start();
});
