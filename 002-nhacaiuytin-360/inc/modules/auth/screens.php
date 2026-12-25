<?php

defined('ABSPATH') || exit;

function utts_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'utts-turnstile-' . str_replace(array('utts_auth_', '_'), array('', '-'), $name);
    return '<div class="utts-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(utts_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="utts-turnstile-eye" type="button" data-utts-auth-eye aria-label="' . esc_attr(utts_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(utts_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="utts-turnstile-hint">' . esc_html(utts_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function utts_auth_passwords(string $first, string $second): string
{
    return utts_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . utts_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function utts_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(utts_auth_url($view)) . '" data-utts-auth-go="' . esc_attr($view) . '">' . esc_html(utts_auth_text($label)) . '</a>';
}

function utts_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="utts-turnstile-foot">' . esc_html(utts_auth_text($text)) . ' ' . utts_auth_go($view, $label) . '</p>';
}

function utts_auth_other(string $view, string $label): string
{
    return '<p class="utts-turnstile-or"><span>' . esc_html(utts_auth_text('or')) . '</span></p>' . utts_auth_go($view, $label, 'utts-turnstile-ghost');
}

function utts_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(utts_auth_text($label)) . '</a>';
        }
    }
    return '<label class="utts-turnstile-agree"><input type="checkbox" name="utts_auth_agree" value="1" required><span>' . esc_html(utts_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(utts_auth_text('and')) . ' ', $links) . '</span></label>';
}

function utts_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="utts-turnstile-form" method="post" action="' . esc_url(utts_auth_url($view)) . '"' . ($otp !== '' ? ' data-utts-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="utts_auth_nonce" value="' . esc_attr(wp_create_nonce('utts_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="utts-turnstile-btn" type="submit">' . esc_html(utts_auth_text($button)) . '</button></form>';
}

function utts_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="utts-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="utts-turnstile-panel" data-utts-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="utts-turnstile-title">' . esc_html(utts_auth_text($view . '_title')) . '</h1>'
        . '<p class="utts-turnstile-lead">' . esc_html(utts_auth_text($view . '_lead')) . '</p>'
        . '<div data-utts-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function utts_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return utts_auth_panel('setpass', $state, utts_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . utts_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => utts_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-utts-auth-email');
    $login = utts_auth_form('login', $state, utts_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . utts_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="utts-turnstile-row"><label class="utts-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(utts_auth_text('remember')) . '</span></label>' . utts_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . utts_auth_other('code', 'code_title')
        . utts_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? utts_auth_form('register', $state, utts_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . utts_auth_passwords('utts_auth_pass', 'utts_auth_pass2') . utts_auth_agree(), 'register_button', 'register')
        : '<p class="utts-turnstile-alert">' . esc_html(utts_auth_text('registration_closed')) . '</p>';
    $code = '<form class="utts-turnstile-form" data-utts-auth-code novalidate>'
        . '<p class="utts-turnstile-sent">' . esc_html(utts_auth_text('otp_to')) . ' <b data-utts-auth-to></b></p>'
        . '<input class="utts-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(utts_auth_text('otp_label')) . '">'
        . '<p class="utts-turnstile-note" data-utts-auth-note role="status"></p>'
        . '<button class="utts-turnstile-btn" type="submit">' . esc_html(utts_auth_text('otp_button')) . '</button>'
        . '<p class="utts-turnstile-row"><button class="utts-turnstile-text" type="button" data-utts-auth-back>' . esc_html(utts_auth_text('otp_back')) . '</button>'
        . '<button class="utts-turnstile-text" type="button" data-utts-auth-resend>' . esc_html(utts_auth_text('resend')) . '</button></p></form>';
    return utts_auth_panel('login', $state, $login)
        . utts_auth_panel('register', $state, $register . utts_auth_foot('have_account', 'login', 'login_now'))
        . utts_auth_panel('code', $state, utts_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . utts_auth_other('login', 'with_password') . utts_auth_foot('no_account', 'register', 'register_now'))
        . utts_auth_panel('lost', $state, utts_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . utts_auth_foot('remembered', 'login', 'login_now'))
        . utts_auth_panel('otp', $state, $code);
}

function utts_auth_brand(): string
{
    $brand = utts_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="utts-turnstile-brand">' . $brand . '</div>';
}

function utts_auth_close(string $mode): string
{
    return '<a class="utts-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-utts-auth-close' : '') . ' aria-label="' . esc_attr(utts_auth_text('close')) . '">&times;</a>';
}

function utts_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = utts_auth_text($key);
    }
    $colors = '--utts-auth-c:' . utts_member_look('brand') . ';--utts-auth-h:' . utts_member_look('header') . ';--utts-auth-a:' . utts_member_look('accent');
    return '<div class="utts-turnstile utts-turnstile-mode-' . esc_attr($mode) . '" data-utts-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(UTTS_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-utts-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="utts-turnstile-shade"' . ($mode === 'popup' ? ' data-utts-auth-close' : '') . '></div>'
        . utts_auth_frame($mode, utts_auth_panels($state))
        . '</div>';
}

function utts_auth_page(array $state): void
{
    if (utts_pretty_enabled()) {
        ob_start('utts_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(utts_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php utts_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(UTTS_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(utts_member_asset('css/auth.css')); ?>">
</head>
<body class="utts-turnstile-page">
<?php echo utts_auth_card('page', $state); ?>
<script src="<?php echo esc_url(utts_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
