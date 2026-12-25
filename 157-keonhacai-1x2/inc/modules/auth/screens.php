<?php

defined('ABSPATH') || exit;

function knmw_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knmw-access-' . str_replace(array('knmw_auth_', '_'), array('', '-'), $name);
    return '<div class="knmw-access-field"><label for="' . esc_attr($id) . '">' . esc_html(knmw_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knmw-access-eye" type="button" data-knmw-auth-eye aria-label="' . esc_attr(knmw_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knmw_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knmw-access-hint">' . esc_html(knmw_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knmw_auth_passwords(string $first, string $second): string
{
    return knmw_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knmw_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knmw_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knmw_auth_url($view)) . '" data-knmw-auth-go="' . esc_attr($view) . '">' . esc_html(knmw_auth_text($label)) . '</a>';
}

function knmw_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knmw-access-foot">' . esc_html(knmw_auth_text($text)) . ' ' . knmw_auth_go($view, $label) . '</p>';
}

function knmw_auth_other(string $view, string $label): string
{
    return '<p class="knmw-access-or"><span>' . esc_html(knmw_auth_text('or')) . '</span></p>' . knmw_auth_go($view, $label, 'knmw-access-ghost');
}

function knmw_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knmw_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knmw-access-agree"><input type="checkbox" name="knmw_auth_agree" value="1" required><span>' . esc_html(knmw_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knmw_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knmw_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knmw-access-form" method="post" action="' . esc_url(knmw_auth_url($view)) . '"' . ($otp !== '' ? ' data-knmw-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knmw_auth_nonce" value="' . esc_attr(wp_create_nonce('knmw_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knmw-access-btn" type="submit">' . esc_html(knmw_auth_text($button)) . '</button></form>';
}

function knmw_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knmw-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knmw-access-panel" data-knmw-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knmw-access-title">' . esc_html(knmw_auth_text($view . '_title')) . '</h1>'
        . '<p class="knmw-access-lead">' . esc_html(knmw_auth_text($view . '_lead')) . '</p>'
        . '<div data-knmw-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knmw_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knmw_auth_panel('setpass', $state, knmw_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knmw_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knmw_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knmw-auth-email');
    $login = knmw_auth_form('login', $state, knmw_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knmw_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knmw-access-row"><label class="knmw-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knmw_auth_text('remember')) . '</span></label>' . knmw_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knmw_auth_other('code', 'code_title')
        . knmw_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knmw_auth_form('register', $state, knmw_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knmw_auth_passwords('knmw_auth_pass', 'knmw_auth_pass2') . knmw_auth_agree(), 'register_button', 'register')
        : '<p class="knmw-access-alert">' . esc_html(knmw_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knmw-access-form" data-knmw-auth-code novalidate>'
        . '<p class="knmw-access-sent">' . esc_html(knmw_auth_text('otp_to')) . ' <b data-knmw-auth-to></b></p>'
        . '<input class="knmw-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knmw_auth_text('otp_label')) . '">'
        . '<p class="knmw-access-note" data-knmw-auth-note role="status"></p>'
        . '<button class="knmw-access-btn" type="submit">' . esc_html(knmw_auth_text('otp_button')) . '</button>'
        . '<p class="knmw-access-row"><button class="knmw-access-text" type="button" data-knmw-auth-back>' . esc_html(knmw_auth_text('otp_back')) . '</button>'
        . '<button class="knmw-access-text" type="button" data-knmw-auth-resend>' . esc_html(knmw_auth_text('resend')) . '</button></p></form>';
    return knmw_auth_panel('login', $state, $login)
        . knmw_auth_panel('register', $state, $register . knmw_auth_foot('have_account', 'login', 'login_now'))
        . knmw_auth_panel('code', $state, knmw_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knmw_auth_other('login', 'with_password') . knmw_auth_foot('no_account', 'register', 'register_now'))
        . knmw_auth_panel('lost', $state, knmw_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knmw_auth_foot('remembered', 'login', 'login_now'))
        . knmw_auth_panel('otp', $state, $code);
}

function knmw_auth_brand(): string
{
    $brand = knmw_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knmw-access-brand">' . $brand . '</div>';
}

function knmw_auth_close(string $mode): string
{
    return '<a class="knmw-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knmw-auth-close' : '') . ' aria-label="' . esc_attr(knmw_auth_text('close')) . '">&times;</a>';
}

function knmw_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knmw_auth_text($key);
    }
    $colors = '--knmw-auth-c:' . knmw_member_look('brand') . ';--knmw-auth-h:' . knmw_member_look('header') . ';--knmw-auth-a:' . knmw_member_look('accent');
    return '<div class="knmw-access knmw-access-mode-' . esc_attr($mode) . '" data-knmw-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNMW_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knmw-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knmw-access-shade"' . ($mode === 'popup' ? ' data-knmw-auth-close' : '') . '></div>'
        . knmw_auth_frame($mode, knmw_auth_panels($state))
        . '</div>';
}

function knmw_auth_page(array $state): void
{
    if (knmw_pretty_enabled()) {
        ob_start('knmw_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knmw_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knmw_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNMW_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knmw_member_asset('css/auth.css')); ?>">
</head>
<body class="knmw-access-page">
<?php echo knmw_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knmw_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
