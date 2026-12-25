<?php

defined('ABSPATH') || exit;

function kzng_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kzng-lockbox-' . str_replace(array('kzng_auth_', '_'), array('', '-'), $name);
    return '<div class="kzng-lockbox-field"><label for="' . esc_attr($id) . '">' . esc_html(kzng_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kzng-lockbox-eye" type="button" data-kzng-auth-eye aria-label="' . esc_attr(kzng_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kzng_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kzng-lockbox-hint">' . esc_html(kzng_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kzng_auth_passwords(string $first, string $second): string
{
    return kzng_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kzng_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kzng_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kzng_auth_url($view)) . '" data-kzng-auth-go="' . esc_attr($view) . '">' . esc_html(kzng_auth_text($label)) . '</a>';
}

function kzng_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kzng-lockbox-foot">' . esc_html(kzng_auth_text($text)) . ' ' . kzng_auth_go($view, $label) . '</p>';
}

function kzng_auth_other(string $view, string $label): string
{
    return '<p class="kzng-lockbox-or"><span>' . esc_html(kzng_auth_text('or')) . '</span></p>' . kzng_auth_go($view, $label, 'kzng-lockbox-ghost');
}

function kzng_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kzng_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kzng-lockbox-agree"><input type="checkbox" name="kzng_auth_agree" value="1" required><span>' . esc_html(kzng_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kzng_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kzng_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kzng-lockbox-form" method="post" action="' . esc_url(kzng_auth_url($view)) . '"' . ($otp !== '' ? ' data-kzng-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kzng_auth_nonce" value="' . esc_attr(wp_create_nonce('kzng_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kzng-lockbox-btn" type="submit">' . esc_html(kzng_auth_text($button)) . '</button></form>';
}

function kzng_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kzng-lockbox-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kzng-lockbox-panel" data-kzng-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kzng-lockbox-title">' . esc_html(kzng_auth_text($view . '_title')) . '</h1>'
        . '<p class="kzng-lockbox-lead">' . esc_html(kzng_auth_text($view . '_lead')) . '</p>'
        . '<div data-kzng-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kzng_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kzng_auth_panel('setpass', $state, kzng_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kzng_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kzng_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kzng-auth-email');
    $login = kzng_auth_form('login', $state, kzng_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kzng_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kzng-lockbox-row"><label class="kzng-lockbox-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kzng_auth_text('remember')) . '</span></label>' . kzng_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kzng_auth_other('code', 'code_title')
        . kzng_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kzng_auth_form('register', $state, kzng_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kzng_auth_passwords('kzng_auth_pass', 'kzng_auth_pass2') . kzng_auth_agree(), 'register_button', 'register')
        : '<p class="kzng-lockbox-alert">' . esc_html(kzng_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kzng-lockbox-form" data-kzng-auth-code novalidate>'
        . '<p class="kzng-lockbox-sent">' . esc_html(kzng_auth_text('otp_to')) . ' <b data-kzng-auth-to></b></p>'
        . '<input class="kzng-lockbox-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kzng_auth_text('otp_label')) . '">'
        . '<p class="kzng-lockbox-note" data-kzng-auth-note role="status"></p>'
        . '<button class="kzng-lockbox-btn" type="submit">' . esc_html(kzng_auth_text('otp_button')) . '</button>'
        . '<p class="kzng-lockbox-row"><button class="kzng-lockbox-text" type="button" data-kzng-auth-back>' . esc_html(kzng_auth_text('otp_back')) . '</button>'
        . '<button class="kzng-lockbox-text" type="button" data-kzng-auth-resend>' . esc_html(kzng_auth_text('resend')) . '</button></p></form>';
    return kzng_auth_panel('login', $state, $login)
        . kzng_auth_panel('register', $state, $register . kzng_auth_foot('have_account', 'login', 'login_now'))
        . kzng_auth_panel('code', $state, kzng_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kzng_auth_other('login', 'with_password') . kzng_auth_foot('no_account', 'register', 'register_now'))
        . kzng_auth_panel('lost', $state, kzng_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kzng_auth_foot('remembered', 'login', 'login_now'))
        . kzng_auth_panel('otp', $state, $code);
}

function kzng_auth_brand(): string
{
    $brand = kzng_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kzng-lockbox-brand">' . $brand . '</div>';
}

function kzng_auth_close(string $mode): string
{
    return '<a class="kzng-lockbox-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kzng-auth-close' : '') . ' aria-label="' . esc_attr(kzng_auth_text('close')) . '">&times;</a>';
}

function kzng_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kzng_auth_text($key);
    }
    $colors = '--kzng-auth-c:' . kzng_member_look('brand') . ';--kzng-auth-h:' . kzng_member_look('header') . ';--kzng-auth-a:' . kzng_member_look('accent');
    return '<div class="kzng-lockbox kzng-lockbox-mode-' . esc_attr($mode) . '" data-kzng-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KZNG_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kzng-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kzng-lockbox-shade"' . ($mode === 'popup' ? ' data-kzng-auth-close' : '') . '></div>'
        . kzng_auth_frame($mode, kzng_auth_panels($state))
        . '</div>';
}

function kzng_auth_page(array $state): void
{
    if (kzng_pretty_enabled()) {
        ob_start('kzng_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kzng_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kzng_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KZNG_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kzng_member_asset('css/auth.css')); ?>">
</head>
<body class="kzng-lockbox-page">
<?php echo kzng_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kzng_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
