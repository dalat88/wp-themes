<?php
defined('ABSPATH') || exit;

const KNC_WORK_SECONDS = 25;
const KNC_WORK_STALE = 90;

function knc_work_key(): string
{
    return hash_hmac('sha256', 'knc_work', wp_salt('nonce'));
}

function knc_work_start(): void
{
    update_option('knc_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 'knc_work', 'key' => knc_work_key()),
    ));
}

function knc_work_step(int $seconds = KNC_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 'knc_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!knc_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('knc_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('knc_work', false, $until);
    $more = knc_work_pictures($until) || $more;
    update_option('knc_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function knc_work_request(): void
{
    if (!hash_equals(knc_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (knc_work_step()) {
        knc_work_start();
    }
    wp_die();
}
add_action('wp_ajax_knc_work', 'knc_work_request');
add_action('wp_ajax_nopriv_knc_work', 'knc_work_request');

function knc_work_pictures(float $until): bool
{
    global $wpdb;
    if (!has_filter('knc_draw_picture')) {
        return false;
    }
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s AND o.meta_value = %s
         LEFT JOIN {$wpdb->postmeta} t ON t.post_id = p.ID AND t.meta_key = '_thumbnail_id'
         LEFT JOIN {$wpdb->postmeta} x ON x.post_id = p.ID AND x.meta_key = '_knc_no_picture' AND x.meta_value > %d
         WHERE p.post_type IN ('" . implode("', '", KNC_SITE['cover']['types'] ?? array('post', 'page')) . "') AND p.post_status IN ('publish', 'future') AND t.meta_id IS NULL AND x.meta_id IS NULL
         ORDER BY p.post_status = 'future', p.post_type = 'page', IF(p.post_status = 'future', p.post_date, 0), p.post_date DESC",
        KNC_OWNER_META,
        KNC_STORE,
        time() - 6 * HOUR_IN_SECONDS
    ));
    foreach ($ids as $i => $id) {
        if (microtime(true) > $until) {
            return $i > 0;
        }
        if (!apply_filters('knc_draw_picture', 0, (int) $id)) {
            update_post_meta((int) $id, '_knc_no_picture', time());
        }
    }
    return false;
}

function knc_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    delete_post_meta_by_key('_knc_no_picture');
    knc_work_start();
}, 90);
add_action('knc_content_imported', fn ($state, $mode) => knc_is_arriving() ? null : knc_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('knc_work', 0);
    if (!$at || $at > time() - KNC_WORK_STALE || wp_doing_ajax() || !knc_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        knc_work_step(15);
        return;
    }
    knc_work_start();
});
