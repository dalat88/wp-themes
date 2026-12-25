<?php

defined('ABSPATH') || exit;

function xp_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'xp-signdesk-' . str_replace(array('xp_auth_', '_'), array('', '-'), $name);
    return '<div class="xp-signdesk-field"><label for="' . esc_attr($id) . '">' . esc_html(xp_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="xp-signdesk-eye" type="button" data-xp-auth-eye aria-label="' . esc_attr(xp_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(xp_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="xp-signdesk-hint">' . esc_html(xp_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function xp_auth_passwords(string $first, string $second): string
{
    return xp_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . xp_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function xp_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(xp_auth_url($view)) . '" data-xp-auth-go="' . esc_attr($view) . '">' . esc_html(xp_auth_text($label)) . '</a>';
}

function xp_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="xp-signdesk-foot">' . esc_html(xp_auth_text($text)) . ' ' . xp_auth_go($view, $label) . '</p>';
}

function xp_auth_other(string $view, string $label): string
{
    return '<p class="xp-signdesk-or"><span>' . esc_html(xp_auth_text('or')) . '</span></p>' . xp_auth_go($view, $label, 'xp-signdesk-ghost');
}

function xp_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(xp_auth_text($label)) . '</a>';
        }
    }
    return '<label class="xp-signdesk-agree"><input type="checkbox" name="xp_auth_agree" value="1" required><span>' . esc_html(xp_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(xp_auth_text('and')) . ' ', $links) . '</span></label>';
}

function xp_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="xp-signdesk-form" method="post" action="' . esc_url(xp_auth_url($view)) . '"' . ($otp !== '' ? ' data-xp-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="xp_auth_nonce" value="' . esc_attr(wp_create_nonce('xp_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="xp-signdesk-btn" type="submit">' . esc_html(xp_auth_text($button)) . '</button></form>';
}

function xp_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="xp-signdesk-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="xp-signdesk-panel" data-xp-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="xp-signdesk-title">' . esc_html(xp_auth_text($view . '_title')) . '</h1>'
        . '<p class="xp-signdesk-lead">' . esc_html(xp_auth_text($view . '_lead')) . '</p>'
        . '<div data-xp-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function xp_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return xp_auth_panel('setpass', $state, xp_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . xp_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => xp_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-xp-auth-email');
    $login = xp_auth_form('login', $state, xp_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . xp_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="xp-signdesk-row"><label class="xp-signdesk-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(xp_auth_text('remember')) . '</span></label>' . xp_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . xp_auth_other('code', 'code_title')
        . xp_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? xp_auth_form('register', $state, xp_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . xp_auth_passwords('xp_auth_pass', 'xp_auth_pass2') . xp_auth_agree(), 'register_button', 'register')
        : '<p class="xp-signdesk-alert">' . esc_html(xp_auth_text('registration_closed')) . '</p>';
    $code = '<form class="xp-signdesk-form" data-xp-auth-code novalidate>'
        . '<p class="xp-signdesk-sent">' . esc_html(xp_auth_text('otp_to')) . ' <b data-xp-auth-to></b></p>'
        . '<input class="xp-signdesk-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(xp_auth_text('otp_label')) . '">'
        . '<p class="xp-signdesk-note" data-xp-auth-note role="status"></p>'
        . '<button class="xp-signdesk-btn" type="submit">' . esc_html(xp_auth_text('otp_button')) . '</button>'
        . '<p class="xp-signdesk-row"><button class="xp-signdesk-text" type="button" data-xp-auth-back>' . esc_html(xp_auth_text('otp_back')) . '</button>'
        . '<button class="xp-signdesk-text" type="button" data-xp-auth-resend>' . esc_html(xp_auth_text('resend')) . '</button></p></form>';
    return xp_auth_panel('login', $state, $login)
        . xp_auth_panel('register', $state, $register . xp_auth_foot('have_account', 'login', 'login_now'))
        . xp_auth_panel('code', $state, xp_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . xp_auth_other('login', 'with_password') . xp_auth_foot('no_account', 'register', 'register_now'))
        . xp_auth_panel('lost', $state, xp_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . xp_auth_foot('remembered', 'login', 'login_now'))
        . xp_auth_panel('otp', $state, $code);
}

function xp_auth_brand(): string
{
    $brand = xp_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="xp-signdesk-brand">' . $brand . '</div>';
}

function xp_auth_close(string $mode): string
{
    return '<a class="xp-signdesk-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-xp-auth-close' : '') . ' aria-label="' . esc_attr(xp_auth_text('close')) . '">&times;</a>';
}

function xp_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = xp_auth_text($key);
    }
    $colors = '--xp-auth-c:' . xp_member_look('brand') . ';--xp-auth-h:' . xp_member_look('header') . ';--xp-auth-a:' . xp_member_look('accent');
    return '<div class="xp-signdesk xp-signdesk-mode-' . esc_attr($mode) . '" data-xp-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(XP_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-xp-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="xp-signdesk-shade"' . ($mode === 'popup' ? ' data-xp-auth-close' : '') . '></div>'
        . xp_auth_frame($mode, xp_auth_panels($state))
        . '</div>';
}

function xp_auth_page(array $state): void
{
    if (xp_pretty_enabled()) {
        ob_start('xp_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(xp_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php xp_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(XP_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(xp_member_asset('css/auth.css')); ?>">
</head>
<body class="xp-signdesk-page">
<?php echo xp_auth_card('page', $state); ?>
<script src="<?php echo esc_url(xp_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
