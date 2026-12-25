<?php

defined('ABSPATH') || exit;

function knm_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knm-passport-' . str_replace(array('knm_auth_', '_'), array('', '-'), $name);
    return '<div class="knm-passport-field"><label for="' . esc_attr($id) . '">' . esc_html(knm_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knm-passport-eye" type="button" data-knm-auth-eye aria-label="' . esc_attr(knm_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knm_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knm-passport-hint">' . esc_html(knm_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knm_auth_passwords(string $first, string $second): string
{
    return knm_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knm_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knm_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knm_auth_url($view)) . '" data-knm-auth-go="' . esc_attr($view) . '">' . esc_html(knm_auth_text($label)) . '</a>';
}

function knm_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knm-passport-foot">' . esc_html(knm_auth_text($text)) . ' ' . knm_auth_go($view, $label) . '</p>';
}

function knm_auth_other(string $view, string $label): string
{
    return '<p class="knm-passport-or"><span>' . esc_html(knm_auth_text('or')) . '</span></p>' . knm_auth_go($view, $label, 'knm-passport-ghost');
}

function knm_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knm_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knm-passport-agree"><input type="checkbox" name="knm_auth_agree" value="1" required><span>' . esc_html(knm_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knm_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knm_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knm-passport-form" method="post" action="' . esc_url(knm_auth_url($view)) . '"' . ($otp !== '' ? ' data-knm-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knm_auth_nonce" value="' . esc_attr(wp_create_nonce('knm_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knm-passport-btn" type="submit">' . esc_html(knm_auth_text($button)) . '</button></form>';
}

function knm_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knm-passport-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knm-passport-panel" data-knm-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knm-passport-title">' . esc_html(knm_auth_text($view . '_title')) . '</h1>'
        . '<p class="knm-passport-lead">' . esc_html(knm_auth_text($view . '_lead')) . '</p>'
        . '<div data-knm-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knm_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knm_auth_panel('setpass', $state, knm_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knm_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knm_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knm-auth-email');
    $login = knm_auth_form('login', $state, knm_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knm_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knm-passport-row"><label class="knm-passport-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knm_auth_text('remember')) . '</span></label>' . knm_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knm_auth_other('code', 'code_title')
        . knm_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knm_auth_form('register', $state, knm_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knm_auth_passwords('knm_auth_pass', 'knm_auth_pass2') . knm_auth_agree(), 'register_button', 'register')
        : '<p class="knm-passport-alert">' . esc_html(knm_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knm-passport-form" data-knm-auth-code novalidate>'
        . '<p class="knm-passport-sent">' . esc_html(knm_auth_text('otp_to')) . ' <b data-knm-auth-to></b></p>'
        . '<input class="knm-passport-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knm_auth_text('otp_label')) . '">'
        . '<p class="knm-passport-note" data-knm-auth-note role="status"></p>'
        . '<button class="knm-passport-btn" type="submit">' . esc_html(knm_auth_text('otp_button')) . '</button>'
        . '<p class="knm-passport-row"><button class="knm-passport-text" type="button" data-knm-auth-back>' . esc_html(knm_auth_text('otp_back')) . '</button>'
        . '<button class="knm-passport-text" type="button" data-knm-auth-resend>' . esc_html(knm_auth_text('resend')) . '</button></p></form>';
    return knm_auth_panel('login', $state, $login)
        . knm_auth_panel('register', $state, $register . knm_auth_foot('have_account', 'login', 'login_now'))
        . knm_auth_panel('code', $state, knm_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knm_auth_other('login', 'with_password') . knm_auth_foot('no_account', 'register', 'register_now'))
        . knm_auth_panel('lost', $state, knm_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knm_auth_foot('remembered', 'login', 'login_now'))
        . knm_auth_panel('otp', $state, $code);
}

function knm_auth_brand(): string
{
    $brand = knm_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knm-passport-brand">' . $brand . '</div>';
}

function knm_auth_close(string $mode): string
{
    return '<a class="knm-passport-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knm-auth-close' : '') . ' aria-label="' . esc_attr(knm_auth_text('close')) . '">&times;</a>';
}

function knm_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knm_auth_text($key);
    }
    $colors = '--knm-auth-c:' . knm_member_look('brand') . ';--knm-auth-h:' . knm_member_look('header') . ';--knm-auth-a:' . knm_member_look('accent');
    return '<div class="knm-passport knm-passport-mode-' . esc_attr($mode) . '" data-knm-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNM_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knm-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knm-passport-shade"' . ($mode === 'popup' ? ' data-knm-auth-close' : '') . '></div>'
        . knm_auth_frame($mode, knm_auth_panels($state))
        . '</div>';
}

function knm_auth_page(array $state): void
{
    if (knm_pretty_enabled()) {
        ob_start('knm_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knm_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knm_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNM_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knm_member_asset('css/auth.css')); ?>">
</head>
<body class="knm-passport-page">
<?php echo knm_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knm_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
