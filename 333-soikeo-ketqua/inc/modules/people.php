<?php
defined('ABSPATH') || exit;

if (!is_admin()) {
    return;
}

add_filter('skkq_admin_screens', fn ($screens) => $screens + array(
    'skkq-members' => array('label' => 'Thành viên', 'lead' => 'Đăng ký có mã xác thực gửi qua email, bình luận dưới bài và phòng chat.', 'icon' => 'groups', 'order' => 50, 'render' => 'skkq_members_screen'),
    'skkq-mail' => array('label' => 'Email', 'lead' => 'Thư xác thực thành viên và cách website gửi các thư còn lại.', 'icon' => 'email', 'order' => 60, 'render' => 'skkq_mail_screen'),
));

add_action('admin_init', function () {
    register_setting('skkq_member', SKKQ_MEMBER_OPTION, array(
        'type' => 'array',
        'default' => array(),
        'sanitize_callback' => fn ($in) => array_map(fn ($k) => empty($in[$k]) ? 0 : 1, array_combine(array_keys(SKKQ_MEMBER_DEFAULTS), array_keys(SKKQ_MEMBER_DEFAULTS))),
    ));
});

function skkq_otp_service(): array
{
    $known = get_transient('skkq_otp_service');
    if (is_array($known)) {
        return $known;
    }
    $res = wp_remote_post(SKKQ_AUTH_API . '/check', array('timeout' => 5, 'headers' => array('Content-Type' => 'application/json'), 'body' => '{}'));
    $data = is_wp_error($res) ? null : json_decode(wp_remote_retrieve_body($res), true);
    if (is_wp_error($res)) {
        $out = array(false, $res->get_error_message());
    } elseif (!is_array($data) || ($data['error'] ?? '') === 'server') {
        $out = array(false, is_array($data) ? trim('server: ' . ($data['detail'] ?? '')) : 'HTTP ' . wp_remote_retrieve_response_code($res));
    } else {
        $out = array(true, '');
    }
    set_transient('skkq_otp_service', $out, 5 * MINUTE_IN_SECONDS);
    return $out;
}

function skkq_member_checks(): array
{
    [$ok, $why] = skkq_otp_service();
    return array(
        array(skkq_member_on('register'), 'Đăng ký thành viên', skkq_member_on('register') ? 'Đang mở.' : 'Đang đóng: bật ở mục Thành viên.'),
        array($ok, 'Dịch vụ mã xác thực', $ok ? 'otp.1gom.dev hoạt động bình thường, thư gửi từ otp@1gom.dev.' : 'otp.1gom.dev đang lỗi (' . $why . '). Lỗi ở dịch vụ dùng chung, không phải ở website này.'),
    );
}
add_filter('skkq_admin_checks', fn ($rows) => array_merge($rows, skkq_member_checks()));

function skkq_member_numbers(): array
{
    global $wpdb;
    $wait = (int) wp_count_comments()->moderated;
    $chat = (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . skkqc_chat_table());
    return array(
        'Thành viên' => array((int) (count_users()['avail_roles']['subscriber'] ?? 0), admin_url('users.php?role=subscriber')),
        'Bình luận chờ duyệt' => array($wait, admin_url('edit-comments.php?comment_status=moderated')),
        'Tin chat trong 48 giờ' => array($chat, skkq_admin_url('skkq-members') . '#skkq-chat'),
    );
}
add_filter('skkq_admin_numbers', fn ($numbers) => $numbers + (current_user_can('manage_options') ? skkq_member_numbers() : array()));

skkq_admin_post('skkq_chat_delete', 'skkq-members', function () {
    $id = absint($_POST['id'] ?? 0);
    return skkqc_chat_remove($id) ? 'Đã xoá tin nhắn.' : new WP_Error('gone', 'Tin nhắn này không còn.');
});

function skkq_members_screen(): void
{
    global $wpdb;
    skkq_admin_card('Số liệu', '', skkq_admin_numbers(skkq_member_numbers()));

    $switches = array(
        'register' => array('Cho phép đăng ký', 'Tên đăng nhập 4 đến 24 ký tự, mật khẩu từ 8 ký tự có chữ và số, xác nhận bằng mã 6 số gửi tới email. Mỗi email một tài khoản.'),
        'comments' => array('Bình luận dưới bài viết', 'Áp dụng cho mọi bài, kể cả bài đã đăng từ trước.'),
        'members_only' => array('Chỉ thành viên được bình luận', 'Tắt thì khách chỉ cần nhập tên và email.'),
        'hold' => array('Duyệt bình luận đầu tiên của mỗi người', 'Từ bình luận thứ hai thì hiện ngay.'),
        'chat' => array('Phòng chat', skkqc_chat_rooms() ? 'Đang có ' . count(skkqc_chat_rooms()) . ' phòng: ' . implode(', ', skkqc_chat_rooms()) . '.' : 'Đang tắt, khung chat không hiện trên website.'),
    );
    $form = '';
    foreach ($switches as $key => [$label, $help]) {
        $form .= skkq_admin_switch(SKKQ_MEMBER_OPTION . '[' . $key . ']', skkq_member_on($key), $label, $help);
    }
    skkq_admin_card('Cài đặt', '', '<form method="post" action="options.php">' . skkq_admin_capture(fn () => settings_fields('skkq_member')) . $form . get_submit_button('Lưu thay đổi') . '</form>');
    skkq_admin_card('Xác thực email', 'Thành viên là người dùng WordPress bình thường (vai trò Người đăng ký), lưu trong cơ sở dữ liệu của website này.', skkq_admin_checks(skkq_member_checks()));

    $rows = '';
    foreach (get_users(array('role' => 'subscriber', 'orderby' => 'registered', 'order' => 'DESC', 'number' => 15)) as $u) {
        $rows .= '<tr><td class="skkq-console-who">' . get_avatar($u->ID, 28) . '<a href="' . esc_url(get_edit_user_link($u->ID)) . '">' . esc_html($u->display_name) . '</a></td><td>' . esc_html($u->user_email) . '</td><td>'
            . esc_html(get_date_from_gmt($u->user_registered, 'H:i d/m/Y')) . '</td><td>' . (int) get_comments(array('user_id' => $u->ID, 'count' => true)) . '</td></tr>';
    }
    skkq_admin_card('Thành viên mới nhất', '', '<table class="widefat striped"><thead><tr><th>Tên</th><th>Email</th><th>Tham gia</th><th>Bình luận</th></tr></thead><tbody>'
        . ($rows ?: '<tr><td colspan="4">Chưa có thành viên nào.</td></tr>') . '</tbody></table>');

    $rows = '';
    $rooms = skkqc_chat_rooms();
    foreach ((array) $wpdb->get_results('SELECT * FROM ' . skkqc_chat_table() . ' ORDER BY id DESC LIMIT 30') as $m) {
        $rows .= '<tr><td>' . esc_html(get_date_from_gmt($m->created_at, 'H:i d/m')) . '</td><td>' . esc_html($rooms[$m->room] ?? $m->room) . '</td><td><b>' . esc_html($m->display_name) . '</b></td><td>' . esc_html($m->message)
            . '</td><td><button class="button button-link-delete" name="id" value="' . (int) $m->id . '">Xoá</button></td></tr>';
    }
    skkq_admin_card('Tin nhắn mới nhất', 'Tin nhắn tự xoá sau 48 giờ. Từ bị cấm khai ở Cài đặt, Thảo luận, ô "Từ khoá bình luận không được phép".', skkq_admin_form('skkq_chat_delete', '<table class="widefat striped" id="skkq-chat"><thead><tr><th>Lúc</th><th>Phòng</th><th>Người gửi</th><th>Tin nhắn</th><th></th></tr></thead><tbody>'
        . ($rows ?: '<tr><td colspan="5">Chưa có tin nhắn nào.</td></tr>') . '</tbody></table>'));
}

skkq_admin_post('skkq_mail_save', 'skkq-mail', function () {
    if (skkq_mail_locked()) {
        return new WP_Error('locked', 'SMTP đang được đặt trong wp-config.php nên không sửa ở đây được.');
    }
    $in = wp_unslash($_POST);
    $host = (string) preg_replace('/[^a-z0-9.-]/', '', strtolower(trim(sanitize_text_field($in['host'] ?? ''))));
    update_option(SKKQ_MAIL_OPTION, array(
        'host' => $host,
        'port' => min(65535, max(1, (int) ($in['port'] ?? 587))),
        'secure' => in_array($in['secure'] ?? '', array('tls', 'ssl', 'none'), true) ? $in['secure'] : 'tls',
        'user' => trim(sanitize_text_field($in['user'] ?? '')),
        'pass' => ($in['pass'] ?? '') !== '' ? trim((string) $in['pass']) : ($host !== '' ? skkq_mail_cfg()['pass'] : ''),
        'from' => sanitize_email($in['from'] ?? ''),
        'from_name' => sanitize_text_field($in['from_name'] ?? ''),
    ), false);
    return 'Đã lưu cấu hình SMTP.';
});

skkq_admin_post('skkq_mail_test', 'skkq-mail', function () {
    $to = sanitize_email(wp_unslash($_POST['to'] ?? '')) ?: (string) get_option('admin_email');
    delete_option('skkq_mail_error');
    $ok = skkq_mail($to, 'Thử gửi email từ ' . skkq_mail_name(), 'Email hoạt động!', array('Nếu bạn đọc được thư này trong Hộp thư đến, website đã gửi mail được.', 'Thời điểm gửi: ' . esc_html(wp_date('H:i:s d/m/Y')) . '.'));
    return $ok
        ? 'Đã gửi thư thử tới ' . $to . '. Kiểm tra Hộp thư đến và mục Spam.'
        : new WP_Error('mail', 'Gửi thất bại: ' . (get_option('skkq_mail_error')['msg'] ?? 'không rõ lỗi'));
});

function skkq_mail_field(string $key, string $label, string $type, string $hint): string
{
    $value = $type === 'password' ? '' : (string) skkq_mail_cfg()[$key];
    return '<tr><th scope="row"><label for="skkq-m-' . $key . '">' . esc_html($label) . '</label></th><td><input id="skkq-m-' . $key . '" name="' . $key . '" type="' . $type . '" class="regular-text" value="' . esc_attr($value) . '"'
        . disabled(skkq_mail_locked(), true, false) . ' autocomplete="off">' . ($hint !== '' ? '<p class="description">' . esc_html($hint) . '</p>' : '') . '</td></tr>';
}

function skkq_mail_screen(): void
{
    $c = skkq_mail_cfg();
    $err = get_option('skkq_mail_error');
    $ok = (int) get_option('skkq_mail_ok');
    $failed = $err && $ok <= (int) $err['time'];
    $ip = skkq_client_ip();
    $via = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    skkq_admin_card('Thư xác thực thành viên', 'Do dịch vụ otp.1gom.dev gửi. Không cần cấu hình gì ở đây.', skkq_admin_checks(skkq_member_checks()));
    skkq_admin_card('Các thư còn lại', 'Thông báo quản trị, thư do plugin gửi.', skkq_admin_checks(array(
        array(null, 'Gửi bằng', skkq_mail_route()[1]),
        array(!$failed, 'Lần gửi gần nhất', $failed
            ? 'Lỗi lúc ' . wp_date('H:i d/m', (int) $err['time']) . ': ' . $err['msg']
            : ($ok ? 'Thành công lúc ' . wp_date('H:i d/m/Y', $ok) . '.' : 'Website chưa tự gửi thư nào.')),
        array(null, 'Địa chỉ của bạn', $ip . ($ip !== $via ? ' (qua proxy ' . $via . ')' : '') . '. Dùng để giới hạn đăng ký và chat theo người.'),
    )));

    $secure = '';
    foreach (array('tls' => 'TLS (cổng 587)', 'ssl' => 'SSL (cổng 465)', 'none' => 'Không mã hoá (cổng 25)') as $k => $v) {
        $secure .= '<option value="' . $k . '"' . selected($c['secure'], $k, false) . '>' . $v . '</option>';
    }
    $lock = disabled(skkq_mail_locked(), true, false);
    $lead = skkq_mail_plugin() !== '' ? 'Plugin ' . skkq_mail_plugin() . ' đang gửi mail nên các ô dưới đây không được dùng.'
        : (skkq_mail_locked() ? 'Đang được đặt trong wp-config.php (hằng SKKQ_SMTP_*).' : 'Không bắt buộc. Để trống ô Máy chủ thì website dùng hàm mail() của hosting.');
    skkq_admin_card('SMTP', $lead, skkq_admin_form('skkq_mail_save', '<table class="form-table" role="presentation">'
        . skkq_mail_field('host', 'Máy chủ', 'text', 'Ví dụ smtp.gmail.com, smtp.zoho.com, mail.ten-mien')
        . '<tr><th scope="row"><label for="skkq-m-port">Cổng và mã hoá</label></th><td><input id="skkq-m-port" name="port" type="number" min="1" max="65535" class="small-text" value="' . (int) $c['port'] . '"' . $lock . '> <select name="secure" aria-label="Mã hoá"' . $lock . '>' . $secure . '</select></td></tr>'
        . skkq_mail_field('user', 'Tài khoản', 'text', 'Thường là địa chỉ email.')
        . skkq_mail_field('pass', 'Mật khẩu', 'password', $c['pass'] !== '' ? 'Đã lưu. Để trống để giữ nguyên.' : 'Gmail cần mật khẩu ứng dụng 16 ký tự, tạo ở myaccount.google.com/apppasswords.')
        . skkq_mail_field('from', 'Email người gửi', 'email', 'Để trống thì dùng tài khoản SMTP. Phải là hộp thư hoặc bí danh của tài khoản đó.')
        . skkq_mail_field('from_name', 'Tên người gửi', 'text', 'Để trống thì dùng ' . skkq_mail_name() . '.')
        . '</table><button class="button button-primary"' . $lock . '>Lưu SMTP</button>'));

    skkq_admin_card('Gửi thư thử', 'Lưu SMTP trước rồi mới thử. Lỗi của máy chủ mail sẽ hiện ngay trên trang này.', skkq_admin_form('skkq_mail_test', '<div class="skkq-console-actions"><input type="email" name="to" class="regular-text" value="' . esc_attr(wp_get_current_user()->user_email) . '" aria-label="Gửi tới"><button class="button">Gửi thử</button></div>'));
}
