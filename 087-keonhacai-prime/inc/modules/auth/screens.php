<?php

defined('ABSPATH') || exit;

function knpr_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knpr-access-' . str_replace(array('knpr_auth_', '_'), array('', '-'), $name);
    return '<div class="knpr-access-field"><label for="' . esc_attr($id) . '">' . esc_html(knpr_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knpr-access-eye" type="button" data-knpr-auth-eye aria-label="' . esc_attr(knpr_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knpr_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knpr-access-hint">' . esc_html(knpr_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knpr_auth_passwords(string $first, string $second): string
{
    return knpr_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knpr_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knpr_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knpr_auth_url($view)) . '" data-knpr-auth-go="' . esc_attr($view) . '">' . esc_html(knpr_auth_text($label)) . '</a>';
}

function knpr_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knpr-access-foot">' . esc_html(knpr_auth_text($text)) . ' ' . knpr_auth_go($view, $label) . '</p>';
}

function knpr_auth_other(string $view, string $label): string
{
    return '<p class="knpr-access-or"><span>' . esc_html(knpr_auth_text('or')) . '</span></p>' . knpr_auth_go($view, $label, 'knpr-access-ghost');
}

function knpr_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knpr_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knpr-access-agree"><input type="checkbox" name="knpr_auth_agree" value="1" required><span>' . esc_html(knpr_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knpr_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knpr_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knpr-access-form" method="post" action="' . esc_url(knpr_auth_url($view)) . '"' . ($otp !== '' ? ' data-knpr-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knpr_auth_nonce" value="' . esc_attr(wp_create_nonce('knpr_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knpr-access-btn" type="submit">' . esc_html(knpr_auth_text($button)) . '</button></form>';
}

function knpr_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knpr-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knpr-access-panel" data-knpr-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knpr-access-title">' . esc_html(knpr_auth_text($view . '_title')) . '</h1>'
        . '<p class="knpr-access-lead">' . esc_html(knpr_auth_text($view . '_lead')) . '</p>'
        . '<div data-knpr-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knpr_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knpr_auth_panel('setpass', $state, knpr_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knpr_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knpr_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knpr-auth-email');
    $login = knpr_auth_form('login', $state, knpr_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knpr_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knpr-access-row"><label class="knpr-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knpr_auth_text('remember')) . '</span></label>' . knpr_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knpr_auth_other('code', 'code_title')
        . knpr_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knpr_auth_form('register', $state, knpr_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knpr_auth_passwords('knpr_auth_pass', 'knpr_auth_pass2') . knpr_auth_agree(), 'register_button', 'register')
        : '<p class="knpr-access-alert">' . esc_html(knpr_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knpr-access-form" data-knpr-auth-code novalidate>'
        . '<p class="knpr-access-sent">' . esc_html(knpr_auth_text('otp_to')) . ' <b data-knpr-auth-to></b></p>'
        . '<input class="knpr-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knpr_auth_text('otp_label')) . '">'
        . '<p class="knpr-access-note" data-knpr-auth-note role="status"></p>'
        . '<button class="knpr-access-btn" type="submit">' . esc_html(knpr_auth_text('otp_button')) . '</button>'
        . '<p class="knpr-access-row"><button class="knpr-access-text" type="button" data-knpr-auth-back>' . esc_html(knpr_auth_text('otp_back')) . '</button>'
        . '<button class="knpr-access-text" type="button" data-knpr-auth-resend>' . esc_html(knpr_auth_text('resend')) . '</button></p></form>';
    return knpr_auth_panel('login', $state, $login)
        . knpr_auth_panel('register', $state, $register . knpr_auth_foot('have_account', 'login', 'login_now'))
        . knpr_auth_panel('code', $state, knpr_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knpr_auth_other('login', 'with_password') . knpr_auth_foot('no_account', 'register', 'register_now'))
        . knpr_auth_panel('lost', $state, knpr_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knpr_auth_foot('remembered', 'login', 'login_now'))
        . knpr_auth_panel('otp', $state, $code);
}

function knpr_auth_brand(): string
{
    $brand = knpr_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knpr-access-brand">' . $brand . '</div>';
}

function knpr_auth_close(string $mode): string
{
    return '<a class="knpr-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knpr-auth-close' : '') . ' aria-label="' . esc_attr(knpr_auth_text('close')) . '">&times;</a>';
}

function knpr_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knpr_auth_text($key);
    }
    $colors = '--knpr-auth-c:' . knpr_member_look('brand') . ';--knpr-auth-h:' . knpr_member_look('header') . ';--knpr-auth-a:' . knpr_member_look('accent');
    return '<div class="knpr-access knpr-access-mode-' . esc_attr($mode) . '" data-knpr-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNPR_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knpr-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knpr-access-shade"' . ($mode === 'popup' ? ' data-knpr-auth-close' : '') . '></div>'
        . knpr_auth_frame($mode, knpr_auth_panels($state))
        . '</div>';
}

function knpr_auth_page(array $state): void
{
    if (knpr_pretty_enabled()) {
        ob_start('knpr_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knpr_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knpr_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNPR_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knpr_member_asset('css/auth.css')); ?>">
</head>
<body class="knpr-access-page">
<?php echo knpr_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knpr_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
