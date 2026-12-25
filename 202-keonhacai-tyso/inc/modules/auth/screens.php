<?php

defined('ABSPATH') || exit;

function knlv_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knlv-lockbox-' . str_replace(array('knlv_auth_', '_'), array('', '-'), $name);
    return '<div class="knlv-lockbox-field"><label for="' . esc_attr($id) . '">' . esc_html(knlv_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knlv-lockbox-eye" type="button" data-knlv-auth-eye aria-label="' . esc_attr(knlv_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knlv_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knlv-lockbox-hint">' . esc_html(knlv_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knlv_auth_passwords(string $first, string $second): string
{
    return knlv_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knlv_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knlv_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knlv_auth_url($view)) . '" data-knlv-auth-go="' . esc_attr($view) . '">' . esc_html(knlv_auth_text($label)) . '</a>';
}

function knlv_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knlv-lockbox-foot">' . esc_html(knlv_auth_text($text)) . ' ' . knlv_auth_go($view, $label) . '</p>';
}

function knlv_auth_other(string $view, string $label): string
{
    return '<p class="knlv-lockbox-or"><span>' . esc_html(knlv_auth_text('or')) . '</span></p>' . knlv_auth_go($view, $label, 'knlv-lockbox-ghost');
}

function knlv_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knlv_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knlv-lockbox-agree"><input type="checkbox" name="knlv_auth_agree" value="1" required><span>' . esc_html(knlv_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knlv_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knlv_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knlv-lockbox-form" method="post" action="' . esc_url(knlv_auth_url($view)) . '"' . ($otp !== '' ? ' data-knlv-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knlv_auth_nonce" value="' . esc_attr(wp_create_nonce('knlv_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knlv-lockbox-btn" type="submit">' . esc_html(knlv_auth_text($button)) . '</button></form>';
}

function knlv_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knlv-lockbox-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knlv-lockbox-panel" data-knlv-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knlv-lockbox-title">' . esc_html(knlv_auth_text($view . '_title')) . '</h1>'
        . '<p class="knlv-lockbox-lead">' . esc_html(knlv_auth_text($view . '_lead')) . '</p>'
        . '<div data-knlv-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knlv_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knlv_auth_panel('setpass', $state, knlv_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knlv_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knlv_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knlv-auth-email');
    $login = knlv_auth_form('login', $state, knlv_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knlv_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knlv-lockbox-row"><label class="knlv-lockbox-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knlv_auth_text('remember')) . '</span></label>' . knlv_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knlv_auth_other('code', 'code_title')
        . knlv_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knlv_auth_form('register', $state, knlv_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knlv_auth_passwords('knlv_auth_pass', 'knlv_auth_pass2') . knlv_auth_agree(), 'register_button', 'register')
        : '<p class="knlv-lockbox-alert">' . esc_html(knlv_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knlv-lockbox-form" data-knlv-auth-code novalidate>'
        . '<p class="knlv-lockbox-sent">' . esc_html(knlv_auth_text('otp_to')) . ' <b data-knlv-auth-to></b></p>'
        . '<input class="knlv-lockbox-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knlv_auth_text('otp_label')) . '">'
        . '<p class="knlv-lockbox-note" data-knlv-auth-note role="status"></p>'
        . '<button class="knlv-lockbox-btn" type="submit">' . esc_html(knlv_auth_text('otp_button')) . '</button>'
        . '<p class="knlv-lockbox-row"><button class="knlv-lockbox-text" type="button" data-knlv-auth-back>' . esc_html(knlv_auth_text('otp_back')) . '</button>'
        . '<button class="knlv-lockbox-text" type="button" data-knlv-auth-resend>' . esc_html(knlv_auth_text('resend')) . '</button></p></form>';
    return knlv_auth_panel('login', $state, $login)
        . knlv_auth_panel('register', $state, $register . knlv_auth_foot('have_account', 'login', 'login_now'))
        . knlv_auth_panel('code', $state, knlv_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knlv_auth_other('login', 'with_password') . knlv_auth_foot('no_account', 'register', 'register_now'))
        . knlv_auth_panel('lost', $state, knlv_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knlv_auth_foot('remembered', 'login', 'login_now'))
        . knlv_auth_panel('otp', $state, $code);
}

function knlv_auth_brand(): string
{
    $brand = knlv_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knlv-lockbox-brand">' . $brand . '</div>';
}

function knlv_auth_close(string $mode): string
{
    return '<a class="knlv-lockbox-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knlv-auth-close' : '') . ' aria-label="' . esc_attr(knlv_auth_text('close')) . '">&times;</a>';
}

function knlv_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knlv_auth_text($key);
    }
    $colors = '--knlv-auth-c:' . knlv_member_look('brand') . ';--knlv-auth-h:' . knlv_member_look('header') . ';--knlv-auth-a:' . knlv_member_look('accent');
    return '<div class="knlv-lockbox knlv-lockbox-mode-' . esc_attr($mode) . '" data-knlv-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNLV_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knlv-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knlv-lockbox-shade"' . ($mode === 'popup' ? ' data-knlv-auth-close' : '') . '></div>'
        . knlv_auth_frame($mode, knlv_auth_panels($state))
        . '</div>';
}

function knlv_auth_page(array $state): void
{
    if (knlv_pretty_enabled()) {
        ob_start('knlv_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knlv_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knlv_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNLV_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knlv_member_asset('css/auth.css')); ?>">
</head>
<body class="knlv-lockbox-page">
<?php echo knlv_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knlv_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
