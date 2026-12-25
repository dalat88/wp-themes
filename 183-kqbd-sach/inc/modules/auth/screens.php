<?php

defined('ABSPATH') || exit;

function kzsa_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kzsa-lockbox-' . str_replace(array('kzsa_auth_', '_'), array('', '-'), $name);
    return '<div class="kzsa-lockbox-field"><label for="' . esc_attr($id) . '">' . esc_html(kzsa_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kzsa-lockbox-eye" type="button" data-kzsa-auth-eye aria-label="' . esc_attr(kzsa_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kzsa_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kzsa-lockbox-hint">' . esc_html(kzsa_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kzsa_auth_passwords(string $first, string $second): string
{
    return kzsa_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kzsa_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kzsa_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kzsa_auth_url($view)) . '" data-kzsa-auth-go="' . esc_attr($view) . '">' . esc_html(kzsa_auth_text($label)) . '</a>';
}

function kzsa_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kzsa-lockbox-foot">' . esc_html(kzsa_auth_text($text)) . ' ' . kzsa_auth_go($view, $label) . '</p>';
}

function kzsa_auth_other(string $view, string $label): string
{
    return '<p class="kzsa-lockbox-or"><span>' . esc_html(kzsa_auth_text('or')) . '</span></p>' . kzsa_auth_go($view, $label, 'kzsa-lockbox-ghost');
}

function kzsa_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kzsa_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kzsa-lockbox-agree"><input type="checkbox" name="kzsa_auth_agree" value="1" required><span>' . esc_html(kzsa_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kzsa_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kzsa_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kzsa-lockbox-form" method="post" action="' . esc_url(kzsa_auth_url($view)) . '"' . ($otp !== '' ? ' data-kzsa-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kzsa_auth_nonce" value="' . esc_attr(wp_create_nonce('kzsa_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kzsa-lockbox-btn" type="submit">' . esc_html(kzsa_auth_text($button)) . '</button></form>';
}

function kzsa_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kzsa-lockbox-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kzsa-lockbox-panel" data-kzsa-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kzsa-lockbox-title">' . esc_html(kzsa_auth_text($view . '_title')) . '</h1>'
        . '<p class="kzsa-lockbox-lead">' . esc_html(kzsa_auth_text($view . '_lead')) . '</p>'
        . '<div data-kzsa-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kzsa_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kzsa_auth_panel('setpass', $state, kzsa_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kzsa_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kzsa_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kzsa-auth-email');
    $login = kzsa_auth_form('login', $state, kzsa_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kzsa_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kzsa-lockbox-row"><label class="kzsa-lockbox-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kzsa_auth_text('remember')) . '</span></label>' . kzsa_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kzsa_auth_other('code', 'code_title')
        . kzsa_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kzsa_auth_form('register', $state, kzsa_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kzsa_auth_passwords('kzsa_auth_pass', 'kzsa_auth_pass2') . kzsa_auth_agree(), 'register_button', 'register')
        : '<p class="kzsa-lockbox-alert">' . esc_html(kzsa_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kzsa-lockbox-form" data-kzsa-auth-code novalidate>'
        . '<p class="kzsa-lockbox-sent">' . esc_html(kzsa_auth_text('otp_to')) . ' <b data-kzsa-auth-to></b></p>'
        . '<input class="kzsa-lockbox-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kzsa_auth_text('otp_label')) . '">'
        . '<p class="kzsa-lockbox-note" data-kzsa-auth-note role="status"></p>'
        . '<button class="kzsa-lockbox-btn" type="submit">' . esc_html(kzsa_auth_text('otp_button')) . '</button>'
        . '<p class="kzsa-lockbox-row"><button class="kzsa-lockbox-text" type="button" data-kzsa-auth-back>' . esc_html(kzsa_auth_text('otp_back')) . '</button>'
        . '<button class="kzsa-lockbox-text" type="button" data-kzsa-auth-resend>' . esc_html(kzsa_auth_text('resend')) . '</button></p></form>';
    return kzsa_auth_panel('login', $state, $login)
        . kzsa_auth_panel('register', $state, $register . kzsa_auth_foot('have_account', 'login', 'login_now'))
        . kzsa_auth_panel('code', $state, kzsa_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kzsa_auth_other('login', 'with_password') . kzsa_auth_foot('no_account', 'register', 'register_now'))
        . kzsa_auth_panel('lost', $state, kzsa_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kzsa_auth_foot('remembered', 'login', 'login_now'))
        . kzsa_auth_panel('otp', $state, $code);
}

function kzsa_auth_brand(): string
{
    $brand = kzsa_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kzsa-lockbox-brand">' . $brand . '</div>';
}

function kzsa_auth_close(string $mode): string
{
    return '<a class="kzsa-lockbox-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kzsa-auth-close' : '') . ' aria-label="' . esc_attr(kzsa_auth_text('close')) . '">&times;</a>';
}

function kzsa_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kzsa_auth_text($key);
    }
    $colors = '--kzsa-auth-c:' . kzsa_member_look('brand') . ';--kzsa-auth-h:' . kzsa_member_look('header') . ';--kzsa-auth-a:' . kzsa_member_look('accent');
    return '<div class="kzsa-lockbox kzsa-lockbox-mode-' . esc_attr($mode) . '" data-kzsa-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KZSA_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kzsa-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kzsa-lockbox-shade"' . ($mode === 'popup' ? ' data-kzsa-auth-close' : '') . '></div>'
        . kzsa_auth_frame($mode, kzsa_auth_panels($state))
        . '</div>';
}

function kzsa_auth_page(array $state): void
{
    if (kzsa_pretty_enabled()) {
        ob_start('kzsa_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kzsa_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kzsa_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KZSA_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kzsa_member_asset('css/auth.css')); ?>">
</head>
<body class="kzsa-lockbox-page">
<?php echo kzsa_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kzsa_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
