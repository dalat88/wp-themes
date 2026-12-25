<?php

defined('ABSPATH') || exit;

function knts_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knts-lockbox-' . str_replace(array('knts_auth_', '_'), array('', '-'), $name);
    return '<div class="knts-lockbox-field"><label for="' . esc_attr($id) . '">' . esc_html(knts_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knts-lockbox-eye" type="button" data-knts-auth-eye aria-label="' . esc_attr(knts_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knts_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knts-lockbox-hint">' . esc_html(knts_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knts_auth_passwords(string $first, string $second): string
{
    return knts_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knts_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knts_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knts_auth_url($view)) . '" data-knts-auth-go="' . esc_attr($view) . '">' . esc_html(knts_auth_text($label)) . '</a>';
}

function knts_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knts-lockbox-foot">' . esc_html(knts_auth_text($text)) . ' ' . knts_auth_go($view, $label) . '</p>';
}

function knts_auth_other(string $view, string $label): string
{
    return '<p class="knts-lockbox-or"><span>' . esc_html(knts_auth_text('or')) . '</span></p>' . knts_auth_go($view, $label, 'knts-lockbox-ghost');
}

function knts_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knts_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knts-lockbox-agree"><input type="checkbox" name="knts_auth_agree" value="1" required><span>' . esc_html(knts_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knts_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knts_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knts-lockbox-form" method="post" action="' . esc_url(knts_auth_url($view)) . '"' . ($otp !== '' ? ' data-knts-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knts_auth_nonce" value="' . esc_attr(wp_create_nonce('knts_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knts-lockbox-btn" type="submit">' . esc_html(knts_auth_text($button)) . '</button></form>';
}

function knts_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knts-lockbox-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knts-lockbox-panel" data-knts-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knts-lockbox-title">' . esc_html(knts_auth_text($view . '_title')) . '</h1>'
        . '<p class="knts-lockbox-lead">' . esc_html(knts_auth_text($view . '_lead')) . '</p>'
        . '<div data-knts-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knts_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knts_auth_panel('setpass', $state, knts_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knts_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knts_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knts-auth-email');
    $login = knts_auth_form('login', $state, knts_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knts_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knts-lockbox-row"><label class="knts-lockbox-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knts_auth_text('remember')) . '</span></label>' . knts_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knts_auth_other('code', 'code_title')
        . knts_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knts_auth_form('register', $state, knts_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knts_auth_passwords('knts_auth_pass', 'knts_auth_pass2') . knts_auth_agree(), 'register_button', 'register')
        : '<p class="knts-lockbox-alert">' . esc_html(knts_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knts-lockbox-form" data-knts-auth-code novalidate>'
        . '<p class="knts-lockbox-sent">' . esc_html(knts_auth_text('otp_to')) . ' <b data-knts-auth-to></b></p>'
        . '<input class="knts-lockbox-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knts_auth_text('otp_label')) . '">'
        . '<p class="knts-lockbox-note" data-knts-auth-note role="status"></p>'
        . '<button class="knts-lockbox-btn" type="submit">' . esc_html(knts_auth_text('otp_button')) . '</button>'
        . '<p class="knts-lockbox-row"><button class="knts-lockbox-text" type="button" data-knts-auth-back>' . esc_html(knts_auth_text('otp_back')) . '</button>'
        . '<button class="knts-lockbox-text" type="button" data-knts-auth-resend>' . esc_html(knts_auth_text('resend')) . '</button></p></form>';
    return knts_auth_panel('login', $state, $login)
        . knts_auth_panel('register', $state, $register . knts_auth_foot('have_account', 'login', 'login_now'))
        . knts_auth_panel('code', $state, knts_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knts_auth_other('login', 'with_password') . knts_auth_foot('no_account', 'register', 'register_now'))
        . knts_auth_panel('lost', $state, knts_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knts_auth_foot('remembered', 'login', 'login_now'))
        . knts_auth_panel('otp', $state, $code);
}

function knts_auth_brand(): string
{
    $brand = knts_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knts-lockbox-brand">' . $brand . '</div>';
}

function knts_auth_close(string $mode): string
{
    return '<a class="knts-lockbox-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knts-auth-close' : '') . ' aria-label="' . esc_attr(knts_auth_text('close')) . '">&times;</a>';
}

function knts_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knts_auth_text($key);
    }
    $colors = '--knts-auth-c:' . knts_member_look('brand') . ';--knts-auth-h:' . knts_member_look('header') . ';--knts-auth-a:' . knts_member_look('accent');
    return '<div class="knts-lockbox knts-lockbox-mode-' . esc_attr($mode) . '" data-knts-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNTS_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knts-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knts-lockbox-shade"' . ($mode === 'popup' ? ' data-knts-auth-close' : '') . '></div>'
        . knts_auth_frame($mode, knts_auth_panels($state))
        . '</div>';
}

function knts_auth_page(array $state): void
{
    if (knts_pretty_enabled()) {
        ob_start('knts_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knts_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knts_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNTS_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knts_member_asset('css/auth.css')); ?>">
</head>
<body class="knts-lockbox-page">
<?php echo knts_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knts_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
