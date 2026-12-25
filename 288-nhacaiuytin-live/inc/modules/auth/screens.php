<?php

defined('ABSPATH') || exit;

function utlv_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'utlv-idcheck-' . str_replace(array('utlv_auth_', '_'), array('', '-'), $name);
    return '<div class="utlv-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(utlv_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="utlv-idcheck-eye" type="button" data-utlv-auth-eye aria-label="' . esc_attr(utlv_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(utlv_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="utlv-idcheck-hint">' . esc_html(utlv_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function utlv_auth_passwords(string $first, string $second): string
{
    return utlv_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . utlv_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function utlv_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(utlv_auth_url($view)) . '" data-utlv-auth-go="' . esc_attr($view) . '">' . esc_html(utlv_auth_text($label)) . '</a>';
}

function utlv_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="utlv-idcheck-foot">' . esc_html(utlv_auth_text($text)) . ' ' . utlv_auth_go($view, $label) . '</p>';
}

function utlv_auth_other(string $view, string $label): string
{
    return '<p class="utlv-idcheck-or"><span>' . esc_html(utlv_auth_text('or')) . '</span></p>' . utlv_auth_go($view, $label, 'utlv-idcheck-ghost');
}

function utlv_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(utlv_auth_text($label)) . '</a>';
        }
    }
    return '<label class="utlv-idcheck-agree"><input type="checkbox" name="utlv_auth_agree" value="1" required><span>' . esc_html(utlv_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(utlv_auth_text('and')) . ' ', $links) . '</span></label>';
}

function utlv_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="utlv-idcheck-form" method="post" action="' . esc_url(utlv_auth_url($view)) . '"' . ($otp !== '' ? ' data-utlv-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="utlv_auth_nonce" value="' . esc_attr(wp_create_nonce('utlv_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="utlv-idcheck-btn" type="submit">' . esc_html(utlv_auth_text($button)) . '</button></form>';
}

function utlv_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="utlv-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="utlv-idcheck-panel" data-utlv-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="utlv-idcheck-title">' . esc_html(utlv_auth_text($view . '_title')) . '</h1>'
        . '<p class="utlv-idcheck-lead">' . esc_html(utlv_auth_text($view . '_lead')) . '</p>'
        . '<div data-utlv-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function utlv_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return utlv_auth_panel('setpass', $state, utlv_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . utlv_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => utlv_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-utlv-auth-email');
    $login = utlv_auth_form('login', $state, utlv_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . utlv_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="utlv-idcheck-row"><label class="utlv-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(utlv_auth_text('remember')) . '</span></label>' . utlv_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . utlv_auth_other('code', 'code_title')
        . utlv_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? utlv_auth_form('register', $state, utlv_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . utlv_auth_passwords('utlv_auth_pass', 'utlv_auth_pass2') . utlv_auth_agree(), 'register_button', 'register')
        : '<p class="utlv-idcheck-alert">' . esc_html(utlv_auth_text('registration_closed')) . '</p>';
    $code = '<form class="utlv-idcheck-form" data-utlv-auth-code novalidate>'
        . '<p class="utlv-idcheck-sent">' . esc_html(utlv_auth_text('otp_to')) . ' <b data-utlv-auth-to></b></p>'
        . '<input class="utlv-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(utlv_auth_text('otp_label')) . '">'
        . '<p class="utlv-idcheck-note" data-utlv-auth-note role="status"></p>'
        . '<button class="utlv-idcheck-btn" type="submit">' . esc_html(utlv_auth_text('otp_button')) . '</button>'
        . '<p class="utlv-idcheck-row"><button class="utlv-idcheck-text" type="button" data-utlv-auth-back>' . esc_html(utlv_auth_text('otp_back')) . '</button>'
        . '<button class="utlv-idcheck-text" type="button" data-utlv-auth-resend>' . esc_html(utlv_auth_text('resend')) . '</button></p></form>';
    return utlv_auth_panel('login', $state, $login)
        . utlv_auth_panel('register', $state, $register . utlv_auth_foot('have_account', 'login', 'login_now'))
        . utlv_auth_panel('code', $state, utlv_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . utlv_auth_other('login', 'with_password') . utlv_auth_foot('no_account', 'register', 'register_now'))
        . utlv_auth_panel('lost', $state, utlv_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . utlv_auth_foot('remembered', 'login', 'login_now'))
        . utlv_auth_panel('otp', $state, $code);
}

function utlv_auth_brand(): string
{
    $brand = utlv_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="utlv-idcheck-brand">' . $brand . '</div>';
}

function utlv_auth_close(string $mode): string
{
    return '<a class="utlv-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-utlv-auth-close' : '') . ' aria-label="' . esc_attr(utlv_auth_text('close')) . '">&times;</a>';
}

function utlv_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = utlv_auth_text($key);
    }
    $colors = '--utlv-auth-c:' . utlv_member_look('brand') . ';--utlv-auth-h:' . utlv_member_look('header') . ';--utlv-auth-a:' . utlv_member_look('accent');
    return '<div class="utlv-idcheck utlv-idcheck-mode-' . esc_attr($mode) . '" data-utlv-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(UTLV_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-utlv-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="utlv-idcheck-shade"' . ($mode === 'popup' ? ' data-utlv-auth-close' : '') . '></div>'
        . utlv_auth_frame($mode, utlv_auth_panels($state))
        . '</div>';
}

function utlv_auth_page(array $state): void
{
    if (utlv_pretty_enabled()) {
        ob_start('utlv_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(utlv_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php utlv_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(UTLV_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(utlv_member_asset('css/auth.css')); ?>">
</head>
<body class="utlv-idcheck-page">
<?php echo utlv_auth_card('page', $state); ?>
<script src="<?php echo esc_url(utlv_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
