<?php

defined('ABSPATH') || exit;

function knbd_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knbd-signdesk-' . str_replace(array('knbd_auth_', '_'), array('', '-'), $name);
    return '<div class="knbd-signdesk-field"><label for="' . esc_attr($id) . '">' . esc_html(knbd_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knbd-signdesk-eye" type="button" data-knbd-auth-eye aria-label="' . esc_attr(knbd_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knbd_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knbd-signdesk-hint">' . esc_html(knbd_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knbd_auth_passwords(string $first, string $second): string
{
    return knbd_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knbd_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knbd_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knbd_auth_url($view)) . '" data-knbd-auth-go="' . esc_attr($view) . '">' . esc_html(knbd_auth_text($label)) . '</a>';
}

function knbd_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knbd-signdesk-foot">' . esc_html(knbd_auth_text($text)) . ' ' . knbd_auth_go($view, $label) . '</p>';
}

function knbd_auth_other(string $view, string $label): string
{
    return '<p class="knbd-signdesk-or"><span>' . esc_html(knbd_auth_text('or')) . '</span></p>' . knbd_auth_go($view, $label, 'knbd-signdesk-ghost');
}

function knbd_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knbd_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knbd-signdesk-agree"><input type="checkbox" name="knbd_auth_agree" value="1" required><span>' . esc_html(knbd_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knbd_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knbd_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knbd-signdesk-form" method="post" action="' . esc_url(knbd_auth_url($view)) . '"' . ($otp !== '' ? ' data-knbd-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knbd_auth_nonce" value="' . esc_attr(wp_create_nonce('knbd_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knbd-signdesk-btn" type="submit">' . esc_html(knbd_auth_text($button)) . '</button></form>';
}

function knbd_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knbd-signdesk-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knbd-signdesk-panel" data-knbd-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knbd-signdesk-title">' . esc_html(knbd_auth_text($view . '_title')) . '</h1>'
        . '<p class="knbd-signdesk-lead">' . esc_html(knbd_auth_text($view . '_lead')) . '</p>'
        . '<div data-knbd-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knbd_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knbd_auth_panel('setpass', $state, knbd_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knbd_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knbd_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knbd-auth-email');
    $login = knbd_auth_form('login', $state, knbd_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knbd_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knbd-signdesk-row"><label class="knbd-signdesk-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knbd_auth_text('remember')) . '</span></label>' . knbd_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knbd_auth_other('code', 'code_title')
        . knbd_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knbd_auth_form('register', $state, knbd_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knbd_auth_passwords('knbd_auth_pass', 'knbd_auth_pass2') . knbd_auth_agree(), 'register_button', 'register')
        : '<p class="knbd-signdesk-alert">' . esc_html(knbd_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knbd-signdesk-form" data-knbd-auth-code novalidate>'
        . '<p class="knbd-signdesk-sent">' . esc_html(knbd_auth_text('otp_to')) . ' <b data-knbd-auth-to></b></p>'
        . '<input class="knbd-signdesk-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knbd_auth_text('otp_label')) . '">'
        . '<p class="knbd-signdesk-note" data-knbd-auth-note role="status"></p>'
        . '<button class="knbd-signdesk-btn" type="submit">' . esc_html(knbd_auth_text('otp_button')) . '</button>'
        . '<p class="knbd-signdesk-row"><button class="knbd-signdesk-text" type="button" data-knbd-auth-back>' . esc_html(knbd_auth_text('otp_back')) . '</button>'
        . '<button class="knbd-signdesk-text" type="button" data-knbd-auth-resend>' . esc_html(knbd_auth_text('resend')) . '</button></p></form>';
    return knbd_auth_panel('login', $state, $login)
        . knbd_auth_panel('register', $state, $register . knbd_auth_foot('have_account', 'login', 'login_now'))
        . knbd_auth_panel('code', $state, knbd_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knbd_auth_other('login', 'with_password') . knbd_auth_foot('no_account', 'register', 'register_now'))
        . knbd_auth_panel('lost', $state, knbd_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knbd_auth_foot('remembered', 'login', 'login_now'))
        . knbd_auth_panel('otp', $state, $code);
}

function knbd_auth_brand(): string
{
    $brand = knbd_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knbd-signdesk-brand">' . $brand . '</div>';
}

function knbd_auth_close(string $mode): string
{
    return '<a class="knbd-signdesk-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knbd-auth-close' : '') . ' aria-label="' . esc_attr(knbd_auth_text('close')) . '">&times;</a>';
}

function knbd_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knbd_auth_text($key);
    }
    $colors = '--knbd-auth-c:' . knbd_member_look('brand') . ';--knbd-auth-h:' . knbd_member_look('header') . ';--knbd-auth-a:' . knbd_member_look('accent');
    return '<div class="knbd-signdesk knbd-signdesk-mode-' . esc_attr($mode) . '" data-knbd-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNBD_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knbd-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knbd-signdesk-shade"' . ($mode === 'popup' ? ' data-knbd-auth-close' : '') . '></div>'
        . knbd_auth_frame($mode, knbd_auth_panels($state))
        . '</div>';
}

function knbd_auth_page(array $state): void
{
    if (knbd_pretty_enabled()) {
        ob_start('knbd_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knbd_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knbd_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNBD_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knbd_member_asset('css/auth.css')); ?>">
</head>
<body class="knbd-signdesk-page">
<?php echo knbd_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knbd_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
