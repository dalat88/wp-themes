<?php
defined('ABSPATH') || exit;

const SVATC_CHAT_DB = '3';
const SVATC_CHAT_MAX = 300;
const SVATC_CHAT_KEEP = 2 * DAY_IN_SECONDS;
const SVATC_CHAT_HISTORY = 200;

function svatc_chat_table(): string
{
    global $wpdb;
    return $wpdb->prefix . 'svatc_chat';
}

function svatc_chat_install(): void
{
    global $wpdb;
    if (!(int) $wpdb->get_var("SELECT GET_LOCK('svatc_chat_install', 0)")) {
        return;
    }
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta('CREATE TABLE ' . svatc_chat_table() . " (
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
    update_option('svatc_chat_db', SVATC_CHAT_DB, true);
    if (wp_get_schedule('svatc_chat_cleanup') !== 'hourly') {
        wp_clear_scheduled_hook('svatc_chat_cleanup');
        wp_schedule_event(time() + HOUR_IN_SECONDS, 'hourly', 'svatc_chat_cleanup');
    }
    $wpdb->query("SELECT RELEASE_LOCK('svatc_chat_install')");
}
add_action('after_switch_theme', 'svatc_chat_install');
add_action('init', function () {
    if (svat_is_active() && get_option('svatc_chat_db') !== SVATC_CHAT_DB) {
        svatc_chat_install();
    }
});
add_action('switch_theme', fn () => wp_clear_scheduled_hook('svatc_chat_cleanup'));

add_action('svatc_chat_cleanup', function () {
    global $wpdb;
    $wpdb->query($wpdb->prepare('DELETE FROM ' . svatc_chat_table() . ' WHERE created_at < %s', gmdate('Y-m-d H:i:s', time() - SVATC_CHAT_KEEP)));
    foreach ((array) glob(svatc_chat_feed_dir() . '/*.json') as $f) {
        if (filemtime($f) < time() - SVATC_CHAT_KEEP) {
            wp_delete_file($f);
        }
    }
});

function svatc_chat_rooms(): array
{
    return svat_member_on('chat') ? (array) apply_filters('svatc_chat_rooms', array()) : array();
}

function svatc_chat_feed_dir(): string
{
    return svat_member_dir('cache/' . SVAT_STORE . '/chat');
}

function svatc_chat_feed_url(): string
{
    $dir = svatc_chat_feed_dir();
    return is_dir($dir) && wp_is_writable($dir) ? content_url('cache/' . SVAT_STORE . '/chat/') : '';
}

function svatc_chat_publish(string $room): void
{
    global $wpdb;
    if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/', $room) || svatc_chat_feed_url() === '') {
        return;
    }
    $rows = array_reverse((array) $wpdb->get_results($wpdb->prepare(
        'SELECT * FROM ' . svatc_chat_table() . ' WHERE room = %s AND created_at >= %s ORDER BY id DESC LIMIT 50',
        $room,
        gmdate('Y-m-d H:i:s', time() - SVATC_CHAT_KEEP)
    )));
    $json = wp_json_encode(array(
        'm' => array_map('svatc_chat_row', $rows),
        'a' => svatc_avatars($rows),
        'd' => svatc_chat_gone($room),
    ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $file = svatc_chat_feed_dir() . '/' . $room . '.json';
    $tmp = $file . '.' . wp_generate_password(6, false) . '.tmp';
    if (@file_put_contents($tmp, $json) === false) {
        return;
    }
    clearstatcache(true, $file);
    $mtime = max(time(), is_file($file) ? filemtime($file) + 1 : 0);
    @touch($tmp, $mtime);
    @rename($tmp, $file);
}

function svatc_chat_gone(string $room): array
{
    return array_map('intval', (array) (get_transient('svatc_chat_gone_' . md5($room)) ?: array()));
}

function svatc_chat_can_moderate(): bool
{
    return current_user_can('edit_others_posts');
}

function svatc_chat_row(object $r): array
{
    return array(
        'id' => (int) $r->id,
        'u' => (int) $r->user_id,
        'n' => (string) $r->display_name,
        't' => (string) $r->message,
        'at' => (int) strtotime($r->created_at . ' UTC'),
    );
}

function svatc_avatar_teams(): array
{
    return (array) apply_filters('svatc_avatar_teams', array(
        33 => 'Man United', 40 => 'Liverpool', 42 => 'Arsenal', 50 => 'Man City', 49 => 'Chelsea', 47 => 'Tottenham',
        541 => 'Real Madrid', 529 => 'Barcelona', 157 => 'Bayern', 165 => 'Dortmund', 496 => 'Juventus', 505 => 'Inter',
        489 => 'AC Milan', 85 => 'PSG',
    ));
}

function svatc_avatar_team_url(int $id): string
{
    return (string) apply_filters('svatc_avatar_team_url', 'https://img.383.im/teams/' . $id . '.webp', $id);
}

const SVATC_AVATAR_EMOJI = array('⚽', '🏆', '🔥', '⭐', '👑', '🦁', '🐯', '🦅', '🐉', '🎯');
const SVATC_AVATAR_DIR = '7m-atlas-data/avatars';

function svatc_avatar(int $user_id): array
{
    $v = (string) get_user_meta($user_id, 'svat_avatar', true);
    [$kind, $val] = array_pad(explode(':', $v, 2), 2, '');
    if ($kind === 't' && isset(svatc_avatar_teams()[(int) $val])) {
        return array('a' => svatc_avatar_team_url((int) $val));
    }
    if ($kind === 'e' && in_array($val, SVATC_AVATAR_EMOJI, true)) {
        return array('e' => $val);
    }
    if ($kind === 'u' && preg_match('/^\d+-[a-f0-9]{8}\.webp$/', $val)) {
        return array('a' => content_url(SVATC_AVATAR_DIR) . '/' . $val, 'p' => 1);
    }
    return array();
}

function svatc_avatars(array $rows): object
{
    $ids = array_values(array_unique(array_map(fn ($r) => (int) $r->user_id, $rows)));
    if ($ids) {
        update_meta_cache('user', $ids);
    }
    $out = array();
    foreach ($ids as $id) {
        if ($a = svatc_avatar($id)) {
            $out[$id] = $a;
        }
    }
    return (object) $out;
}

function svatc_avatar_upload(int $user_id, array $file)
{
    if (!empty($file['error']) || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return new WP_Error('svatc_avatar', 'Không tải được ảnh lên.', array('status' => 400));
    }
    if ((int) $file['size'] > 2 * MB_IN_BYTES) {
        return new WP_Error('svatc_avatar', 'Ảnh tối đa 2 MB.', array('status' => 400));
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info['mime'], array('image/jpeg', 'image/png', 'image/webp', 'image/gif'), true)) {
        return new WP_Error('svatc_avatar', 'Chỉ nhận ảnh JPG, PNG, WebP hoặc GIF.', array('status' => 400));
    }
    $editor = wp_get_image_editor($file['tmp_name']);
    if (is_wp_error($editor)) {
        return new WP_Error('svatc_avatar', 'Máy chủ không xử lý được ảnh này.', array('status' => 400));
    }
    $editor->resize(128, 128, true);
    $editor->set_quality(82);
    $dir = svat_member_dir(SVATC_AVATAR_DIR);
    $name = $user_id . '-' . substr(md5(uniqid((string) $user_id, true)), 0, 8) . '.webp';
    $saved = $editor->save($dir . '/' . $name, 'image/webp');
    if (is_wp_error($saved)) {
        return new WP_Error('svatc_avatar', 'Không lưu được ảnh.', array('status' => 500));
    }
    svatc_avatar_drop_file($user_id);
    update_user_meta($user_id, 'svat_avatar', 'u:' . $name);
    return true;
}

function svatc_avatar_drop_file(int $user_id): void
{
    $v = (string) get_user_meta($user_id, 'svat_avatar', true);
    if (preg_match('/^u:(\d+-[a-f0-9]{8}\.webp)$/', $v, $m) && (int) $m[1] === $user_id) {
        wp_delete_file(svat_member_dir(SVATC_AVATAR_DIR) . '/' . $m[1]);
    }
}
add_action('delete_user', 'svatc_avatar_drop_file');

function svatc_chat_nocache(?WP_REST_Response $response = null): void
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
    do_action('litespeed_control_set_nocache', 'svatc chat');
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
    if ($response instanceof WP_REST_Response && str_starts_with((string) $request->get_route(), '/svatc/v1/chat')) {
        svatc_chat_nocache($response);
    }
    return $response;
}, 10, 3);

function svatc_chat_session(): void
{
    svatc_chat_nocache();
    if (!is_user_logged_in()) {
        wp_send_json(array('in' => false));
    }
    $u = wp_get_current_user();
    $back = wp_validate_redirect(svat_member_input('back', 'POST'), home_url('/'));
    wp_send_json(array(
        'in' => true,
        'id' => $u->ID,
        'name' => $u->display_name ?: $u->user_login,
        'nonce' => wp_create_nonce('wp_rest'),
        'mod' => svatc_chat_can_moderate(),
        'logout' => html_entity_decode(wp_logout_url($back)),
        'avatar' => (object) svatc_avatar($u->ID),
        'teams' => array_map(fn ($id, $n) => array('k' => 't:' . $id, 'a' => svatc_avatar_team_url((int) $id), 'n' => $n), array_keys(svatc_avatar_teams()), svatc_avatar_teams()),
        'emoji' => SVATC_AVATAR_EMOJI,
    ));
}
add_action('wp_ajax_svatc_chat_session', 'svatc_chat_session');
add_action('wp_ajax_nopriv_svatc_chat_session', 'svatc_chat_session');

function svatc_chat_config(): array
{
    return array(
        'chat' => esc_url_raw(rest_url('svatc/v1/chat')),
        'chatFeed' => svatc_chat_feed_url(),
        'ajax' => esc_url_raw(admin_url('admin-ajax.php')),
    );
}

function svatc_chat_box(string $room, string $back): string
{
    $label = svatc_chat_rooms()[$room] ?? '';
    if ($label === '') {
        return '';
    }
    wp_enqueue_script('m7-member');
    ob_start();
    ?>
        <aside class="m7-banter" aria-label="Chat trực tiếp" data-chat data-room="<?php echo esc_attr($room); ?>" data-back="<?php echo esc_url($back); ?>">
            <header class="m7-banter-frontline">
                <h2>Chat <span data-chat-sport><?php echo esc_html($label); ?></span></h2>
                <div class="m7-banter-homebase" data-chat-acct hidden>
                    <button type="button" class="m7-banter-oneself" data-chat-me aria-expanded="false" aria-controls="m7-banter-pickbox" title="Đổi ảnh đại diện"><b data-chat-name></b></button>
                    <a href="#" data-chat-logout>Thoát</a>
                </div>
            </header>
            <div class="m7-banter-pickbox" id="m7-banter-pickbox" data-chat-picker hidden>
                <div class="m7-banter-pickbox-frontline"><b>Ảnh đại diện của bạn</b><button type="button" data-chat-picker-close aria-label="Đóng">×</button></div>
                <label class="m7-banter-upload"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>Tải ảnh của bạn lên<input type="file" id="m7-talk-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" data-chat-upload></label>
                <p>hoặc chọn biểu tượng có sẵn:</p>
                <div class="m7-banter-variants" data-chat-picker-grid></div>
                <p class="m7-banter-pickbox-words" data-chat-picker-msg role="status"></p>
            </div>
            <ol class="m7-banter-feed" data-chat-log aria-live="polite" aria-label="Tin nhắn"></ol>
            <form class="m7-banter-inputs" data-chat-form>
                <label class="screen-reader-text" for="m7-talk-input">Tin nhắn</label>
                <input id="m7-talk-input" name="message" type="text" maxlength="<?php echo (int) SVATC_CHAT_MAX; ?>" autocomplete="off" placeholder="Đăng nhập để trò chuyện" disabled>
                <button type="submit" disabled aria-label="Gửi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 12 16-8-6 16-2-6z"/></svg></button>
            </form>
            <p class="m7-banter-outsider" data-chat-guest>
                <a href="<?php echo esc_url(wp_login_url($back)); ?>">Đăng nhập</a><?php if (get_option('users_can_register')) : ?> hoặc <a href="<?php echo esc_url(wp_registration_url()); ?>">đăng ký</a><?php endif; ?> để trò chuyện.
            </p>
        </aside>
    <?php
    return (string) ob_get_clean();
}

function svatc_chat_remove(int $id): bool
{
    global $wpdb;
    $room = (string) $wpdb->get_var($wpdb->prepare('SELECT room FROM ' . svatc_chat_table() . ' WHERE id = %d', $id));
    if ($room === '' || !$wpdb->delete(svatc_chat_table(), array('id' => $id), array('%d'))) {
        return false;
    }
    $gone = (array) (get_transient('svatc_chat_gone_' . md5($room)) ?: array());
    set_transient('svatc_chat_gone_' . md5($room), array_slice(array_merge($gone, array($id)), -100), HOUR_IN_SECONDS);
    svatc_chat_publish($room);
    return true;
}

add_action('rest_api_init', function () {
    $room = array('type' => 'string', 'required' => true, 'pattern' => '^[A-Za-z0-9_-]{1,40}$');

    register_rest_route('svatc/v1', '/chat', array(
        array(
            'methods' => 'GET',
            'permission_callback' => '__return_true',
            'args' => array('room' => $room, 'after' => array('type' => 'integer', 'default' => 0, 'minimum' => 0)),
            'callback' => function (WP_REST_Request $r) {
                global $wpdb;
                $t = svatc_chat_table();
                $after = (int) $r['after'];
                $rows = (array) ($after
                    ? $wpdb->get_results($wpdb->prepare("SELECT * FROM $t WHERE room = %s AND id > %d ORDER BY id ASC LIMIT 50", $r['room'], $after))
                    : array_reverse((array) $wpdb->get_results($wpdb->prepare("SELECT * FROM $t WHERE room = %s AND created_at >= %s ORDER BY id DESC LIMIT %d", $r['room'], gmdate('Y-m-d H:i:s', time() - SVATC_CHAT_KEEP), SVATC_CHAT_HISTORY))));
                if (!$after && svatc_chat_feed_url() !== '' && !is_file(svatc_chat_feed_dir() . '/' . $r['room'] . '.json') && isset(svatc_chat_rooms()[(string) $r['room']])) {
                    svatc_chat_publish((string) $r['room']);
                }
                return rest_ensure_response(array(
                    'm' => array_map('svatc_chat_row', $rows),
                    'a' => svatc_avatars($rows),
                    'd' => svatc_chat_gone((string) $r['room']),
                ));
            },
        ),
        array(
            'methods' => 'POST',
            'permission_callback' => fn () => is_user_logged_in() ?: new WP_Error('svatc_chat', 'Bạn cần đăng nhập để trò chuyện.', array('status' => 401)),
            'args' => array('room' => $room, 'message' => array('type' => 'string', 'required' => true)),
            'callback' => function (WP_REST_Request $r) {
                global $wpdb;
                $user = wp_get_current_user();
                $text = wp_check_invalid_utf8((string) $r['message']);
                $text = trim((string) preg_replace(array('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '/\s+/u'), array('', ' '), $text));
                if ($text === '') {
                    return new WP_Error('svatc_chat', 'Tin nhắn trống.', array('status' => 400));
                }
                if (mb_strlen($text) > SVATC_CHAT_MAX) {
                    return new WP_Error('svatc_chat', 'Tin nhắn tối đa ' . SVATC_CHAT_MAX . ' ký tự.', array('status' => 400));
                }
                $room = (string) $r['room'];
                if (!isset(svatc_chat_rooms()[$room])) {
                    return new WP_Error('svatc_chat', 'Phòng chat này đã đóng.', array('status' => 404));
                }
                $key = 'svatc_chat_wait_' . $user->ID;
                if (get_transient($key)) {
                    return new WP_Error('svatc_chat', 'Bạn gửi nhanh quá, đợi 2 giây rồi gửi tiếp nhé.', array('status' => 429));
                }
                set_transient($key, 1, 2);
                if (wp_check_comment_disallowed_list($user->display_name, $user->user_email, '', $text, svat_client_ip(), '')) {
                    return new WP_Error('svatc_chat', 'Tin nhắn chứa từ không được phép.', array('status' => 400));
                }
                $ok = $wpdb->insert(svatc_chat_table(), array(
                    'room' => $room,
                    'user_id' => $user->ID,
                    'display_name' => mb_substr($user->display_name ?: $user->user_login, 0, 250),
                    'message' => $text,
                    'created_at' => gmdate('Y-m-d H:i:s'),
                ), array('%s', '%d', '%s', '%s', '%s'));
                if (!$ok) {
                    return new WP_Error('svatc_chat', 'Không gửi được, vui lòng thử lại.', array('status' => 500));
                }
                $row = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . svatc_chat_table() . ' WHERE id = %d', $wpdb->insert_id));
                svatc_chat_publish($room);
                return rest_ensure_response(array('m' => svatc_chat_row($row), 'a' => svatc_avatars(array($row))));
            },
        ),
    ));

    register_rest_route('svatc/v1', '/chat/avatar', array(
        'methods' => 'POST',
        'permission_callback' => fn () => is_user_logged_in() ?: new WP_Error('svatc_chat', 'Bạn cần đăng nhập.', array('status' => 401)),
        'callback' => function (WP_REST_Request $r) {
            $uid = get_current_user_id();
            $key = 'svatc_avatar_wait_' . $uid;
            if (get_transient($key)) {
                return new WP_Error('svatc_avatar', 'Đổi ảnh chậm lại một chút nhé.', array('status' => 429));
            }
            set_transient($key, 1, 5);
            $files = $r->get_file_params();
            if (!empty($files['file'])) {
                $done = svatc_avatar_upload($uid, $files['file']);
                if (is_wp_error($done)) {
                    return $done;
                }
            } else {
                $pick = (string) $r['pick'];
                [$kind, $val] = array_pad(explode(':', $pick, 2), 2, '');
                $ok = $pick === '' || ($kind === 't' && isset(svatc_avatar_teams()[(int) $val])) || ($kind === 'e' && in_array($val, SVATC_AVATAR_EMOJI, true));
                if (!$ok) {
                    return new WP_Error('svatc_avatar', 'Lựa chọn không hợp lệ.', array('status' => 400));
                }
                svatc_avatar_drop_file($uid);
                $pick === '' ? delete_user_meta($uid, 'svat_avatar') : update_user_meta($uid, 'svat_avatar', $pick);
            }
            global $wpdb;
            foreach ((array) $wpdb->get_col($wpdb->prepare('SELECT DISTINCT room FROM ' . svatc_chat_table() . ' WHERE user_id = %d AND created_at >= %s', $uid, gmdate('Y-m-d H:i:s', time() - SVATC_CHAT_KEEP))) as $room) {
                svatc_chat_publish((string) $room);
            }
            return rest_ensure_response(array('avatar' => (object) svatc_avatar($uid)));
        },
    ));

    register_rest_route('svatc/v1', '/chat/(?P<id>\d+)', array(
        'methods' => 'DELETE',
        'permission_callback' => 'svatc_chat_can_moderate',
        'callback' => function (WP_REST_Request $r) {
            return rest_ensure_response(array('ok' => svatc_chat_remove((int) $r['id'])));
        },
    ));
});
