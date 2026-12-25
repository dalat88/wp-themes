<?php
defined('ABSPATH') || exit;

const GML_WORK_SECONDS = 25;
const GML_WORK_STALE = 90;

function gml_work_key(): string
{
    return hash_hmac('sha256', 'gml_work', wp_salt('nonce'));
}

function gml_work_start(): void
{
    update_option('gml_work', time(), true);
    wp_remote_post(admin_url('admin-ajax.php'), array(
        'timeout' => 0.5,
        'blocking' => false,
        'sslverify' => false,
        'body' => array('action' => 'gml_work', 'key' => gml_work_key()),
    ));
}

function gml_work_step(int $seconds = GML_WORK_SECONDS): bool
{
    global $wpdb;
    $lock = 'gml_work_' . md5(DB_NAME . $wpdb->prefix);
    if (!gml_is_active() || (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') {
        return false;
    }
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    update_option('gml_work', time(), true);
    $until = microtime(true) + $seconds;
    $more = (bool) apply_filters('gml_work', false, $until);
    $more = gml_work_pictures($until) || $more;
    update_option('gml_work', $more ? time() : 0, true);
    $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    return $more;
}

function gml_work_request(): void
{
    if (!hash_equals(gml_work_key(), (string) wp_unslash($_POST['key'] ?? ''))) {
        wp_die('', '', array('response' => 403));
    }
    ignore_user_abort(true);
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
    if (gml_work_step()) {
        gml_work_start();
    }
    wp_die();
}
add_action('wp_ajax_gml_work', 'gml_work_request');
add_action('wp_ajax_nopriv_gml_work', 'gml_work_request');

function gml_work_pictures(float $until): bool
{
    global $wpdb;
    if (!has_filter('gml_draw_picture')) {
        return false;
    }
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s AND o.meta_value = %s
         LEFT JOIN {$wpdb->postmeta} t ON t.post_id = p.ID AND t.meta_key = '_thumbnail_id'
         LEFT JOIN {$wpdb->postmeta} x ON x.post_id = p.ID AND x.meta_key = '_gml_no_picture' AND x.meta_value > %d
         WHERE p.post_type IN ('" . implode("', '", GML_SITE['cover']['types'] ?? array('post', 'page')) . "') AND p.post_status IN ('publish', 'future') AND t.meta_id IS NULL AND x.meta_id IS NULL
         ORDER BY p.post_status = 'future', p.post_type = 'page', IF(p.post_status = 'future', p.post_date, 0), p.post_date DESC",
        GML_OWNER_META,
        GML_STORE,
        time() - 6 * HOUR_IN_SECONDS
    ));
    foreach ($ids as $i => $id) {
        if (microtime(true) > $until) {
            return $i > 0;
        }
        if (!apply_filters('gml_draw_picture', 0, (int) $id)) {
            update_post_meta((int) $id, '_gml_no_picture', time());
        }
    }
    return false;
}

function gml_is_arriving(): bool
{
    return doing_action('after_switch_theme');
}

add_action('after_switch_theme', function () {
    delete_post_meta_by_key('_gml_no_picture');
    gml_work_start();
}, 90);
add_action('gml_content_imported', fn ($state, $mode) => gml_is_arriving() ? null : gml_work_start(), 90, 2);

add_action('shutdown', function () {
    $at = (int) get_option('gml_work', 0);
    if (!$at || $at > time() - GML_WORK_STALE || wp_doing_ajax() || !gml_is_active()) {
        return;
    }
    if (is_admin() && function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        gml_work_step(15);
        return;
    }
    gml_work_start();
});
