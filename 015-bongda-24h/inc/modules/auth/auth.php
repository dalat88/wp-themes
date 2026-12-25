<?php

defined('ABSPATH') || exit;

if (!defined('BDHH_AUTH_API')) {
    define('BDHH_AUTH_API', 'https://otp.1gom.dev');
}

const BDHH_AUTH_PATHS = array(
    'login' => 'dang-nhap',
    'register' => 'dang-ky',
    'code' => 'dang-nhap-email',
    'lost' => 'quen-mat-khau',
    'setpass' => 'dat-mat-khau',
);

function bdhh_auth_text(string $key): string
{
    static $lang = null;
    $lang ??= (array) json_decode((string) file_get_contents(__DIR__ . '/lang-vi.json'), true);
    return (string) ($lang[$key] ?? $key);
}

function bdhh_auth_url(string $view, array $args = array()): string
{
    return add_query_arg($args, home_url('/' . BDHH_AUTH_PATHS[$view] . '/'));
}

function bdhh_auth_input(string $key, string $method = 'POST'): string
{
    $src = $method === 'GET' ? $_GET : $_POST;
    return isset($src[$key]) && is_string($src[$key]) ? wp_unslash($src[$key]) : '';
}

function bdhh_auth_proof(): string
{
    return sanitize_text_field(bdhh_auth_input('otp_proof'));
}

function bdhh_auth_verify(string $proof, string $purpose, string $email): array|WP_Error
{
    if ($proof === '') {
        return new WP_Error('bdhh_auth_required', bdhh_auth_text('otp_required'));
    }
    $invalid = new WP_Error('bdhh_auth_invalid', bdhh_auth_text('otp_invalid'));
    if (get_transient('bdhh_auth_used_' . md5($proof))) {
        return $invalid;
    }
    $host = strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST));
    $res = wp_remote_post(BDHH_AUTH_API . '/check', array(
        'timeout' => 5,
        'headers' => array('Content-Type' => 'application/json'),
        'body' => wp_json_encode(array('proof' => $proof, 'site' => preg_replace('/^www\./', '', $host), 'purpose' => $purpose)),
    ));
    if (is_wp_error($res)) {
        return new WP_Error('bdhh_auth_unreachable', bdhh_auth_text('unreachable'));
    }
    $data = json_decode(wp_remote_retrieve_body($res), true);
    if (empty($data['ok']) || empty($data['email']) || ($data['purpose'] ?? '') !== $purpose) {
        return $invalid;
    }
    if (strtolower(trim($email)) !== strtolower((string) $data['email'])) {
        return new WP_Error('bdhh_auth_mismatch', bdhh_auth_text('email_mismatch'));
    }
    return $data;
}

function bdhh_auth_consume(string $proof, array $data): void
{
    set_transient('bdhh_auth_used_' . md5($proof), 1, max(MINUTE_IN_SECONDS, (int) ($data['exp'] ?? 0) - time()));
}

function bdhh_auth_redirect_to(): string
{
    $to = isset($_REQUEST['redirect_to']) && is_string($_REQUEST['redirect_to']) ? wp_unslash($_REQUEST['redirect_to']) : '';
    $to = $to === '' ? '' : wp_validate_redirect($to, '');
    $path = (string) wp_parse_url($to, PHP_URL_PATH);
    foreach (BDHH_AUTH_PATHS as $own) {
        if (str_contains(trailingslashit($path), '/' . $own . '/')) {
            return home_url('/');
        }
    }
    return $to === '' ? home_url('/') : $to;
}

function bdhh_auth_enter(WP_User $user, string $to, bool $remember = true): never
{
    wp_set_current_user($user->ID);
    wp_set_auth_cookie($user->ID, $remember, is_ssl());
    do_action('wp_login', $user->user_login, $user);
    wp_safe_redirect(apply_filters('login_redirect', $to, $to, $user));
    exit;
}

function bdhh_auth_tries(string $who, int $add = 0): int
{
    $key = 'bdhh_auth_try_' . md5($who . '|' . bdhh_client_ip());
    $count = (int) get_transient($key) + $add;
    if ($add) {
        set_transient($key, $count, 15 * MINUTE_IN_SECONDS);
    }
    return $count;
}

function bdhh_auth_posted(string $nonce, WP_Error $errors): bool
{
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '')) {
        return false;
    }
    if (!wp_verify_nonce(bdhh_auth_input('bdhh_auth_nonce'), $nonce)) {
        $errors->add('bdhh_auth_nonce', bdhh_auth_text('session_expired'));
        return false;
    }
    return true;
}

function bdhh_auth_password_error(string $pass, string $again, string $login, string $email): string
{
    $low = strtolower($pass);
    if (strlen($pass) < 8) {
        return bdhh_auth_text('password_short');
    }
    if (!preg_match('/\p{L}/u', $pass) || !preg_match('/\d/', $pass)) {
        return bdhh_auth_text('password_mix');
    }
    if ($low === strtolower($login) || $low === strtolower($email) || $low === strtolower((string) strtok($email, '@'))) {
        return bdhh_auth_text('password_same');
    }
    if (preg_match('/^(abc|qwe|asd|aa|password|matkhau|iloveyou)[a-z]*(123|1234|12345|123456|12345678|123456789)$/', $low) || count(array_unique(str_split($low))) < 4) {
        return bdhh_auth_text('password_easy');
    }
    return $pass === $again ? '' : bdhh_auth_text('password_mismatch');
}

function bdhh_auth_login_error(string $login): string
{
    if (!preg_match('/^[a-z0-9](?:[a-z0-9]|[._](?=[a-z0-9])){3,23}$/i', $login)) {
        return bdhh_auth_text('username_rule');
    }
    if (preg_match('/^(admin|administrator|root|system|mod|support|hotro|quantri|quantrivien|bientap|webmaster|' . preg_quote(BDHH_STORE, '/') . ')[0-9._]*$/i', $login)) {
        return bdhh_auth_text('username_reserved');
    }
    return username_exists($login) ? bdhh_auth_text('username_taken') : '';
}

function bdhh_auth_email_error(string $email): string
{
    if (!is_email($email)) {
        return bdhh_auth_text('email_wrong');
    }
    return email_exists($email) ? bdhh_auth_text('email_taken') : '';
}

function bdhh_auth_register_check(string $login, string $email): WP_Error
{
    $errors = new WP_Error();
    if (!get_option('users_can_register')) {
        $errors->add('bdhh_auth_closed', bdhh_auth_text('registration_closed'));
        return $errors;
    }
    if (bdhh_auth_tries('join') >= 30) {
        $errors->add('bdhh_auth_locked', bdhh_auth_text('too_many'));
        return $errors;
    }
    $found = array(
        'login' => bdhh_auth_login_error($login),
        'email' => bdhh_auth_email_error($email),
        'password' => bdhh_auth_password_error(bdhh_auth_input('bdhh_auth_pass'), bdhh_auth_input('bdhh_auth_pass2'), $login, $email),
        'agree' => bdhh_auth_input('bdhh_auth_agree') === '1' ? '' : bdhh_auth_text('agree_required'),
    );
    foreach (array_filter($found) as $code => $message) {
        $errors->add('bdhh_auth_' . $code, $message);
    }
    return apply_filters('registration_errors', $errors, $login, $email);
}

function bdhh_auth_reset_key(int $user_id): string
{
    $key = wp_generate_password(32, false);
    set_transient('bdhh_auth_reset_' . $key, $user_id, 10 * MINUTE_IN_SECONDS);
    return $key;
}

function bdhh_auth_state(string $view, array $extra = array()): array
{
    return $extra + array('view' => $view, 'errors' => new WP_Error(), 'notice' => '', 'email' => '', 'login' => '', 'proof' => '', 'to' => bdhh_auth_redirect_to());
}

function bdhh_auth_do_login(): array
{
    $state = bdhh_auth_state('login', array('login' => sanitize_user(bdhh_auth_input('log'))));
    if (bdhh_auth_posted('bdhh_auth_login', $state['errors'])) {
        $remember = bdhh_auth_input('rememberme') !== '';
        $user = wp_signon(array('user_login' => bdhh_auth_input('log'), 'user_password' => bdhh_auth_input('pwd'), 'remember' => $remember), is_ssl());
        if (!is_wp_error($user)) {
            wp_safe_redirect(apply_filters('login_redirect', $state['to'], $state['to'], $user));
            exit;
        }
        $locked = $user->get_error_code() === 'bdhh_auth_locked';
        $state['errors']->add('bdhh_auth_login', $locked ? $user->get_error_message() : bdhh_auth_text('login_failed'));
    }
    return $state;
}

function bdhh_auth_do_register(): array
{
    $login = trim(bdhh_auth_input('user_login'));
    $email = strtolower(sanitize_email(bdhh_auth_input('user_email')));
    $state = bdhh_auth_state('register', array('login' => $login, 'email' => $email));
    $precheck = bdhh_auth_input('bdhh_auth_precheck') !== '';
    if (bdhh_auth_posted('bdhh_auth_register', $state['errors'])) {
        $state['errors'] = bdhh_auth_register_check($login, $email);
        bdhh_auth_tries('join', 1);
    }
    if ($precheck) {
        wp_send_json(array('errors' => array_map('wp_strip_all_tags', $state['errors']->get_error_messages())));
    }
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || $state['errors']->has_errors()) {
        $state['proof'] = bdhh_auth_proof();
        return $state;
    }
    $proof = bdhh_auth_proof();
    $data = bdhh_auth_verify($proof, 'register', $email);
    if (is_wp_error($data)) {
        return array('errors' => $data) + $state;
    }
    $id = wp_insert_user(array(
        'user_login' => $login,
        'user_email' => $email,
        'user_pass' => bdhh_auth_input('bdhh_auth_pass'),
        'display_name' => $login,
        'role' => get_option('default_role', 'subscriber'),
    ));
    if (is_wp_error($id)) {
        return array('errors' => $id, 'proof' => $proof) + $state;
    }
    bdhh_auth_consume($proof, $data);
    do_action('register_new_user', $id);
    bdhh_auth_enter(get_user_by('id', $id), $state['to']);
}

function bdhh_auth_do_code(): array
{
    $state = bdhh_auth_state('code', array('email' => sanitize_email(bdhh_auth_input('code_email'))));
    if (bdhh_auth_posted('bdhh_auth_code', $state['errors'])) {
        $proof = bdhh_auth_proof();
        $data = bdhh_auth_verify($proof, 'login', $state['email']);
        if (is_wp_error($data)) {
            return array('errors' => $data) + $state;
        }
        bdhh_auth_consume($proof, $data);
        $user = get_user_by('email', $data['email']);
        if ($user) {
            bdhh_auth_enter($user, $state['to']);
        }
        $state['errors']->add('bdhh_auth_unknown', bdhh_auth_text('email_not_registered'));
    }
    return $state;
}

function bdhh_auth_do_lost(): array
{
    $state = bdhh_auth_state('lost', array('email' => sanitize_email(bdhh_auth_input('lost_email'))));
    if (bdhh_auth_input('het-han', 'GET') !== '') {
        $state['errors']->add('bdhh_auth_expired', bdhh_auth_text('link_expired'));
    }
    if (bdhh_auth_posted('bdhh_auth_lost', $state['errors'])) {
        $proof = bdhh_auth_proof();
        $data = bdhh_auth_verify($proof, 'reset', $state['email']);
        if (is_wp_error($data)) {
            return array('errors' => $data) + $state;
        }
        bdhh_auth_consume($proof, $data);
        $user = get_user_by('email', $data['email']);
        if ($user) {
            wp_safe_redirect(bdhh_auth_url('setpass', array('key' => bdhh_auth_reset_key($user->ID))));
            exit;
        }
        $state['errors']->add('bdhh_auth_unknown', bdhh_auth_text('email_not_registered'));
    }
    return $state;
}

function bdhh_auth_do_setpass(): array
{
    $key = (string) preg_replace('/[^A-Za-z0-9]/', '', bdhh_auth_input('key') ?: bdhh_auth_input('key', 'GET'));
    $user = get_user_by('id', $key === '' ? 0 : (int) get_transient('bdhh_auth_reset_' . $key));
    if (!$user) {
        wp_safe_redirect(bdhh_auth_url('lost', array('het-han' => 1)));
        exit;
    }
    $state = bdhh_auth_state('setpass', array('login' => $user->user_login, 'key' => $key));
    if (bdhh_auth_posted('bdhh_auth_setpass', $state['errors'])) {
        $pass = bdhh_auth_input('pass1');
        $error = bdhh_auth_password_error($pass, bdhh_auth_input('pass2'), $user->user_login, $user->user_email);
        if ($error === '') {
            delete_transient('bdhh_auth_reset_' . $key);
            reset_password($user, $pass);
            WP_Session_Tokens::get_instance($user->ID)->destroy_all();
            bdhh_auth_enter(get_user_by('id', $user->ID), home_url('/'));
        }
        $state['errors']->add('bdhh_auth_password', $error);
    }
    return $state;
}

function bdhh_auth_route(string $view): never
{
    defined('DONOTCACHEPAGE') || define('DONOTCACHEPAGE', true);
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: same-origin');
    $popup = bdhh_auth_input('khung', 'GET') !== '';
    if (is_user_logged_in() && $view !== 'setpass') {
        if ($popup) {
            status_header(204);
            exit;
        }
        wp_safe_redirect(bdhh_auth_redirect_to());
        exit;
    }
    $state = match ($view) {
        'login' => bdhh_auth_do_login(),
        'register' => bdhh_auth_do_register(),
        'code' => bdhh_auth_do_code(),
        'lost' => bdhh_auth_do_lost(),
        'setpass' => bdhh_auth_do_setpass(),
    };
    if ($popup) {
        header('Content-Type: text/html; charset=UTF-8');
        echo bdhh_auth_card('popup', $state);
        exit;
    }
    bdhh_auth_page($state);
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
    $view = array_search($path, BDHH_AUTH_PATHS, true);
    if ($view !== false) {
        bdhh_auth_route($view);
    }
}, 20);

add_filter('authenticate', function ($user, $login) {
    $locked = $login !== '' && (bdhh_auth_tries('login:' . strtolower((string) $login)) >= 5 || bdhh_auth_tries('login') >= 20);
    return $locked ? new WP_Error('bdhh_auth_locked', bdhh_auth_text('too_many')) : $user;
}, 99, 2);

add_action('wp_login_failed', function ($login, $error) {
    if ($error->get_error_code() !== 'bdhh_auth_locked') {
        bdhh_auth_tries('login:' . strtolower((string) $login), 1);
        bdhh_auth_tries('login', 1);
    }
}, 10, 2);

add_action('wp_login', function ($login, $user) {
    setcookie('bdhh_auth_in', '1', time() + 2 * MINUTE_IN_SECONDS, '/');
    foreach (array($login, $user->user_email) as $who) {
        delete_transient('bdhh_auth_try_' . md5('login:' . strtolower($who) . '|' . bdhh_client_ip()));
    }
}, 10, 2);

add_filter('xmlrpc_enabled', '__return_false');

add_filter('login_url', fn ($url, $to = '') => bdhh_auth_url('login', $to !== '' ? array('redirect_to' => rawurlencode($to)) : array()), 20, 2);
add_filter('register_url', fn () => bdhh_auth_url('register'), 20);
add_filter('lostpassword_url', fn () => bdhh_auth_url('lost'), 20);

add_action('login_init', function () {
    $action = sanitize_key(bdhh_auth_input('action', 'GET') ?: bdhh_auth_input('action')) ?: 'login';
    if (isset($_REQUEST['interim-login'])) {
        return;
    }
    if ($action === 'rp' || $action === 'resetpass') {
        $user = check_password_reset_key(bdhh_auth_input('key', 'GET'), bdhh_auth_input('login', 'GET'));
        wp_safe_redirect(is_wp_error($user) ? bdhh_auth_url('lost', array('het-han' => 1)) : bdhh_auth_url('setpass', array('key' => bdhh_auth_reset_key($user->ID))));
        exit;
    }
    $views = array('lostpassword' => 'lost', 'retrievepassword' => 'lost', 'register' => 'register');
    if ('GET' === ($_SERVER['REQUEST_METHOD'] ?? 'GET')) {
        $views['login'] = 'login';
    }
    if (isset($views[$action])) {
        $to = bdhh_auth_input('redirect_to', 'GET');
        wp_safe_redirect(bdhh_auth_url($views[$action], $to !== '' ? array('redirect_to' => rawurlencode($to)) : array()));
        exit;
    }
});

add_action('wp_enqueue_scripts', function () {
    if (!is_user_logged_in()) {
        wp_enqueue_script('bdhh-turnstile', bdhh_member_asset('js/auth.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    }
});

add_action('wp_footer', function () {
    if (!is_user_logged_in()) {
        echo '<div data-bdhh-auth-host data-css="' . esc_url(bdhh_member_asset('css/auth.css')) . '" data-login="' . esc_url(bdhh_auth_url('login')) . '" hidden></div>' . "\n";
    }
}, 50);
