<?php
defined('ABSPATH') || exit;

const SVNT_WORK_SECONDS = 25;
const SVNT_WORK_STALE = 90;

function svnt_work_key(): string
{
    return hash_hmac('sha256', 'svnt_work', wp_salt('nonce'));
}

function svnt_work_start(): void
{
    update_option('svnt_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 'svnt_work', 'key' => svnt_work_key()),
    ));
}

function svnt_work_step(int $seconds = SVNT_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 'svnt_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!svnt_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('svnt_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('svnt_work', false, $until);
    $more = svnt_work_pictures($until) || $more;
    update_option('svnt_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function svnt_work_request(): void
{
    if (!hash_equals(svnt_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (svnt_work_step()) {
        svnt_work_start();
    }
    wp_die();
}
add_action('wp_ajax_svnt_work', 'svnt_work_request');
add_action('wp_ajax_nopriv_svnt_work', 'svnt_work_request');

function svnt_work_pictures(float $until): bool
{
    global $wpdb;
    if (!has_filter('svnt_draw_picture')) {
        return false;
    }
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s AND o.meta_value = %s
         LEFT JOIN {$wpdb->postmeta} t ON t.post_id = p.ID AND t.meta_key = '_thumbnail_id'
         LEFT JOIN {$wpdb->postmeta} x ON x.post_id = p.ID AND x.meta_key = '_svnt_no_picture' AND x.meta_value > %d
         WHERE p.post_type IN ('" . implode("', '", SVNT_SITE['cover']['types'] ?? array('post', 'page')) . "') AND p.post_status IN ('publish', 'future') AND t.meta_id IS NULL AND x.meta_id IS NULL
         ORDER BY p.post_status = 'future', p.post_type = 'page', IF(p.post_status = 'future', p.post_date, 0), p.post_date DESC",
        SVNT_OWNER_META,
        SVNT_STORE,
        time() - 6 * HOUR_IN_SECONDS
    ));
    foreach ($ids as $i => $id) {
        if (microtime(true) > $until) {
            return $i > 0;
        }
        if (!apply_filters('svnt_draw_picture', 0, (int) $id)) {
            update_post_meta((int) $id, '_svnt_no_picture', time());
        }
    }
    return false;
}

function svnt_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    delete_post_meta_by_key('_svnt_no_picture');
    svnt_work_start();
}, 90);
add_action('svnt_content_imported', fn ($state, $mode) => svnt_is_arriving() ? null : svnt_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('svnt_work', 0);
    if (!$at || $at > time() - SVNT_WORK_STALE || wp_doing_ajax() || !svnt_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        svnt_work_step(15);
        return;
    }
    svnt_work_start();
});
