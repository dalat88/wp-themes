<?php

defined('ABSPATH') || exit;

function xtt_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'xtt-gate-' . str_replace(array('xtt_auth_', '_'), array('', '-'), $name);
    return '<div class="xtt-gate-field"><label for="' . esc_attr($id) . '">' . esc_html(xtt_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="xtt-gate-eye" type="button" data-xtt-auth-eye aria-label="' . esc_attr(xtt_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(xtt_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="xtt-gate-hint">' . esc_html(xtt_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function xtt_auth_passwords(string $first, string $second): string
{
    return xtt_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . xtt_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function xtt_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(xtt_auth_url($view)) . '" data-xtt-auth-go="' . esc_attr($view) . '">' . esc_html(xtt_auth_text($label)) . '</a>';
}

function xtt_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="xtt-gate-foot">' . esc_html(xtt_auth_text($text)) . ' ' . xtt_auth_go($view, $label) . '</p>';
}

function xtt_auth_other(string $view, string $label): string
{
    return '<p class="xtt-gate-or"><span>' . esc_html(xtt_auth_text('or')) . '</span></p>' . xtt_auth_go($view, $label, 'xtt-gate-ghost');
}

function xtt_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(xtt_auth_text($label)) . '</a>';
        }
    }
    return '<label class="xtt-gate-agree"><input type="checkbox" name="xtt_auth_agree" value="1" required><span>' . esc_html(xtt_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(xtt_auth_text('and')) . ' ', $links) . '</span></label>';
}

function xtt_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="xtt-gate-form" method="post" action="' . esc_url(xtt_auth_url($view)) . '"' . ($otp !== '' ? ' data-xtt-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="xtt_auth_nonce" value="' . esc_attr(wp_create_nonce('xtt_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="xtt-gate-btn" type="submit">' . esc_html(xtt_auth_text($button)) . '</button></form>';
}

function xtt_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="xtt-gate-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="xtt-gate-panel" data-xtt-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="xtt-gate-title">' . esc_html(xtt_auth_text($view . '_title')) . '</h1>'
        . '<p class="xtt-gate-lead">' . esc_html(xtt_auth_text($view . '_lead')) . '</p>'
        . '<div data-xtt-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function xtt_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return xtt_auth_panel('setpass', $state, xtt_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . xtt_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => xtt_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-xtt-auth-email');
    $login = xtt_auth_form('login', $state, xtt_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . xtt_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="xtt-gate-row"><label class="xtt-gate-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(xtt_auth_text('remember')) . '</span></label>' . xtt_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . xtt_auth_other('code', 'code_title')
        . xtt_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? xtt_auth_form('register', $state, xtt_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . xtt_auth_passwords('xtt_auth_pass', 'xtt_auth_pass2') . xtt_auth_agree(), 'register_button', 'register')
        : '<p class="xtt-gate-alert">' . esc_html(xtt_auth_text('registration_closed')) . '</p>';
    $code = '<form class="xtt-gate-form" data-xtt-auth-code novalidate>'
        . '<p class="xtt-gate-sent">' . esc_html(xtt_auth_text('otp_to')) . ' <b data-xtt-auth-to></b></p>'
        . '<input class="xtt-gate-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(xtt_auth_text('otp_label')) . '">'
        . '<p class="xtt-gate-note" data-xtt-auth-note role="status"></p>'
        . '<button class="xtt-gate-btn" type="submit">' . esc_html(xtt_auth_text('otp_button')) . '</button>'
        . '<p class="xtt-gate-row"><button class="xtt-gate-text" type="button" data-xtt-auth-back>' . esc_html(xtt_auth_text('otp_back')) . '</button>'
        . '<button class="xtt-gate-text" type="button" data-xtt-auth-resend>' . esc_html(xtt_auth_text('resend')) . '</button></p></form>';
    return xtt_auth_panel('login', $state, $login)
        . xtt_auth_panel('register', $state, $register . xtt_auth_foot('have_account', 'login', 'login_now'))
        . xtt_auth_panel('code', $state, xtt_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . xtt_auth_other('login', 'with_password') . xtt_auth_foot('no_account', 'register', 'register_now'))
        . xtt_auth_panel('lost', $state, xtt_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . xtt_auth_foot('remembered', 'login', 'login_now'))
        . xtt_auth_panel('otp', $state, $code);
}

function xtt_auth_brand(): string
{
    $brand = xtt_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="xtt-gate-brand">' . $brand . '</div>';
}

function xtt_auth_close(string $mode): string
{
    return '<a class="xtt-gate-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-xtt-auth-close' : '') . ' aria-label="' . esc_attr(xtt_auth_text('close')) . '">&times;</a>';
}

function xtt_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = xtt_auth_text($key);
    }
    $colors = '--xtt-auth-c:' . xtt_member_look('brand') . ';--xtt-auth-h:' . xtt_member_look('header') . ';--xtt-auth-a:' . xtt_member_look('accent');
    return '<div class="xtt-gate xtt-gate-mode-' . esc_attr($mode) . '" data-xtt-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(XTT_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-xtt-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="xtt-gate-shade"' . ($mode === 'popup' ? ' data-xtt-auth-close' : '') . '></div>'
        . xtt_auth_frame($mode, xtt_auth_panels($state))
        . '</div>';
}

function xtt_auth_page(array $state): void
{
    if (xtt_pretty_enabled()) {
        ob_start('xtt_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(xtt_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php xtt_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(XTT_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(xtt_member_asset('css/auth.css')); ?>">
</head>
<body class="xtt-gate-page">
<?php echo xtt_auth_card('page', $state); ?>
<script src="<?php echo esc_url(xtt_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
