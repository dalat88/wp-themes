<?php

defined('ABSPATH') || exit;

function utng_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'utng-gateway-' . str_replace(array('utng_auth_', '_'), array('', '-'), $name);
    return '<div class="utng-gateway-field"><label for="' . esc_attr($id) . '">' . esc_html(utng_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="utng-gateway-eye" type="button" data-utng-auth-eye aria-label="' . esc_attr(utng_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(utng_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="utng-gateway-hint">' . esc_html(utng_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function utng_auth_passwords(string $first, string $second): string
{
    return utng_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . utng_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function utng_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(utng_auth_url($view)) . '" data-utng-auth-go="' . esc_attr($view) . '">' . esc_html(utng_auth_text($label)) . '</a>';
}

function utng_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="utng-gateway-foot">' . esc_html(utng_auth_text($text)) . ' ' . utng_auth_go($view, $label) . '</p>';
}

function utng_auth_other(string $view, string $label): string
{
    return '<p class="utng-gateway-or"><span>' . esc_html(utng_auth_text('or')) . '</span></p>' . utng_auth_go($view, $label, 'utng-gateway-ghost');
}

function utng_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(utng_auth_text($label)) . '</a>';
        }
    }
    return '<label class="utng-gateway-agree"><input type="checkbox" name="utng_auth_agree" value="1" required><span>' . esc_html(utng_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(utng_auth_text('and')) . ' ', $links) . '</span></label>';
}

function utng_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="utng-gateway-form" method="post" action="' . esc_url(utng_auth_url($view)) . '"' . ($otp !== '' ? ' data-utng-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="utng_auth_nonce" value="' . esc_attr(wp_create_nonce('utng_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="utng-gateway-btn" type="submit">' . esc_html(utng_auth_text($button)) . '</button></form>';
}

function utng_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="utng-gateway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="utng-gateway-panel" data-utng-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="utng-gateway-title">' . esc_html(utng_auth_text($view . '_title')) . '</h1>'
        . '<p class="utng-gateway-lead">' . esc_html(utng_auth_text($view . '_lead')) . '</p>'
        . '<div data-utng-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function utng_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return utng_auth_panel('setpass', $state, utng_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . utng_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => utng_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-utng-auth-email');
    $login = utng_auth_form('login', $state, utng_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . utng_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="utng-gateway-row"><label class="utng-gateway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(utng_auth_text('remember')) . '</span></label>' . utng_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . utng_auth_other('code', 'code_title')
        . utng_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? utng_auth_form('register', $state, utng_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . utng_auth_passwords('utng_auth_pass', 'utng_auth_pass2') . utng_auth_agree(), 'register_button', 'register')
        : '<p class="utng-gateway-alert">' . esc_html(utng_auth_text('registration_closed')) . '</p>';
    $code = '<form class="utng-gateway-form" data-utng-auth-code novalidate>'
        . '<p class="utng-gateway-sent">' . esc_html(utng_auth_text('otp_to')) . ' <b data-utng-auth-to></b></p>'
        . '<input class="utng-gateway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(utng_auth_text('otp_label')) . '">'
        . '<p class="utng-gateway-note" data-utng-auth-note role="status"></p>'
        . '<button class="utng-gateway-btn" type="submit">' . esc_html(utng_auth_text('otp_button')) . '</button>'
        . '<p class="utng-gateway-row"><button class="utng-gateway-text" type="button" data-utng-auth-back>' . esc_html(utng_auth_text('otp_back')) . '</button>'
        . '<button class="utng-gateway-text" type="button" data-utng-auth-resend>' . esc_html(utng_auth_text('resend')) . '</button></p></form>';
    return utng_auth_panel('login', $state, $login)
        . utng_auth_panel('register', $state, $register . utng_auth_foot('have_account', 'login', 'login_now'))
        . utng_auth_panel('code', $state, utng_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . utng_auth_other('login', 'with_password') . utng_auth_foot('no_account', 'register', 'register_now'))
        . utng_auth_panel('lost', $state, utng_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . utng_auth_foot('remembered', 'login', 'login_now'))
        . utng_auth_panel('otp', $state, $code);
}

function utng_auth_brand(): string
{
    $brand = utng_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="utng-gateway-brand">' . $brand . '</div>';
}

function utng_auth_close(string $mode): string
{
    return '<a class="utng-gateway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-utng-auth-close' : '') . ' aria-label="' . esc_attr(utng_auth_text('close')) . '">&times;</a>';
}

function utng_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = utng_auth_text($key);
    }
    $colors = '--utng-auth-c:' . utng_member_look('brand') . ';--utng-auth-h:' . utng_member_look('header') . ';--utng-auth-a:' . utng_member_look('accent');
    return '<div class="utng-gateway utng-gateway-mode-' . esc_attr($mode) . '" data-utng-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(UTNG_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-utng-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="utng-gateway-shade"' . ($mode === 'popup' ? ' data-utng-auth-close' : '') . '></div>'
        . utng_auth_frame($mode, utng_auth_panels($state))
        . '</div>';
}

function utng_auth_page(array $state): void
{
    if (utng_pretty_enabled()) {
        ob_start('utng_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(utng_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php utng_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(UTNG_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(utng_member_asset('css/auth.css')); ?>">
</head>
<body class="utng-gateway-page">
<?php echo utng_auth_card('page', $state); ?>
<script src="<?php echo esc_url(utng_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
