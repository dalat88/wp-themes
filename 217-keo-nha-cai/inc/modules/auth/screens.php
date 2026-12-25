<?php

defined('ABSPATH') || exit;

function knk_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knk-turnstile-' . str_replace(array('knk_auth_', '_'), array('', '-'), $name);
    return '<div class="knk-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(knk_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knk-turnstile-eye" type="button" data-knk-auth-eye aria-label="' . esc_attr(knk_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knk_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knk-turnstile-hint">' . esc_html(knk_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knk_auth_passwords(string $first, string $second): string
{
    return knk_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knk_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knk_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knk_auth_url($view)) . '" data-knk-auth-go="' . esc_attr($view) . '">' . esc_html(knk_auth_text($label)) . '</a>';
}

function knk_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knk-turnstile-foot">' . esc_html(knk_auth_text($text)) . ' ' . knk_auth_go($view, $label) . '</p>';
}

function knk_auth_other(string $view, string $label): string
{
    return '<p class="knk-turnstile-or"><span>' . esc_html(knk_auth_text('or')) . '</span></p>' . knk_auth_go($view, $label, 'knk-turnstile-ghost');
}

function knk_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knk_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knk-turnstile-agree"><input type="checkbox" name="knk_auth_agree" value="1" required><span>' . esc_html(knk_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knk_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knk_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knk-turnstile-form" method="post" action="' . esc_url(knk_auth_url($view)) . '"' . ($otp !== '' ? ' data-knk-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knk_auth_nonce" value="' . esc_attr(wp_create_nonce('knk_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knk-turnstile-btn" type="submit">' . esc_html(knk_auth_text($button)) . '</button></form>';
}

function knk_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knk-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knk-turnstile-panel" data-knk-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knk-turnstile-title">' . esc_html(knk_auth_text($view . '_title')) . '</h1>'
        . '<p class="knk-turnstile-lead">' . esc_html(knk_auth_text($view . '_lead')) . '</p>'
        . '<div data-knk-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knk_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knk_auth_panel('setpass', $state, knk_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knk_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knk_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knk-auth-email');
    $login = knk_auth_form('login', $state, knk_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knk_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knk-turnstile-row"><label class="knk-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knk_auth_text('remember')) . '</span></label>' . knk_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knk_auth_other('code', 'code_title')
        . knk_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knk_auth_form('register', $state, knk_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knk_auth_passwords('knk_auth_pass', 'knk_auth_pass2') . knk_auth_agree(), 'register_button', 'register')
        : '<p class="knk-turnstile-alert">' . esc_html(knk_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knk-turnstile-form" data-knk-auth-code novalidate>'
        . '<p class="knk-turnstile-sent">' . esc_html(knk_auth_text('otp_to')) . ' <b data-knk-auth-to></b></p>'
        . '<input class="knk-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knk_auth_text('otp_label')) . '">'
        . '<p class="knk-turnstile-note" data-knk-auth-note role="status"></p>'
        . '<button class="knk-turnstile-btn" type="submit">' . esc_html(knk_auth_text('otp_button')) . '</button>'
        . '<p class="knk-turnstile-row"><button class="knk-turnstile-text" type="button" data-knk-auth-back>' . esc_html(knk_auth_text('otp_back')) . '</button>'
        . '<button class="knk-turnstile-text" type="button" data-knk-auth-resend>' . esc_html(knk_auth_text('resend')) . '</button></p></form>';
    return knk_auth_panel('login', $state, $login)
        . knk_auth_panel('register', $state, $register . knk_auth_foot('have_account', 'login', 'login_now'))
        . knk_auth_panel('code', $state, knk_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knk_auth_other('login', 'with_password') . knk_auth_foot('no_account', 'register', 'register_now'))
        . knk_auth_panel('lost', $state, knk_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knk_auth_foot('remembered', 'login', 'login_now'))
        . knk_auth_panel('otp', $state, $code);
}

function knk_auth_brand(): string
{
    $brand = knk_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knk-turnstile-brand">' . $brand . '</div>';
}

function knk_auth_close(string $mode): string
{
    return '<a class="knk-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knk-auth-close' : '') . ' aria-label="' . esc_attr(knk_auth_text('close')) . '">&times;</a>';
}

function knk_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knk_auth_text($key);
    }
    $colors = '--knk-auth-c:' . knk_member_look('brand') . ';--knk-auth-h:' . knk_member_look('header') . ';--knk-auth-a:' . knk_member_look('accent');
    return '<div class="knk-turnstile knk-turnstile-mode-' . esc_attr($mode) . '" data-knk-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNK_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knk-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knk-turnstile-shade"' . ($mode === 'popup' ? ' data-knk-auth-close' : '') . '></div>'
        . knk_auth_frame($mode, knk_auth_panels($state))
        . '</div>';
}

function knk_auth_page(array $state): void
{
    if (knk_pretty_enabled()) {
        ob_start('knk_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knk_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knk_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNK_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knk_member_asset('css/auth.css')); ?>">
</head>
<body class="knk-turnstile-page">
<?php echo knk_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knk_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
