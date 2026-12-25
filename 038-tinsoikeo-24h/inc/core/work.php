<?php
defined('ABSPATH') || exit;

const TSH_WORK_SECONDS = 25;
const TSH_WORK_STALE = 90;

function tsh_work_key(): string
{
    return hash_hmac('sha256', 'tsh_work', wp_salt('nonce'));
}

function tsh_work_start(): void
{
    update_option('tsh_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 'tsh_work', 'key' => tsh_work_key()),
    ));
}

function tsh_work_step(int $seconds = TSH_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 'tsh_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!tsh_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('tsh_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('tsh_work', false, $until);
    $more = tsh_work_pictures($until) || $more;
    update_option('tsh_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function tsh_work_request(): void
{
    if (!hash_equals(tsh_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (tsh_work_step()) {
        tsh_work_start();
    }
    wp_die();
}
add_action('wp_ajax_tsh_work', 'tsh_work_request');
add_action('wp_ajax_nopriv_tsh_work', 'tsh_work_request');

function tsh_work_pictures(float $until): bool
{
    global $wpdb;
    if (!has_filter('tsh_draw_picture')) {
        return false;
    }
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s AND o.meta_value = %s
         LEFT JOIN {$wpdb->postmeta} t ON t.post_id = p.ID AND t.meta_key = '_thumbnail_id'
         LEFT JOIN {$wpdb->postmeta} x ON x.post_id = p.ID AND x.meta_key = '_tsh_no_picture' AND x.meta_value > %d
         WHERE p.post_type IN ('" . implode("', '", TSH_SITE['cover']['types'] ?? array('post', 'page')) . "') AND p.post_status IN ('publish', 'future') AND t.meta_id IS NULL AND x.meta_id IS NULL
         ORDER BY p.post_status = 'future', p.post_type = 'page', IF(p.post_status = 'future', p.post_date, 0), p.post_date DESC",
        TSH_OWNER_META,
        TSH_STORE,
        time() - 6 * HOUR_IN_SECONDS
    ));
    foreach ($ids as $i => $id) {
        if (microtime(true) > $until) {
            return $i > 0;
        }
        if (!apply_filters('tsh_draw_picture', 0, (int) $id)) {
            update_post_meta((int) $id, '_tsh_no_picture', time());
        }
    }
    return false;
}

function tsh_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    delete_post_meta_by_key('_tsh_no_picture');
    tsh_work_start();
}, 90);
add_action('tsh_content_imported', fn ($state, $mode) => tsh_is_arriving() ? null : tsh_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('tsh_work', 0);
    if (!$at || $at > time() - TSH_WORK_STALE || wp_doing_ajax() || !tsh_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        tsh_work_step(15);
        return;
    }
    tsh_work_start();
});
