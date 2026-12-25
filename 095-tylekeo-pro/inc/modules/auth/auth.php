<?php

defined('ABSPATH') || exit;

if (!defined('TLP_AUTH_API')) {
    define('TLP_AUTH_API', 'https://otp.1gom.dev');
}

const TLP_AUTH_PATHS = array(
    'login' => 'dang-nhap',
    'register' => 'dang-ky',
    'code' => 'dang-nhap-email',
    'lost' => 'quen-mat-khau',
    'setpass' => 'dat-mat-khau',
);

function tlp_auth_text(string $key): string
{
    static $lang = null;
    $lang ??= (array) json_decode((string) file_get_contents(__DIR__ . '/lang-vi.json'), true);
    return (string) ($lang[$key] ?? $key);
}

function tlp_auth_url(string $view, array $args = array()): string
{
    return add_query_arg($args, home_url('/' . TLP_AUTH_PATHS[$view] . '/'));
}

function tlp_auth_input(string $key, string $method = 'POST'): string
{
    $src = $method === 'GET' ? $_GET : $_POST;
    return isset($src[$key]) && is_string($src[$key]) ? wp_unslash($src[$key]) : '';
}

function tlp_auth_proof(): string
{
    return sanitize_text_field(tlp_auth_input('otp_proof'));
}

function tlp_auth_verify(string $proof, string $purpose, string $email): array|WP_Error
{
    if ($proof === '') {
        return new WP_Error('tlp_auth_required', tlp_auth_text('otp_required'));
    }
    $invalid = new WP_Error('tlp_auth_invalid', tlp_auth_text('otp_invalid'));
    if (get_transient('tlp_auth_used_' . md5($proof))) {
        return $invalid;
    }
    $host = strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST));
    $res = wp_remote_post(TLP_AUTH_API . '/check', array(
        'timeout' => 5,
        'headers' => array('Content-Type' => 'application/json'),
        'body' => wp_json_encode(array('proof' => $proof, 'site' => preg_replace('/^www\./', '', $host), 'purpose' => $purpose)),
    ));
    if (is_wp_error($res)) {
        return new WP_Error('tlp_auth_unreachable', tlp_auth_text('unreachable'));
    }
    $data = json_decode(wp_remote_retrieve_body($res), true);
    if (empty($data['ok']) || empty($data['email']) || ($data['purpose'] ?? '') !== $purpose) {
        return $invalid;
    }
    if (strtolower(trim($email)) !== strtolower((string) $data['email'])) {
        return new WP_Error('tlp_auth_mismatch', tlp_auth_text('email_mismatch'));
    }
    return $data;
}

function tlp_auth_consume(string $proof, array $data): void
{
    set_transient('tlp_auth_used_' . md5($proof), 1, max(MINUTE_IN_SECONDS, (int) ($data['exp'] ?? 0) - time()));
}

function tlp_auth_redirect_to(): string
{
    $to = isset($_REQUEST['redirect_to']) && is_string($_REQUEST['redirect_to']) ? wp_unslash($_REQUEST['redirect_to']) : '';
    $to = $to === '' ? '' : wp_validate_redirect($to, '');
    $path = (string) wp_parse_url($to, PHP_URL_PATH);
    foreach (TLP_AUTH_PATHS as $own) {
        if (str_contains(trailingslashit($path), '/' . $own . '/')) {
            return home_url('/');
        }
    }
    return $to === '' ? home_url('/') : $to;
}

function tlp_auth_enter(WP_User $user, string $to, bool $remember = true): never
{
    wp_set_current_user($user->ID);
    wp_set_auth_cookie($user->ID, $remember, is_ssl());
    do_action('wp_login', $user->user_login, $user);
    wp_safe_redirect(apply_filters('login_redirect', $to, $to, $user));
    exit;
}

function tlp_auth_tries(string $who, int $add = 0): int
{
    $key = 'tlp_auth_try_' . md5($who . '|' . tlp_client_ip());
    $count = (int) get_transient($key) + $add;
    if ($add) {
        set_transient($key, $count, 15 * MINUTE_IN_SECONDS);
    }
    return $count;
}

function tlp_auth_posted(string $nonce, WP_Error $errors): bool
{
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '')) {
        return false;
    }
    if (!wp_verify_nonce(tlp_auth_input('tlp_auth_nonce'), $nonce)) {
        $errors->add('tlp_auth_nonce', tlp_auth_text('session_expired'));
        return false;
    }
    return true;
}

function tlp_auth_password_error(string $pass, string $again, string $login, string $email): string
{
    $low = strtolower($pass);
    if (strlen($pass) < 8) {
        return tlp_auth_text('password_short');
    }
    if (!preg_match('/\p{L}/u', $pass) || !preg_match('/\d/', $pass)) {
        return tlp_auth_text('password_mix');
    }
    if ($low === strtolower($login) || $low === strtolower($email) || $low === strtolower((string) strtok($email, '@'))) {
        return tlp_auth_text('password_same');
    }
    if (preg_match('/^(abc|qwe|asd|aa|password|matkhau|iloveyou)[a-z]*(123|1234|12345|123456|12345678|123456789)$/', $low) || count(array_unique(str_split($low))) < 4) {
        return tlp_auth_text('password_easy');
    }
    return $pass === $again ? '' : tlp_auth_text('password_mismatch');
}

function tlp_auth_login_error(string $login): string
{
    if (!preg_match('/^[a-z0-9](?:[a-z0-9]|[._](?=[a-z0-9])){3,23}$/i', $login)) {
        return tlp_auth_text('username_rule');
    }
    if (preg_match('/^(admin|administrator|root|system|mod|support|hotro|quantri|quantrivien|bientap|webmaster|' . preg_quote(TLP_STORE, '/') . ')[0-9._]*$/i', $login)) {
        return tlp_auth_text('username_reserved');
    }
    return username_exists($login) ? tlp_auth_text('username_taken') : '';
}

function tlp_auth_email_error(string $email): string
{
    if (!is_email($email)) {
        return tlp_auth_text('email_wrong');
    }
    return email_exists($email) ? tlp_auth_text('email_taken') : '';
}

function tlp_auth_register_check(string $login, string $email): WP_Error
{
    $errors = new WP_Error();
    if (!get_option('users_can_register')) {
        $errors->add('tlp_auth_closed', tlp_auth_text('registration_closed'));
        return $errors;
    }
    if (tlp_auth_tries('join') >= 30) {
        $errors->add('tlp_auth_locked', tlp_auth_text('too_many'));
        return $errors;
    }
    $found = array(
        'login' => tlp_auth_login_error($login),
        'email' => tlp_auth_email_error($email),
        'password' => tlp_auth_password_error(tlp_auth_input('tlp_auth_pass'), tlp_auth_input('tlp_auth_pass2'), $login, $email),
        'agree' => tlp_auth_input('tlp_auth_agree') === '1' ? '' : tlp_auth_text('agree_required'),
    );
    foreach (array_filter($found) as $code => $message) {
        $errors->add('tlp_auth_' . $code, $message);
    }
    return apply_filters('registration_errors', $errors, $login, $email);
}

function tlp_auth_reset_key(int $user_id): string
{
    $key = wp_generate_password(32, false);
    set_transient('tlp_auth_reset_' . $key, $user_id, 10 * MINUTE_IN_SECONDS);
    return $key;
}

function tlp_auth_state(string $view, array $extra = array()): array
{
    return $extra + array('view' => $view, 'errors' => new WP_Error(), 'notice' => '', 'email' => '', 'login' => '', 'proof' => '', 'to' => tlp_auth_redirect_to());
}

function tlp_auth_do_login(): array
{
    $state = tlp_auth_state('login', array('login' => sanitize_user(tlp_auth_input('log'))));
    if (tlp_auth_posted('tlp_auth_login', $state['errors'])) {
        $remember = tlp_auth_input('rememberme') !== '';
        $user = wp_signon(array('user_login' => tlp_auth_input('log'), 'user_password' => tlp_auth_input('pwd'), 'remember' => $remember), is_ssl());
        if (!is_wp_error($user)) {
            wp_safe_redirect(apply_filters('login_redirect', $state['to'], $state['to'], $user));
            exit;
        }
        $locked = $user->get_error_code() === 'tlp_auth_locked';
        $state['errors']->add('tlp_auth_login', $locked ? $user->get_error_message() : tlp_auth_text('login_failed'));
    }
    return $state;
}

function tlp_auth_do_register(): array
{
    $login = trim(tlp_auth_input('user_login'));
    $email = strtolower(sanitize_email(tlp_auth_input('user_email')));
    $state = tlp_auth_state('register', array('login' => $login, 'email' => $email));
    $precheck = tlp_auth_input('tlp_auth_precheck') !== '';
    if (tlp_auth_posted('tlp_auth_register', $state['errors'])) {
        $state['errors'] = tlp_auth_register_check($login, $email);
        tlp_auth_tries('join', 1);
    }
    if ($precheck) {
        wp_send_json(array('errors' => array_map('wp_strip_all_tags', $state['errors']->get_error_messages())));
    }
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || $state['errors']->has_errors()) {
        $state['proof'] = tlp_auth_proof();
        return $state;
    }
    $proof = tlp_auth_proof();
    $data = tlp_auth_verify($proof, 'register', $email);
    if (is_wp_error($data)) {
        return array('errors' => $data) + $state;
    }
    $id = wp_insert_user(array(
        'user_login' => $login,
        'user_email' => $email,
        'user_pass' => tlp_auth_input('tlp_auth_pass'),
        'display_name' => $login,
        'role' => get_option('default_role', 'subscriber'),
    ));
    if (is_wp_error($id)) {
        return array('errors' => $id, 'proof' => $proof) + $state;
    }
    tlp_auth_consume($proof, $data);
    do_action('register_new_user', $id);
    tlp_auth_enter(get_user_by('id', $id), $state['to']);
}

function tlp_auth_do_code(): array
{
    $state = tlp_auth_state('code', array('email' => sanitize_email(tlp_auth_input('code_email'))));
    if (tlp_auth_posted('tlp_auth_code', $state['errors'])) {
        $proof = tlp_auth_proof();
        $data = tlp_auth_verify($proof, 'login', $state['email']);
        if (is_wp_error($data)) {
            return array('errors' => $data) + $state;
        }
        tlp_auth_consume($proof, $data);
        $user = get_user_by('email', $data['email']);
        if ($user) {
            tlp_auth_enter($user, $state['to']);
        }
        $state['errors']->add('tlp_auth_unknown', tlp_auth_text('email_not_registered'));
    }
    return $state;
}

function tlp_auth_do_lost(): array
{
    $state = tlp_auth_state('lost', array('email' => sanitize_email(tlp_auth_input('lost_email'))));
    if (tlp_auth_input('het-han', 'GET') !== '') {
        $state['errors']->add('tlp_auth_expired', tlp_auth_text('link_expired'));
    }
    if (tlp_auth_posted('tlp_auth_lost', $state['errors'])) {
        $proof = tlp_auth_proof();
        $data = tlp_auth_verify($proof, 'reset', $state['email']);
        if (is_wp_error($data)) {
            return array('errors' => $data) + $state;
        }
        tlp_auth_consume($proof, $data);
        $user = get_user_by('email', $data['email']);
        if ($user) {
            wp_safe_redirect(tlp_auth_url('setpass', array('key' => tlp_auth_reset_key($user->ID))));
            exit;
        }
        $state['errors']->add('tlp_auth_unknown', tlp_auth_text('email_not_registered'));
    }
    return $state;
}

function tlp_auth_do_setpass(): array
{
    $key = (string) preg_replace('/[^A-Za-z0-9]/', '', tlp_auth_input('key') ?: tlp_auth_input('key', 'GET'));
    $user = get_user_by('id', $key === '' ? 0 : (int) get_transient('tlp_auth_reset_' . $key));
    if (!$user) {
        wp_safe_redirect(tlp_auth_url('lost', array('het-han' => 1)));
        exit;
    }
    $state = tlp_auth_state('setpass', array('login' => $user->user_login, 'key' => $key));
    if (tlp_auth_posted('tlp_auth_setpass', $state['errors'])) {
        $pass = tlp_auth_input('pass1');
        $error = tlp_auth_password_error($pass, tlp_auth_input('pass2'), $user->user_login, $user->user_email);
        if ($error === '') {
            delete_transient('tlp_auth_reset_' . $key);
            reset_password($user, $pass);
            WP_Session_Tokens::get_instance($user->ID)->destroy_all();
            tlp_auth_enter(get_user_by('id', $user->ID), home_url('/'));
        }
        $state['errors']->add('tlp_auth_password', $error);
    }
    return $state;
}

function tlp_auth_route(string $view): never
{
    defined('DONOTCACHEPAGE') || define('DONOTCACHEPAGE', true);
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: same-origin');
    $popup = tlp_auth_input('khung', 'GET') !== '';
    if (is_user_logged_in() && $view !== 'setpass') {
        if ($popup) {
            status_header(204);
            exit;
        }
        wp_safe_redirect(tlp_auth_redirect_to());
        exit;
    }
    $state = match ($view) {
        'login' => tlp_auth_do_login(),
        'register' => tlp_auth_do_register(),
        'code' => tlp_auth_do_code(),
        'lost' => tlp_auth_do_lost(),
        'setpass' => tlp_auth_do_setpass(),
    };
    if ($popup) {
        header('Content-Type: text/html; charset=UTF-8');
        echo tlp_auth_card('popup', $state);
        exit;
    }
    tlp_auth_page($state);
    exit;
}

add_action('init', function () {
    remove_action('register_new_user', 'wp_send_new_user_notifications');
    remove_action('after_password_reset', 'wp_password_change_notification');
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return;
    }
    $path = trim((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/');
    $base = trim((string) wp_parse_url(home_url(), PHP_URL_PATH), '/');
    if ($base !== '' && str_starts_with($path . '/', $base . '/')) {
        $path = trim(substr($path, strlen($base)), '/');
    }
    $view = array_search($path, TLP_AUTH_PATHS, true);
    if ($view !== false) {
        tlp_auth_route($view);
    }
}, 20);

add_filter('authenticate', function ($user, $login) {
    $locked = $login !== '' && (tlp_auth_tries('login:' . strtolower((string) $login)) >= 5 || tlp_auth_tries('login') >= 20);
    return $locked ? new WP_Error('tlp_auth_locked', tlp_auth_text('too_many')) : $user;
}, 99, 2);

add_action('wp_login_failed', function ($login, $error) {
    if ($error->get_error_code() !== 'tlp_auth_locked') {
        tlp_auth_tries('login:' . strtolower((string) $login), 1);
        tlp_auth_tries('login', 1);
    }
}, 10, 2);

add_action('wp_login', function ($login, $user) {
    setcookie('tlp_auth_in', '1', time() + 2 * MINUTE_IN_SECONDS, '/');
    foreach (array($login, $user->user_email) as $who) {
        delete_transient('tlp_auth_try_' . md5('login:' . strtolower($who) . '|' . tlp_client_ip()));
    }
}, 10, 2);

add_filter('xmlrpc_enabled', '__return_false');

add_filter('login_url', fn ($url, $to = '') => tlp_auth_url('login', $to !== '' ? array('redirect_to' => rawurlencode($to)) : array()), 20, 2);
add_filter('register_url', fn () => tlp_auth_url('register'), 20);
add_filter('lostpassword_url', fn () => tlp_auth_url('lost'), 20);

add_action('login_init', function () {
    $action = sanitize_key(tlp_auth_input('action', 'GET') ?: tlp_auth_input('action')) ?: 'login';
    if (isset($_REQUEST['interim-login'])) {
        return;
    }
    if ($action === 'rp' || $action === 'resetpass') {
        $user = check_password_reset_key(tlp_auth_input('key', 'GET'), tlp_auth_input('login', 'GET'));
        wp_safe_redirect(is_wp_error($user) ? tlp_auth_url('lost', array('het-han' => 1)) : tlp_auth_url('setpass', array('key' => tlp_auth_reset_key($user->ID))));
        exit;
    }
    $views = array('lostpassword' => 'lost', 'retrievepassword' => 'lost', 'register' => 'register');
    if ('GET' === ($_SERVER['REQUEST_METHOD'] ?? 'GET')) {
        $views['login'] = 'login';
    }
    if (isset($views[$action])) {
        $to = tlp_auth_input('redirect_to', 'GET');
        wp_safe_redirect(tlp_auth_url($views[$action], $to !== '' ? array('redirect_to' => rawurlencode($to)) : array()));
        exit;
    }
});

add_action('wp_enqueue_scripts', function () {
    if (!is_user_logged_in()) {
        wp_enqueue_script('tlp-gate', tlp_member_asset('js/auth.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    }
});

add_action('wp_footer', function () {
    if (!is_user_logged_in()) {
        echo '<div data-tlp-auth-host data-css="' . esc_url(tlp_member_asset('css/auth.css')) . '" data-login="' . esc_url(tlp_auth_url('login')) . '" hidden></div>' . "\n";
    }
}, 50);
