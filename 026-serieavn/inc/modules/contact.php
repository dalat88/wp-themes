<?php
defined('ABSPATH') || exit;

function s265_contact_say(string $kind): string
{
    return array(
        'ok' => 'Đã gửi. Chúng tôi sẽ trả lời qua email bạn để lại.',
        'bad' => 'Chưa gửi được: cần email đúng định dạng và lời nhắn từ 10 ký tự.',
        'wait' => 'Bạn vừa gửi một tin. Vui lòng đợi vài phút rồi thử lại.',
        'fail' => 'Máy chủ chưa gửi được thư. Vui lòng thử lại sau.',
    )[$kind] ?? '';
}

function s265_contact_form(): string
{
    $said = isset($_GET['gui']) && is_string($_GET['gui']) ? s265_contact_say(sanitize_key($_GET['gui'])) : '';
    return ($said !== '' ? '<p class="s265-inputs-said" role="status">' . esc_html($said) . '</p>' : '')
        . '<form class="s265-inputs" method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="s265_contact">' . wp_nonce_field('s265_contact', 's265_key', true, false)
        . '<p class="s265-inputs-trap" aria-hidden="true"><label>Để trống ô này <input type="text" name="site" tabindex="-1" autocomplete="off"></label></p>'
        . '<p><label for="s265-moniker">Tên của bạn</label><input id="s265-moniker" type="text" name="name" maxlength="80" autocomplete="name"></p>'
        . '<p><label for="s265-mail">Email để nhận trả lời</label><input id="s265-mail" type="email" name="mail" maxlength="120" autocomplete="email" required></p>'
        . '<p><label for="s265-script">Lời nhắn</label><textarea id="s265-script" name="text" rows="6" minlength="10" maxlength="3000" required></textarea></p>'
        . '<p><button type="submit" class="s265-button">Gửi lời nhắn</button></p></form>';
}

function s265_contact_send(): void
{
    $back = wp_get_referer() ?: home_url('/');
    $done = fn (string $kind) => wp_safe_redirect(add_query_arg('gui', $kind, remove_query_arg('gui', $back))) && exit;
    if (!wp_verify_nonce(sanitize_text_field(wp_unslash((string) ($_POST['s265_key'] ?? ''))), 's265_contact')) {
        $done('fail');
    }
    $mail = sanitize_email(wp_unslash((string) ($_POST['mail'] ?? '')));
    $text = sanitize_textarea_field(wp_unslash((string) ($_POST['text'] ?? '')));
    if (!empty($_POST['site'])) {
        $done('ok');
    }
    if (!is_email($mail) || mb_strlen($text) < 10) {
        $done('bad');
    }
    $key = 's265_contact_' . substr(wp_hash((string) ($_SERVER['REMOTE_ADDR'] ?? '')), 0, 16);
    if (get_transient($key)) {
        $done('wait');
    }
    set_transient($key, 1, 5 * MINUTE_IN_SECONDS);
    $name = sanitize_text_field(wp_unslash((string) ($_POST['name'] ?? '')));
    $sent = wp_mail(get_option('admin_email'), '[' . wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES) . '] Lời nhắn từ trang liên hệ', "Tên: $name\nEmail: $mail\n\n" . mb_substr($text, 0, 3000), array('Reply-To: ' . $mail));
    $done($sent ? 'ok' : 'fail');
}
add_action('admin_post_s265_contact', 's265_contact_send');
add_action('admin_post_nopriv_s265_contact', 's265_contact_send');
