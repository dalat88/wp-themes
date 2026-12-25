<?php
defined('ABSPATH') || exit;

const SVPU_WORK_SECONDS = 25;
const SVPU_WORK_STALE = 90;

function svpu_work_key(): string
{
    return hash_hmac('sha256', 'svpu_work', wp_salt('nonce'));
}

function svpu_work_start(): void
{
    update_option('svpu_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 'svpu_work', 'key' => svpu_work_key()),
    ));
}

function svpu_work_step(int $seconds = SVPU_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 'svpu_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!svpu_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('svpu_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('svpu_work', false, $until);
    $more = svpu_work_pictures($until) || $more;
    update_option('svpu_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function svpu_work_request(): void
{
    if (!hash_equals(svpu_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (svpu_work_step()) {
        svpu_work_start();
    }
    wp_die();
}
add_action('wp_ajax_svpu_work', 'svpu_work_request');
add_action('wp_ajax_nopriv_svpu_work', 'svpu_work_request');

function svpu_work_pictures(float $until): bool
{
    global $wpdb;
    if (!has_filter('svpu_draw_picture')) {
        return false;
    }
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s AND o.meta_value = %s
         LEFT JOIN {$wpdb->postmeta} t ON t.post_id = p.ID AND t.meta_key = '_thumbnail_id'
         LEFT JOIN {$wpdb->postmeta} x ON x.post_id = p.ID AND x.meta_key = '_svpu_no_picture' AND x.meta_value > %d
         WHERE p.post_type IN ('" . implode("', '", SVPU_SITE['cover']['types'] ?? array('post', 'page')) . "') AND p.post_status IN ('publish', 'future') AND t.meta_id IS NULL AND x.meta_id IS NULL
         ORDER BY p.post_status = 'future', p.post_type = 'page', IF(p.post_status = 'future', p.post_date, 0), p.post_date DESC",
        SVPU_OWNER_META,
        SVPU_STORE,
        time() - 6 * HOUR_IN_SECONDS
    ));
    foreach ($ids as $i => $id) {
        if (microtime(true) > $until) {
            return $i > 0;
        }
        if (!apply_filters('svpu_draw_picture', 0, (int) $id)) {
            update_post_meta((int) $id, '_svpu_no_picture', time());
        }
    }
    return false;
}

function svpu_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    delete_post_meta_by_key('_svpu_no_picture');
    svpu_work_start();
}, 90);
add_action('svpu_content_imported', fn ($state, $mode) => svpu_is_arriving() ? null : svpu_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('svpu_work', 0);
    if (!$at || $at > time() - SVPU_WORK_STALE || wp_doing_ajax() || !svpu_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        svpu_work_step(15);
        return;
    }
    svpu_work_start();
});
