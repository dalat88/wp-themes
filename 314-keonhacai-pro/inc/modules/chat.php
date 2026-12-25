<?php
defined('ABSPATH') || exit;

const KNPC_CHAT_DB = '3';
const KNPC_CHAT_MAX = 300;
const KNPC_CHAT_KEEP = 2 * DAY_IN_SECONDS;
const KNPC_CHAT_HISTORY = 200;

function knpc_chat_table(): string
{
    global $wpdb;
    return $wpdb->prefix . 'knpc_chat';
}

function knpc_chat_install(): void
{
    global $wpdb;
    if (!(int) $wpdb->get_var("SELECT GET_LOCK('knpc_chat_install', 0)")) {
        return;
    }
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta('CREATE TABLE ' . knpc_chat_table() . " (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  room varchar(40) NOT NULL,
  user_id bigint(20) unsigned NOT NULL,
  display_name varchar(250) NOT NULL,
  message text NOT NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY room_id (room,id),
  KEY created_at (created_at)
) " . $wpdb->get_charset_collate() . ';');
    update_option('knpc_chat_db', KNPC_CHAT_DB, true);
    if (wp_get_schedule('knpc_chat_cleanup') !== 'hourly') {
        wp_clear_scheduled_hook('knpc_chat_cleanup');
        wp_schedule_event(time() + HOUR_IN_SECONDS, 'hourly', 'knpc_chat_cleanup');
    }
    $wpdb->query("SELECT RELEASE_LOCK('knpc_chat_install')");
}
add_action('after_switch_theme', 'knpc_chat_install');
add_action('init', function () {
    if (knp_is_active() && get_option('knpc_chat_db') !== KNPC_CHAT_DB) {
        knpc_chat_install();
    }
});
add_action('switch_theme', fn () => wp_clear_scheduled_hook('knpc_chat_cleanup'));

add_action('knpc_chat_cleanup', function () {
    global $wpdb;
    $wpdb->query($wpdb->prepare('DELETE FROM ' . knpc_chat_table() . ' WHERE created_at < %s', gmdate('Y-m-d H:i:s', time() - KNPC_CHAT_KEEP)));
    foreach ((array) glob(knpc_chat_feed_dir() . '/*.json') as $f) {
        if (filemtime($f) < time() - KNPC_CHAT_KEEP) {
            wp_delete_file($f);
        }
    }
});

function knpc_chat_rooms(): array
{
    return knp_member_on('chat') ? (array) apply_filters('knpc_chat_rooms', array()) : array();
}

function knpc_chat_feed_dir(): string
{
    return knp_member_dir('cache/' . KNP_STORE . '/chat');
}

function knpc_chat_feed_url(): string
{
    $dir = knpc_chat_feed_dir();
    return is_dir($dir) && wp_is_writable($dir) ? content_url('cache/' . KNP_STORE . '/chat/') : '';
}

function knpc_chat_publish(string $room): void
{
    global $wpdb;
    if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/', $room) || knpc_chat_feed_url() === '') {
        return;
    }
    $rows = array_reverse((array) $wpdb->get_results($wpdb->prepare(
        'SELECT * FROM ' . knpc_chat_table() . ' WHERE room = %s AND created_at >= %s ORDER BY id DESC LIMIT 50',
        $room,
        gmdate('Y-m-d H:i:s', time() - KNPC_CHAT_KEEP)
    )));
    $json = wp_json_encode(array(
        'm' => array_map('knpc_chat_row', $rows),
        'a' => knpc_avatars($rows),
        'd' => knpc_chat_gone($room),
    ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $file = knpc_chat_feed_dir() . '/' . $room . '.json';
    $tmp = $file . '.' . wp_generate_password(6, false) . '.tmp';
    if (@file_put_contents($tmp, $json) === false) {
        return;
    }
    clearstatcache(true, $file);
    $mtime = max(time(), is_file($file) ? filemtime($file) + 1 : 0);
    @touch($tmp, $mtime);
    @rename($tmp, $file);
}

function knpc_chat_gone(string $room): array
{
    return array_map('intval', (array) (get_transient('knpc_chat_gone_' . md5($room)) ?: array()));
}

function knpc_chat_can_moderate(): bool
{
    return current_user_can('edit_others_posts');
}

function knpc_chat_row(object $r): array
{
    return array(
        'id' => (int) $r->id,
        'u' => (int) $r->user_id,
        'n' => (string) $r->display_name,
        't' => (string) $r->message,
        'at' => (int) strtotime($r->created_at . ' UTC'),
    );
}

function knpc_avatar_teams(): array
{
    return (array) apply_filters('knpc_avatar_teams', array(
        33 => 'Man United', 40 => 'Liverpool', 42 => 'Arsenal', 50 => 'Man City', 49 => 'Chelsea', 47 => 'Tottenham',
        541 => 'Real Madrid', 529 => 'Barcelona', 157 => 'Bayern', 165 => 'Dortmund', 496 => 'Juventus', 505 => 'Inter',
        489 => 'AC Milan', 85 => 'PSG',
    ));
}

function knpc_avatar_team_url(int $id): string
{
    return (string) apply_filters('knpc_avatar_team_url', 'https://img.383.im/teams/' . $id . '.webp', $id);
}

const KNPC_AVATAR_EMOJI = array('⚽', '🏆', '🔥', '⭐', '👑', '🦁', '🐯', '🦅', '🐉', '🎯');
const KNPC_AVATAR_DIR = 'keonhacai-pro-data/avatars';

function knpc_avatar(int $user_id): array
{
    $v = (string) get_user_meta($user_id, 'knp_avatar', true);
    [$kind, $val] = array_pad(explode(':', $v, 2), 2, '');
    if ($kind === 't' && isset(knpc_avatar_teams()[(int) $val])) {
        return array('a' => knpc_avatar_team_url((int) $val));
    }
    if ($kind === 'e' && in_array($val, KNPC_AVATAR_EMOJI, true)) {
        return array('e' => $val);
    }
    if ($kind === 'u' && preg_match('/^\d+-[a-f0-9]{8}\.webp$/', $val)) {
        return array('a' => content_url(KNPC_AVATAR_DIR) . '/' . $val, 'p' => 1);
    }
    return array();
}

function knpc_avatars(array $rows): object
{
    $ids = array_values(array_unique(array_map(fn ($r) => (int) $r->user_id, $rows)));
    if ($ids) {
        update_meta_cache('user', $ids);
    }
    $out = array();
    foreach ($ids as $id) {
        if ($a = knpc_avatar($id)) {
            $out[$id] = $a;
        }
    }
    return (object) $out;
}

function knpc_avatar_upload(int $user_id, array $file)
{
    if (!empty($file['error']) || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return new WP_Error('knpc_avatar', 'Không tải được ảnh lên.', array('status' => 400));
    }
    if ((int) $file['size'] > 2 * MB_IN_BYTES) {
        return new WP_Error('knpc_avatar', 'Ảnh tối đa 2 MB.', array('status' => 400));
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info['mime'], array('image/jpeg', 'image/png', 'image/webp', 'image/gif'), true)) {
        return new WP_Error('knpc_avatar', 'Chỉ nhận ảnh JPG, PNG, WebP hoặc GIF.', array('status' => 400));
    }
    $editor = wp_get_image_editor($file['tmp_name']);
    if (is_wp_error($editor)) {
        return new WP_Error('knpc_avatar', 'Máy chủ không xử lý được ảnh này.', array('status' => 400));
    }
    $editor->resize(128, 128, true);
    $editor->set_quality(82);
    $dir = knp_member_dir(KNPC_AVATAR_DIR);
    $name = $user_id . '-' . substr(md5(uniqid((string) $user_id, true)), 0, 8) . '.webp';
    $saved = $editor->save($dir . '/' . $name, 'image/webp');
    if (is_wp_error($saved)) {
        return new WP_Error('knpc_avatar', 'Không lưu được ảnh.', array('status' => 500));
    }
    knpc_avatar_drop_file($user_id);
    update_user_meta($user_id, 'knp_avatar', 'u:' . $name);
    return true;
}

function knpc_avatar_drop_file(int $user_id): void
{
    $v = (string) get_user_meta($user_id, 'knp_avatar', true);
    if (preg_match('/^u:(\d+-[a-f0-9]{8}\.webp)$/', $v, $m) && (int) $m[1] === $user_id) {
        wp_delete_file(knp_member_dir(KNPC_AVATAR_DIR) . '/' . $m[1]);
    }
}
add_action('delete_user', 'knpc_avatar_drop_file');

function knpc_chat_nocache(?WP_REST_Response $response = null): void
{
    $headers = array(
        'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
        'Pragma' => 'no-cache',
        'Expires' => '0',
        'X-LiteSpeed-Cache-Control' => 'no-cache',
        'CDN-Cache-Control' => 'no-store',
        'Cloudflare-CDN-Cache-Control' => 'no-store',
    );
    if (!defined('DONOTCACHEPAGE')) {
        define('DONOTCACHEPAGE', true);
    }
    do_action('litespeed_control_set_nocache', 'knpc chat');
    if ($response) {
        foreach ($headers as $k => $v) {
            $response->header($k, $v);
        }
    } elseif (!headers_sent()) {
        foreach ($headers as $k => $v) {
            header($k . ': ' . $v);
        }
    }
}

add_filter('rest_post_dispatch', function ($response, $server, $request) {
    if ($response instanceof WP_REST_Response && str_starts_with((string) $request->get_route(), '/knpc/v1/chat')) {
        knpc_chat_nocache($response);
    }
    return $response;
}, 10, 3);

function knpc_chat_session(): void
{
    knpc_chat_nocache();
    if (!is_user_logged_in()) {
        wp_send_json(array('in' => false));
    }
    $u = wp_get_current_user();
    $back = wp_validate_redirect(knp_member_input('back', 'POST'), home_url('/'));
    wp_send_json(array(
        'in' => true,
        'id' => $u->ID,
        'name' => $u->display_name ?: $u->user_login,
        'nonce' => wp_create_nonce('wp_rest'),
        'mod' => knpc_chat_can_moderate(),
        'logout' => html_entity_decode(wp_logout_url($back)),
        'avatar' => (object) knpc_avatar($u->ID),
        'teams' => array_map(fn ($id, $n) => array('k' => 't:' . $id, 'a' => knpc_avatar_team_url((int) $id), 'n' => $n), array_keys(knpc_avatar_teams()), knpc_avatar_teams()),
        'emoji' => KNPC_AVATAR_EMOJI,
    ));
}
add_action('wp_ajax_knpc_chat_session', 'knpc_chat_session');
add_action('wp_ajax_nopriv_knpc_chat_session', 'knpc_chat_session');

function knpc_chat_config(): array
{
    return array(
        'chat' => esc_url_raw(rest_url('knpc/v1/chat')),
        'chatFeed' => knpc_chat_feed_url(),
        'ajax' => esc_url_raw(admin_url('admin-ajax.php')),
    );
}

function knpc_chat_box(string $room, string $back): string
{
    $label = knpc_chat_rooms()[$room] ?? '';
    if ($label === '') {
        return '';
    }
    wp_enqueue_script('knp-member');
    ob_start();
    ?>
        <aside class="knp-murmur" aria-label="Chat trực tiếp" data-chat data-room="<?php echo esc_attr($room); ?>" data-back="<?php echo esc_url($back); ?>">
            <header class="knp-murmur-capline">
                <h2>Chat <span data-chat-sport><?php echo esc_html($label); ?></span></h2>
                <div class="knp-murmur-profile" data-chat-acct hidden>
                    <button type="button" class="knp-murmur-ego" data-chat-me aria-expanded="false" aria-controls="knp-murmur-optionbox" title="Đổi ảnh đại diện"><b data-chat-name></b></button>
                    <a href="#" data-chat-logout>Thoát</a>
                </div>
            </header>
            <div class="knp-murmur-optionbox" id="knp-murmur-optionbox" data-chat-picker hidden>
                <div class="knp-murmur-optionbox-capline"><b>Ảnh đại diện của bạn</b><button type="button" data-chat-picker-close aria-label="Đóng">×</button></div>
                <label class="knp-murmur-upload"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>Tải ảnh của bạn lên<input type="file" id="knp-talk-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" data-chat-upload></label>
                <p>hoặc chọn biểu tượng có sẵn:</p>
                <div class="knp-murmur-variants" data-chat-picker-grid></div>
                <p class="knp-murmur-optionbox-message" data-chat-picker-msg role="status"></p>
            </div>
            <ol class="knp-murmur-history" data-chat-log aria-live="polite" aria-label="Tin nhắn"></ol>
            <form class="knp-murmur-inputs" data-chat-form>
                <label class="screen-reader-text" for="knp-talk-input">Tin nhắn</label>
                <input id="knp-talk-input" name="message" type="text" maxlength="<?php echo (int) KNPC_CHAT_MAX; ?>" autocomplete="off" placeholder="Đăng nhập để trò chuyện" disabled>
                <button type="submit" disabled aria-label="Gửi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 12 16-8-6 16-2-6z"/></svg></button>
            </form>
            <p class="knp-murmur-visitor" data-chat-guest>
                <a href="<?php echo esc_url(wp_login_url($back)); ?>">Đăng nhập</a><?php if (get_option('users_can_register')) : ?> hoặc <a href="<?php echo esc_url(wp_registration_url()); ?>">đăng ký</a><?php endif; ?> để trò chuyện.
            </p>
        </aside>
    <?php
    return (string) ob_get_clean();
}

function knpc_chat_remove(int $id): bool
{
    global $wpdb;
    $room = (string) $wpdb->get_var($wpdb->prepare('SELECT room FROM ' . knpc_chat_table() . ' WHERE id = %d', $id));
    if ($room === '' || !$wpdb->delete(knpc_chat_table(), array('id' => $id), array('%d'))) {
        return false;
    }
    $gone = (array) (get_transient('knpc_chat_gone_' . md5($room)) ?: array());
    set_transient('knpc_chat_gone_' . md5($room), array_slice(array_merge($gone, array($id)), -100), HOUR_IN_SECONDS);
    knpc_chat_publish($room);
    return true;
}

add_action('rest_api_init', function () {
    $room = array('type' => 'string', 'required' => true, 'pattern' => '^[A-Za-z0-9_-]{1,40}$');

    register_rest_route('knpc/v1', '/chat', array(
        array(
            'methods' => 'GET',
            'permission_callback' => '__return_true',
            'args' => array('room' => $room, 'after' => array('type' => 'integer', 'default' => 0, 'minimum' => 0)),
            'callback' => function (WP_REST_Request $r) {
                global $wpdb;
                $t = knpc_chat_table();
                $after = (int) $r['after'];
                $rows = (array) ($after
                    ? $wpdb->get_results($wpdb->prepare("SELECT * FROM $t WHERE room = %s AND id > %d ORDER BY id ASC LIMIT 50", $r['room'], $after))
                    : array_reverse((array) $wpdb->get_results($wpdb->prepare("SELECT * FROM $t WHERE room = %s AND created_at >= %s ORDER BY id DESC LIMIT %d", $r['room'], gmdate('Y-m-d H:i:s', time() - KNPC_CHAT_KEEP), KNPC_CHAT_HISTORY))));
                if (!$after && knpc_chat_feed_url() !== '' && !is_file(knpc_chat_feed_dir() . '/' . $r['room'] . '.json') && isset(knpc_chat_rooms()[(string) $r['room']])) {
                    knpc_chat_publish((string) $r['room']);
                }
                return rest_ensure_response(array(
                    'm' => array_map('knpc_chat_row', $rows),
                    'a' => knpc_avatars($rows),
                    'd' => knpc_chat_gone((string) $r['room']),
                ));
            },
        ),
        array(
            'methods' => 'POST',
            'permission_callback' => fn () => is_user_logged_in() ?: new WP_Error('knpc_chat', 'Bạn cần đăng nhập để trò chuyện.', array('status' => 401)),
            'args' => array('room' => $room, 'message' => array('type' => 'string', 'required' => true)),
            'callback' => function (WP_REST_Request $r) {
                global $wpdb;
                $user = wp_get_current_user();
                $text = wp_check_invalid_utf8((string) $r['message']);
                $text = trim((string) preg_replace(array('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '/\s+/u'), array('', ' '), $text));
                if ($text === '') {
                    return new WP_Error('knpc_chat', 'Tin nhắn trống.', array('status' => 400));
                }
                if (mb_strlen($text) > KNPC_CHAT_MAX) {
                    return new WP_Error('knpc_chat', 'Tin nhắn tối đa ' . KNPC_CHAT_MAX . ' ký tự.', array('status' => 400));
                }
                $room = (string) $r['room'];
                if (!isset(knpc_chat_rooms()[$room])) {
                    return new WP_Error('knpc_chat', 'Phòng chat này đã đóng.', array('status' => 404));
                }
                $key = 'knpc_chat_wait_' . $user->ID;
                if (get_transient($key)) {
                    return new WP_Error('knpc_chat', 'Bạn gửi nhanh quá, đợi 2 giây rồi gửi tiếp nhé.', array('status' => 429));
                }
                set_transient($key, 1, 2);
                if (wp_check_comment_disallowed_list($user->display_name, $user->user_email, '', $text, knp_client_ip(), '')) {
                    return new WP_Error('knpc_chat', 'Tin nhắn chứa từ không được phép.', array('status' => 400));
                }
                $ok = $wpdb->insert(knpc_chat_table(), array(
                    'room' => $room,
                    'user_id' => $user->ID,
                    'display_name' => mb_substr($user->display_name ?: $user->user_login, 0, 250),
                    'message' => $text,
                    'created_at' => gmdate('Y-m-d H:i:s'),
                ), array('%s', '%d', '%s', '%s', '%s'));
                if (!$ok) {
                    return new WP_Error('knpc_chat', 'Không gửi được, vui lòng thử lại.', array('status' => 500));
                }
                $row = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . knpc_chat_table() . ' WHERE id = %d', $wpdb->insert_id));
                knpc_chat_publish($room);
                return rest_ensure_response(array('m' => knpc_chat_row($row), 'a' => knpc_avatars(array($row))));
            },
        ),
    ));

    register_rest_route('knpc/v1', '/chat/avatar', array(
        'methods' => 'POST',
        'permission_callback' => fn () => is_user_logged_in() ?: new WP_Error('knpc_chat', 'Bạn cần đăng nhập.', array('status' => 401)),
        'callback' => function (WP_REST_Request $r) {
            $uid = get_current_user_id();
            $key = 'knpc_avatar_wait_' . $uid;
            if (get_transient($key)) {
                return new WP_Error('knpc_avatar', 'Đổi ảnh chậm lại một chút nhé.', array('status' => 429));
            }
            set_transient($key, 1, 5);
            $files = $r->get_file_params();
            if (!empty($files['file'])) {
                $done = knpc_avatar_upload($uid, $files['file']);
                if (is_wp_error($done)) {
                    return $done;
                }
            } else {
                $pick = (string) $r['pick'];
                [$kind, $val] = array_pad(explode(':', $pick, 2), 2, '');
                $ok = $pick === '' || ($kind === 't' && isset(knpc_avatar_teams()[(int) $val])) || ($kind === 'e' && in_array($val, KNPC_AVATAR_EMOJI, true));
                if (!$ok) {
                    return new WP_Error('knpc_avatar', 'Lựa chọn không hợp lệ.', array('status' => 400));
                }
                knpc_avatar_drop_file($uid);
                $pick === '' ? delete_user_meta($uid, 'knp_avatar') : update_user_meta($uid, 'knp_avatar', $pick);
            }
            global $wpdb;
            foreach ((array) $wpdb->get_col($wpdb->prepare('SELECT DISTINCT room FROM ' . knpc_chat_table() . ' WHERE user_id = %d AND created_at >= %s', $uid, gmdate('Y-m-d H:i:s', time() - KNPC_CHAT_KEEP))) as $room) {
                knpc_chat_publish((string) $room);
            }
            return rest_ensure_response(array('avatar' => (object) knpc_avatar($uid)));
        },
    ));

    register_rest_route('knpc/v1', '/chat/(?P<id>\d+)', array(
        'methods' => 'DELETE',
        'permission_callback' => 'knpc_chat_can_moderate',
        'callback' => function (WP_REST_Request $r) {
            return rest_ensure_response(array('ok' => knpc_chat_remove((int) $r['id'])));
        },
    ));
});
