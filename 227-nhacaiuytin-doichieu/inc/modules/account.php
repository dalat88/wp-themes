<?php
defined('ABSPATH') || exit;

add_filter('login_headerurl', fn () => home_url('/'));
add_filter('login_headertext', fn () => get_bloginfo('name'));
add_action('login_enqueue_scripts', function () {
    wp_enqueue_style('utdc-login', utdc_member_asset('css/login.css'), array('login'), null);
    $color = fn (string $key) => sanitize_hex_color(utdc_member_look($key)) ?: '#1e1e1e';
    wp_add_inline_style('utdc-login', ':root { --utdc-login-brand: ' . $color('brand') . '; --utdc-login-accent: ' . $color('accent') . '; --utdc-login-header: ' . $color('header')
        . '; --utdc-login-logo: url("' . esc_url(wp_get_attachment_image_url((int) get_theme_mod('custom_logo'), 'full') ?: utdc_member_asset(utdc_member_look('logo_file'))) . '"); }');
});

add_filter('login_redirect', function ($to, $requested, $user) {
    if ($user instanceof WP_User && !$user->has_cap('edit_posts') && (!$requested || str_contains((string) $requested, '/wp-admin'))) {
        return home_url('/');
    }
    return $to;
}, 10, 3);

add_filter('show_admin_bar', fn ($show) => $show && current_user_can('edit_posts'));

function utdcc_account_url(): string
{
    return home_url('/tai-khoan/');
}

add_action('admin_init', function () {
    global $pagenow;
    if (wp_doing_ajax() || $pagenow === 'admin-post.php' || !is_user_logged_in() || current_user_can('edit_posts')) {
        return;
    }
    wp_safe_redirect(utdcc_account_url());
    exit;
}, 1);

add_filter('pre_get_avatar_data', function ($args, $id_or_email) {
    $user = $id_or_email instanceof WP_User ? $id_or_email
        : (is_numeric($id_or_email) ? get_user_by('id', (int) $id_or_email)
        : ($id_or_email instanceof WP_Comment ? get_user_by('id', (int) $id_or_email->user_id)
        : (is_string($id_or_email) ? get_user_by('email', $id_or_email) : null)));
    $name = $user ? ($user->display_name ?: $user->user_login) : (string) ($id_or_email->comment_author ?? '?');
    $av = $user ? utdcc_avatar((int) $user->ID) : array();
    if (!empty($av['a'])) {
        $args['url'] = $av['a'];
    } else {
        $glyph = !empty($av['e']) ? $av['e'] : mb_strtoupper(mb_substr(trim($name) ?: '?', 0, 1));
        $hue = abs(crc32($name)) % 360;
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="' . (!empty($av['e']) ? '#eef3f0' : 'hsl(' . $hue . ',55%,42%)') . '"/>'
            . '<text x="32" y="42" text-anchor="middle" font-family="Arial,sans-serif" font-size="' . (!empty($av['e']) ? 34 : 28) . '" font-weight="700" fill="#fff">' . esc_html($glyph) . '</text></svg>';
        $args['url'] = 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
    }
    $args['found_avatar'] = true;
    return $args;
}, 10, 2);

add_filter('get_avatar', function ($html, $id_or_email, $size, $default, $alt, $args) {
    $url = (string) ($args['url'] ?? '');
    if (!str_starts_with($url, 'data:image/svg+xml')) {
        return $html;
    }
    $class = array('avatar', 'avatar-' . (int) $size, 'photo');
    if (!empty($args['class'])) {
        $class = array_merge($class, (array) (is_array($args['class']) ? $args['class'] : explode(' ', (string) $args['class'])));
    }
    return sprintf(
        '<img alt="%s" src="%s" class="%s" width="%d" height="%d" decoding="async"%s>',
        esc_attr((string) $alt),
        esc_attr($url),
        esc_attr(implode(' ', $class)),
        (int) ($args['width'] ?? $size),
        (int) ($args['height'] ?? $size),
        empty($args['extra_attr']) ? '' : ' ' . $args['extra_attr']
    );
}, 10, 6);

function utdcc_account_state(): array
{
    static $state = null;
    if ($state !== null) {
        return $state;
    }
    if (!is_user_logged_in()) {
        wp_safe_redirect(wp_login_url(utdcc_account_url()));
        exit;
    }
    nocache_headers();
    utdcc_chat_nocache();
    $user = wp_get_current_user();
    $notice = array();
    $action = utdc_member_input('utdcc_account', 'POST');
    if ('POST' === ($_SERVER['REQUEST_METHOD'] ?? '') && $action !== '') {
        $notice = wp_verify_nonce(utdc_member_input('_wpnonce', 'POST'), 'utdcc_account')
            ? utdcc_account_save($user, $action)
            : array('err', 'Phiên làm việc đã hết hạn, vui lòng thử lại.');
        clean_user_cache($user->ID);
        $user = get_user_by('id', $user->ID);
    }
    $tab = $action === 'password' || utdc_member_input('tab') === 'security' ? 'security' : 'profile';
    return $state = array('user' => $user, 'notice' => $notice, 'tab' => $tab);
}

function utdcc_account_save(WP_User $user, string $action): array
{
    if ($action === 'name') {
        $name = trim(sanitize_text_field(utdc_member_input('display_name', 'POST')));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 40) {
            return array('err', 'Tên hiển thị cần từ 2 đến 40 ký tự.');
        }
        wp_update_user(array('ID' => $user->ID, 'display_name' => $name, 'nickname' => $name));
        return array('ok', 'Đã lưu tên hiển thị.');
    }
    if ($action !== 'password') {
        return array();
    }
    $new = utdc_member_input('pass_new', 'POST');
    if (!wp_check_password(utdc_member_input('pass_old', 'POST'), $user->user_pass, $user->ID)) {
        return array('err', 'Mật khẩu hiện tại chưa đúng.');
    }
    $error = utdc_auth_password_error($new, utdc_member_input('pass_again', 'POST'), $user->user_login, $user->user_email);
    if ($error !== '') {
        return array('err', $error);
    }
    wp_set_password($new, $user->ID);
    wp_set_auth_cookie($user->ID, true);
    return array('ok', 'Đã đổi mật khẩu.');
}

const UTDC_CF_RANGES = array(
    '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18', '108.162.192.0/18',
    '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
    '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22', '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32',
    '2405:b500::/32', '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
);

function utdc_ip_in(string $ip, string $cidr): bool
{
    [$net, $bits] = explode('/', $cidr);
    $a = @inet_pton($ip);
    $b = @inet_pton($net);
    if ($a === false || $b === false || strlen($a) !== strlen($b)) {
        return false;
    }
    $bytes = intdiv((int) $bits, 8);
    $rest = (int) $bits % 8;
    return substr($a, 0, $bytes) === substr($b, 0, $bytes)
        && ($rest === 0 || ((ord($a[$bytes]) ^ ord($b[$bytes])) & (0xff << (8 - $rest)) & 0xff) === 0);
}

function utdc_proxy(): string
{
    static $kind = null;
    if ($kind === null) {
        $remote = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
        $kind = '';
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            foreach (UTDC_CF_RANGES as $r) {
                if (utdc_ip_in($remote, $r)) {
                    $kind = 'cf';
                    break;
                }
            }
        }
        if ($kind === '' && $remote !== '' && !filter_var($remote, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            $kind = 'local';
        }
    }
    return $kind;
}

function utdc_client_ip(): string
{
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    $proxy = utdc_proxy();
    if ($proxy === 'cf') {
        $ip = (string) $_SERVER['HTTP_CF_CONNECTING_IP'];
    } elseif ($proxy === 'local') {
        $fwd = (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['HTTP_X_REAL_IP'] ?? '');
        foreach (array_reverse(array_map('trim', explode(',', $fwd))) as $cand) {
            if (filter_var($cand, FILTER_VALIDATE_IP)) {
                $ip = $cand;
                if (filter_var($cand, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    break;
                }
            }
        }
    }
    return (string) apply_filters('utdc_client_ip', filter_var($ip, FILTER_VALIDATE_IP) ? $ip : (string) ($_SERVER['REMOTE_ADDR'] ?? ''));
}

if (!is_ssl() && utdc_proxy() !== '' && (
    strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
    || str_contains((string) ($_SERVER['HTTP_CF_VISITOR'] ?? ''), 'https')
)) {
    $_SERVER['HTTPS'] = 'on';
}
