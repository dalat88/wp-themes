<?php

defined('ABSPATH') || exit;

function knkq_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knkq-gateway-' . str_replace(array('knkq_auth_', '_'), array('', '-'), $name);
    return '<div class="knkq-gateway-field"><label for="' . esc_attr($id) . '">' . esc_html(knkq_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knkq-gateway-eye" type="button" data-knkq-auth-eye aria-label="' . esc_attr(knkq_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knkq_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knkq-gateway-hint">' . esc_html(knkq_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knkq_auth_passwords(string $first, string $second): string
{
    return knkq_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knkq_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knkq_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knkq_auth_url($view)) . '" data-knkq-auth-go="' . esc_attr($view) . '">' . esc_html(knkq_auth_text($label)) . '</a>';
}

function knkq_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knkq-gateway-foot">' . esc_html(knkq_auth_text($text)) . ' ' . knkq_auth_go($view, $label) . '</p>';
}

function knkq_auth_other(string $view, string $label): string
{
    return '<p class="knkq-gateway-or"><span>' . esc_html(knkq_auth_text('or')) . '</span></p>' . knkq_auth_go($view, $label, 'knkq-gateway-ghost');
}

function knkq_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knkq_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knkq-gateway-agree"><input type="checkbox" name="knkq_auth_agree" value="1" required><span>' . esc_html(knkq_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knkq_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knkq_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knkq-gateway-form" method="post" action="' . esc_url(knkq_auth_url($view)) . '"' . ($otp !== '' ? ' data-knkq-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knkq_auth_nonce" value="' . esc_attr(wp_create_nonce('knkq_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knkq-gateway-btn" type="submit">' . esc_html(knkq_auth_text($button)) . '</button></form>';
}

function knkq_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knkq-gateway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knkq-gateway-panel" data-knkq-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knkq-gateway-title">' . esc_html(knkq_auth_text($view . '_title')) . '</h1>'
        . '<p class="knkq-gateway-lead">' . esc_html(knkq_auth_text($view . '_lead')) . '</p>'
        . '<div data-knkq-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knkq_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knkq_auth_panel('setpass', $state, knkq_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knkq_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knkq_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knkq-auth-email');
    $login = knkq_auth_form('login', $state, knkq_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knkq_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knkq-gateway-row"><label class="knkq-gateway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knkq_auth_text('remember')) . '</span></label>' . knkq_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knkq_auth_other('code', 'code_title')
        . knkq_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knkq_auth_form('register', $state, knkq_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knkq_auth_passwords('knkq_auth_pass', 'knkq_auth_pass2') . knkq_auth_agree(), 'register_button', 'register')
        : '<p class="knkq-gateway-alert">' . esc_html(knkq_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knkq-gateway-form" data-knkq-auth-code novalidate>'
        . '<p class="knkq-gateway-sent">' . esc_html(knkq_auth_text('otp_to')) . ' <b data-knkq-auth-to></b></p>'
        . '<input class="knkq-gateway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knkq_auth_text('otp_label')) . '">'
        . '<p class="knkq-gateway-note" data-knkq-auth-note role="status"></p>'
        . '<button class="knkq-gateway-btn" type="submit">' . esc_html(knkq_auth_text('otp_button')) . '</button>'
        . '<p class="knkq-gateway-row"><button class="knkq-gateway-text" type="button" data-knkq-auth-back>' . esc_html(knkq_auth_text('otp_back')) . '</button>'
        . '<button class="knkq-gateway-text" type="button" data-knkq-auth-resend>' . esc_html(knkq_auth_text('resend')) . '</button></p></form>';
    return knkq_auth_panel('login', $state, $login)
        . knkq_auth_panel('register', $state, $register . knkq_auth_foot('have_account', 'login', 'login_now'))
        . knkq_auth_panel('code', $state, knkq_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knkq_auth_other('login', 'with_password') . knkq_auth_foot('no_account', 'register', 'register_now'))
        . knkq_auth_panel('lost', $state, knkq_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knkq_auth_foot('remembered', 'login', 'login_now'))
        . knkq_auth_panel('otp', $state, $code);
}

function knkq_auth_brand(): string
{
    $brand = knkq_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knkq-gateway-brand">' . $brand . '</div>';
}

function knkq_auth_close(string $mode): string
{
    return '<a class="knkq-gateway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knkq-auth-close' : '') . ' aria-label="' . esc_attr(knkq_auth_text('close')) . '">&times;</a>';
}

function knkq_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knkq_auth_text($key);
    }
    $colors = '--knkq-auth-c:' . knkq_member_look('brand') . ';--knkq-auth-h:' . knkq_member_look('header') . ';--knkq-auth-a:' . knkq_member_look('accent');
    return '<div class="knkq-gateway knkq-gateway-mode-' . esc_attr($mode) . '" data-knkq-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNKQ_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knkq-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knkq-gateway-shade"' . ($mode === 'popup' ? ' data-knkq-auth-close' : '') . '></div>'
        . knkq_auth_frame($mode, knkq_auth_panels($state))
        . '</div>';
}

function knkq_auth_page(array $state): void
{
    if (knkq_pretty_enabled()) {
        ob_start('knkq_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knkq_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knkq_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNKQ_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knkq_member_asset('css/auth.css')); ?>">
</head>
<body class="knkq-gateway-page">
<?php echo knkq_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knkq_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
