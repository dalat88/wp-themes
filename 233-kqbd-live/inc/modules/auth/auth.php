<?php

defined('ABSPATH') || exit;

if (!defined('KQL_AUTH_API')) {
    define('KQL_AUTH_API', 'https://otp.1gom.dev');
}

const KQL_AUTH_PATHS = array(
    'login' => 'dang-nhap',
    'register' => 'dang-ky',
    'code' => 'dang-nhap-email',
    'lost' => 'quen-mat-khau',
    'setpass' => 'dat-mat-khau',
);

function kql_auth_text(string $key): string
{
    static $lang = null;
    $lang ??= (array) json_decode((string) file_get_contents(__DIR__ . '/lang-vi.json'), true);
    return (string) ($lang[$key] ?? $key);
}

function kql_auth_url(string $view, array $args = array()): string
{
    return add_query_arg($args, home_url('/' . KQL_AUTH_PATHS[$view] . '/'));
}

function kql_auth_input(string $key, string $method = 'POST'): string
{
    $src = $method === 'GET' ? $_GET : $_POST;
    return isset($src[$key]) && is_string($src[$key]) ? wp_unslash($src[$key]) : '';
}

function kql_auth_proof(): string
{
    return sanitize_text_field(kql_auth_input('otp_proof'));
}

function kql_auth_verify(string $proof, string $purpose, string $email): array|WP_Error
{
    if ($proof === '') {
        return new WP_Error('kql_auth_required', kql_auth_text('otp_required'));
    }
    $invalid = new WP_Error('kql_auth_invalid', kql_auth_text('otp_invalid'));
    if (get_transient('kql_auth_used_' . md5($proof))) {
        return $invalid;
    }
    $host = strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST));
    $res = wp_remote_post(KQL_AUTH_API . '/check', array(
        'timeout' => 5,
        'headers' => array('Content-Type' => 'application/json'),
        'body' => wp_json_encode(array('proof' => $proof, 'site' => preg_replace('/^www\./', '', $host), 'purpose' => $purpose)),
    ));
    if (is_wp_error($res)) {
        return new WP_Error('kql_auth_unreachable', kql_auth_text('unreachable'));
    }
    $data = json_decode(wp_remote_retrieve_body($res), true);
    if (empty($data['ok']) || empty($data['email']) || ($data['purpose'] ?? '') !== $purpose) {
        return $invalid;
    }
    if (strtolower(trim($email)) !== strtolower((string) $data['email'])) {
        return new WP_Error('kql_auth_mismatch', kql_auth_text('email_mismatch'));
    }
    return $data;
}

function kql_auth_consume(string $proof, array $data): void
{
    set_transient('kql_auth_used_' . md5($proof), 1, max(MINUTE_IN_SECONDS, (int) ($data['exp'] ?? 0) - time()));
}

function kql_auth_redirect_to(): string
{
    $to = isset($_REQUEST['redirect_to']) && is_string($_REQUEST['redirect_to']) ? wp_unslash($_REQUEST['redirect_to']) : '';
    $to = $to === '' ? '' : wp_validate_redirect($to, '');
    $path = (string) wp_parse_url($to, PHP_URL_PATH);
    foreach (KQL_AUTH_PATHS as $own) {
        if (str_contains(trailingslashit($path), '/' . $own . '/')) {
            return home_url('/');
        }
    }
    return $to === '' ? home_url('/') : $to;
}

function kql_auth_enter(WP_User $user, string $to, bool $remember = true): never
{
    wp_set_current_user($user->ID);
    wp_set_auth_cookie($user->ID, $remember, is_ssl());
    do_action('wp_login', $user->user_login, $user);
    wp_safe_redirect(apply_filters('login_redirect', $to, $to, $user));
    exit;
}

function kql_auth_tries(string $who, int $add = 0): int
{
    $key = 'kql_auth_try_' . md5($who . '|' . kql_client_ip());
    $count = (int) get_transient($key) + $add;
    if ($add) {
        set_transient($key, $count, 15 * MINUTE_IN_SECONDS);
    }
    return $count;
}

function kql_auth_posted(string $nonce, WP_Error $errors): bool
{
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '')) {
        return false;
    }
    if (!wp_verify_nonce(kql_auth_input('kql_auth_nonce'), $nonce)) {
        $errors->add('kql_auth_nonce', kql_auth_text('session_expired'));
        return false;
    }
    return true;
}

function kql_auth_password_error(string $pass, string $again, string $login, string $email): string
{
    $low = strtolower($pass);
    if (strlen($pass) < 8) {
        return kql_auth_text('password_short');
    }
    if (!preg_match('/\p{L}/u', $pass) || !preg_match('/\d/', $pass)) {
        return kql_auth_text('password_mix');
    }
    if ($low === strtolower($login) || $low === strtolower($email) || $low === strtolower((string) strtok($email, '@'))) {
        return kql_auth_text('password_same');
    }
    if (preg_match('/^(abc|qwe|asd|aa|password|matkhau|iloveyou)[a-z]*(123|1234|12345|123456|12345678|123456789)$/', $low) || count(array_unique(str_split($low))) < 4) {
        return kql_auth_text('password_easy');
    }
    return $pass === $again ? '' : kql_auth_text('password_mismatch');
}

function kql_auth_login_error(string $login): string
{
    if (!preg_match('/^[a-z0-9](?:[a-z0-9]|[._](?=[a-z0-9])){3,23}$/i', $login)) {
        return kql_auth_text('username_rule');
    }
    if (preg_match('/^(admin|administrator|root|system|mod|support|hotro|quantri|quantrivien|bientap|webmaster|' . preg_quote(KQL_STORE, '/') . ')[0-9._]*$/i', $login)) {
        return kql_auth_text('username_reserved');
    }
    return username_exists($login) ? kql_auth_text('username_taken') : '';
}

function kql_auth_email_error(string $email): string
{
    if (!is_email($email)) {
        return kql_auth_text('email_wrong');
    }
    return email_exists($email) ? kql_auth_text('email_taken') : '';
}

function kql_auth_register_check(string $login, string $email): WP_Error
{
    $errors = new WP_Error();
    if (!get_option('users_can_register')) {
        $errors->add('kql_auth_closed', kql_auth_text('registration_closed'));
        return $errors;
    }
    if (kql_auth_tries('join') >= 30) {
        $errors->add('kql_auth_locked', kql_auth_text('too_many'));
        return $errors;
    }
    $found = array(
        'login' => kql_auth_login_error($login),
        'email' => kql_auth_email_error($email),
        'password' => kql_auth_password_error(kql_auth_input('kql_auth_pass'), kql_auth_input('kql_auth_pass2'), $login, $email),
        'agree' => kql_auth_input('kql_auth_agree') === '1' ? '' : kql_auth_text('agree_required'),
    );
    foreach (array_filter($found) as $code => $message) {
        $errors->add('kql_auth_' . $code, $message);
    }
    return apply_filters('registration_errors', $errors, $login, $email);
}

function kql_auth_reset_key(int $user_id): string
{
    $key = wp_generate_password(32, false);
    set_transient('kql_auth_reset_' . $key, $user_id, 10 * MINUTE_IN_SECONDS);
    return $key;
}

function kql_auth_state(string $view, array $extra = array()): array
{
    return $extra + array('view' => $view, 'errors' => new WP_Error(), 'notice' => '', 'email' => '', 'login' => '', 'proof' => '', 'to' => kql_auth_redirect_to());
}

function kql_auth_do_login(): array
{
    $state = kql_auth_state('login', array('login' => sanitize_user(kql_auth_input('log'))));
    if (kql_auth_posted('kql_auth_login', $state['errors'])) {
        $remember = kql_auth_input('rememberme') !== '';
        $user = wp_signon(array('user_login' => kql_auth_input('log'), 'user_password' => kql_auth_input('pwd'), 'remember' => $remember), is_ssl());
        if (!is_wp_error($user)) {
            wp_safe_redirect(apply_filters('login_redirect', $state['to'], $state['to'], $user));
            exit;
        }
        $locked = $user->get_error_code() === 'kql_auth_locked';
        $state['errors']->add('kql_auth_login', $locked ? $user->get_error_message() : kql_auth_text('login_failed'));
    }
    return $state;
}

function kql_auth_do_register(): array
{
    $login = trim(kql_auth_input('user_login'));
    $email = strtolower(sanitize_email(kql_auth_input('user_email')));
    $state = kql_auth_state('register', array('login' => $login, 'email' => $email));
    $precheck = kql_auth_input('kql_auth_precheck') !== '';
    if (kql_auth_posted('kql_auth_register', $state['errors'])) {
        $state['errors'] = kql_auth_register_check($login, $email);
        kql_auth_tries('join', 1);
    }
    if ($precheck) {
        wp_send_json(array('errors' => array_map('wp_strip_all_tags', $state['errors']->get_error_messages())));
    }
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || $state['errors']->has_errors()) {
        $state['proof'] = kql_auth_proof();
        return $state;
    }
    $proof = kql_auth_proof();
    $data = kql_auth_verify($proof, 'register', $email);
    if (is_wp_error($data)) {
        return array('errors' => $data) + $state;
    }
    $id = wp_insert_user(array(
        'user_login' => $login,
        'user_email' => $email,
        'user_pass' => kql_auth_input('kql_auth_pass'),
        'display_name' => $login,
        'role' => get_option('default_role', 'subscriber'),
    ));
    if (is_wp_error($id)) {
        return array('errors' => $id, 'proof' => $proof) + $state;
    }
    kql_auth_consume($proof, $data);
    do_action('register_new_user', $id);
    kql_auth_enter(get_user_by('id', $id), $state['to']);
}

function kql_auth_do_code(): array
{
    $state = kql_auth_state('code', array('email' => sanitize_email(kql_auth_input('code_email'))));
    if (kql_auth_posted('kql_auth_code', $state['errors'])) {
        $proof = kql_auth_proof();
        $data = kql_auth_verify($proof, 'login', $state['email']);
        if (is_wp_error($data)) {
            return array('errors' => $data) + $state;
        }
        kql_auth_consume($proof, $data);
        $user = get_user_by('email', $data['email']);
        if ($user) {
            kql_auth_enter($user, $state['to']);
        }
        $state['errors']->add('kql_auth_unknown', kql_auth_text('email_not_registered'));
    }
    return $state;
}

function kql_auth_do_lost(): array
{
    $state = kql_auth_state('lost', array('email' => sanitize_email(kql_auth_input('lost_email'))));
    if (kql_auth_input('het-han', 'GET') !== '') {
        $state['errors']->add('kql_auth_expired', kql_auth_text('link_expired'));
    }
    if (kql_auth_posted('kql_auth_lost', $state['errors'])) {
        $proof = kql_auth_proof();
        $data = kql_auth_verify($proof, 'reset', $state['email']);
        if (is_wp_error($data)) {
            return array('errors' => $data) + $state;
        }
        kql_auth_consume($proof, $data);
        $user = get_user_by('email', $data['email']);
        if ($user) {
            wp_safe_redirect(kql_auth_url('setpass', array('key' => kql_auth_reset_key($user->ID))));
            exit;
        }
        $state['errors']->add('kql_auth_unknown', kql_auth_text('email_not_registered'));
    }
    return $state;
}

function kql_auth_do_setpass(): array
{
    $key = (string) preg_replace('/[^A-Za-z0-9]/', '', kql_auth_input('key') ?: kql_auth_input('key', 'GET'));
    $user = get_user_by('id', $key === '' ? 0 : (int) get_transient('kql_auth_reset_' . $key));
    if (!$user) {
        wp_safe_redirect(kql_auth_url('lost', array('het-han' => 1)));
        exit;
    }
    $state = kql_auth_state('setpass', array('login' => $user->user_login, 'key' => $key));
    if (kql_auth_posted('kql_auth_setpass', $state['errors'])) {
        $pass = kql_auth_input('pass1');
        $error = kql_auth_password_error($pass, kql_auth_input('pass2'), $user->user_login, $user->user_email);
        if ($error === '') {
            delete_transient('kql_auth_reset_' . $key);
            reset_password($user, $pass);
            WP_Session_Tokens::get_instance($user->ID)->destroy_all();
            kql_auth_enter(get_user_by('id', $user->ID), home_url('/'));
        }
        $state['errors']->add('kql_auth_password', $error);
    }
    return $state;
}

function kql_auth_route(string $view): never
{
    defined('DONOTCACHEPAGE') || define('DONOTCACHEPAGE', true);
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: same-origin');
    $popup = kql_auth_input('khung', 'GET') !== '';
    if (is_user_logged_in() && $view !== 'setpass') {
        if ($popup) {
            status_header(204);
            exit;
        }
        wp_safe_redirect(kql_auth_redirect_to());
        exit;
    }
    $state = match ($view) {
        'login' => kql_auth_do_login(),
        'register' => kql_auth_do_register(),
        'code' => kql_auth_do_code(),
        'lost' => kql_auth_do_lost(),
        'setpass' => kql_auth_do_setpass(),
    };
    if ($popup) {
        header('Content-Type: text/html; charset=UTF-8');
        echo kql_auth_card('popup', $state);
        exit;
    }
    kql_auth_page($state);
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
    $view = array_search($path, KQL_AUTH_PATHS, true);
    if ($view !== false) {
        kql_auth_route($view);
    }
}, 20);

add_filter('authenticate', function ($user, $login) {
    $locked = $login !== '' && (kql_auth_tries('login:' . strtolower((string) $login)) >= 5 || kql_auth_tries('login') >= 20);
    return $locked ? new WP_Error('kql_auth_locked', kql_auth_text('too_many')) : $user;
}, 99, 2);

add_action('wp_login_failed', function ($login, $error) {
    if ($error->get_error_code() !== 'kql_auth_locked') {
        kql_auth_tries('login:' . strtolower((string) $login), 1);
        kql_auth_tries('login', 1);
    }
}, 10, 2);

add_action('wp_login', function ($login, $user) {
    setcookie('kql_auth_in', '1', time() + 2 * MINUTE_IN_SECONDS, '/');
    foreach (array($login, $user->user_email) as $who) {
        delete_transient('kql_auth_try_' . md5('login:' . strtolower($who) . '|' . kql_client_ip()));
    }
}, 10, 2);

add_filter('xmlrpc_enabled', '__return_false');

add_filter('login_url', fn ($url, $to = '') => kql_auth_url('login', $to !== '' ? array('redirect_to' => rawurlencode($to)) : array()), 20, 2);
add_filter('register_url', fn () => kql_auth_url('register'), 20);
add_filter('lostpassword_url', fn () => kql_auth_url('lost'), 20);

add_action('login_init', function () {
    $action = sanitize_key(kql_auth_input('action', 'GET') ?: kql_auth_input('action')) ?: 'login';
    if (isset($_REQUEST['interim-login'])) {
        return;
    }
    if ($action === 'rp' || $action === 'resetpass') {
        $user = check_password_reset_key(kql_auth_input('key', 'GET'), kql_auth_input('login', 'GET'));
        wp_safe_redirect(is_wp_error($user) ? kql_auth_url('lost', array('het-han' => 1)) : kql_auth_url('setpass', array('key' => kql_auth_reset_key($user->ID))));
        exit;
    }
    $views = array('lostpassword' => 'lost', 'retrievepassword' => 'lost', 'register' => 'register');
    if ('GET' === ($_SERVER['REQUEST_METHOD'] ?? 'GET')) {
        $views['login'] = 'login';
    }
    if (isset($views[$action])) {
        $to = kql_auth_input('redirect_to', 'GET');
        wp_safe_redirect(kql_auth_url($views[$action], $to !== '' ? array('redirect_to' => rawurlencode($to)) : array()));
        exit;
    }
});

add_action('wp_enqueue_scripts', function () {
    if (!is_user_logged_in()) {
        wp_enqueue_script('kql-vestibule', kql_member_asset('js/auth.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    }
});

add_action('wp_footer', function () {
    if (!is_user_logged_in()) {
        echo '<div data-kql-auth-host data-css="' . esc_url(kql_member_asset('css/auth.css')) . '" data-login="' . esc_url(kql_auth_url('login')) . '" hidden></div>' . "\n";
    }
}, 50);
