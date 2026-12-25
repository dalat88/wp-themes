<?php
defined('ABSPATH') || exit;

const CKGD_WORK_SECONDS = 25;
const CKGD_WORK_STALE = 90;

function ckgd_work_key(): string
{
    return hash_hmac('sha256', 'ckgd_work', wp_salt('nonce'));
}

function ckgd_work_start(): void
{
    update_option('ckgd_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 'ckgd_work', 'key' => ckgd_work_key()),
    ));
}

function ckgd_work_step(int $seconds = CKGD_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 'ckgd_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!ckgd_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('ckgd_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('ckgd_work', false, $until);
    $more = ckgd_work_pictures($until) || $more;
    update_option('ckgd_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function ckgd_work_request(): void
{
    if (!hash_equals(ckgd_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (ckgd_work_step()) {
        ckgd_work_start();
    }
    wp_die();
}
add_action('wp_ajax_ckgd_work', 'ckgd_work_request');
add_action('wp_ajax_nopriv_ckgd_work', 'ckgd_work_request');

function ckgd_work_pictures(float $until): bool
{
    global $wpdb;
    if (!has_filter('ckgd_draw_picture')) {
        return false;
    }
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s AND o.meta_value = %s
         LEFT JOIN {$wpdb->postmeta} t ON t.post_id = p.ID AND t.meta_key = '_thumbnail_id'
         LEFT JOIN {$wpdb->postmeta} x ON x.post_id = p.ID AND x.meta_key = '_ckgd_no_picture' AND x.meta_value > %d
         WHERE p.post_type IN ('" . implode("', '", CKGD_SITE['cover']['types'] ?? array('post', 'page')) . "') AND p.post_status IN ('publish', 'future') AND t.meta_id IS NULL AND x.meta_id IS NULL
         ORDER BY p.post_status = 'future', p.post_type = 'page', IF(p.post_status = 'future', p.post_date, 0), p.post_date DESC",
        CKGD_OWNER_META,
        CKGD_STORE,
        time() - 6 * HOUR_IN_SECONDS
    ));
    foreach ($ids as $i => $id) {
        if (microtime(true) > $until) {
            return $i > 0;
        }
        if (!apply_filters('ckgd_draw_picture', 0, (int) $id)) {
            update_post_meta((int) $id, '_ckgd_no_picture', time());
        }
    }
    return false;
}

function ckgd_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    delete_post_meta_by_key('_ckgd_no_picture');
    ckgd_work_start();
}, 90);
add_action('ckgd_content_imported', fn ($state, $mode) => ckgd_is_arriving() ? null : ckgd_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('ckgd_work', 0);
    if (!$at || $at > time() - CKGD_WORK_STALE || wp_doing_ajax() || !ckgd_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        ckgd_work_step(15);
        return;
    }
    ckgd_work_start();
});
