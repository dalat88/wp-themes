<?php

defined('ABSPATH') || exit;

function kzho_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kzho-passport-' . str_replace(array('kzho_auth_', '_'), array('', '-'), $name);
    return '<div class="kzho-passport-field"><label for="' . esc_attr($id) . '">' . esc_html(kzho_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kzho-passport-eye" type="button" data-kzho-auth-eye aria-label="' . esc_attr(kzho_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kzho_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kzho-passport-hint">' . esc_html(kzho_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kzho_auth_passwords(string $first, string $second): string
{
    return kzho_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kzho_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kzho_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kzho_auth_url($view)) . '" data-kzho-auth-go="' . esc_attr($view) . '">' . esc_html(kzho_auth_text($label)) . '</a>';
}

function kzho_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kzho-passport-foot">' . esc_html(kzho_auth_text($text)) . ' ' . kzho_auth_go($view, $label) . '</p>';
}

function kzho_auth_other(string $view, string $label): string
{
    return '<p class="kzho-passport-or"><span>' . esc_html(kzho_auth_text('or')) . '</span></p>' . kzho_auth_go($view, $label, 'kzho-passport-ghost');
}

function kzho_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kzho_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kzho-passport-agree"><input type="checkbox" name="kzho_auth_agree" value="1" required><span>' . esc_html(kzho_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kzho_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kzho_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kzho-passport-form" method="post" action="' . esc_url(kzho_auth_url($view)) . '"' . ($otp !== '' ? ' data-kzho-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kzho_auth_nonce" value="' . esc_attr(wp_create_nonce('kzho_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kzho-passport-btn" type="submit">' . esc_html(kzho_auth_text($button)) . '</button></form>';
}

function kzho_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kzho-passport-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kzho-passport-panel" data-kzho-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kzho-passport-title">' . esc_html(kzho_auth_text($view . '_title')) . '</h1>'
        . '<p class="kzho-passport-lead">' . esc_html(kzho_auth_text($view . '_lead')) . '</p>'
        . '<div data-kzho-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kzho_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kzho_auth_panel('setpass', $state, kzho_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kzho_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kzho_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kzho-auth-email');
    $login = kzho_auth_form('login', $state, kzho_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kzho_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kzho-passport-row"><label class="kzho-passport-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kzho_auth_text('remember')) . '</span></label>' . kzho_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kzho_auth_other('code', 'code_title')
        . kzho_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kzho_auth_form('register', $state, kzho_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kzho_auth_passwords('kzho_auth_pass', 'kzho_auth_pass2') . kzho_auth_agree(), 'register_button', 'register')
        : '<p class="kzho-passport-alert">' . esc_html(kzho_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kzho-passport-form" data-kzho-auth-code novalidate>'
        . '<p class="kzho-passport-sent">' . esc_html(kzho_auth_text('otp_to')) . ' <b data-kzho-auth-to></b></p>'
        . '<input class="kzho-passport-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kzho_auth_text('otp_label')) . '">'
        . '<p class="kzho-passport-note" data-kzho-auth-note role="status"></p>'
        . '<button class="kzho-passport-btn" type="submit">' . esc_html(kzho_auth_text('otp_button')) . '</button>'
        . '<p class="kzho-passport-row"><button class="kzho-passport-text" type="button" data-kzho-auth-back>' . esc_html(kzho_auth_text('otp_back')) . '</button>'
        . '<button class="kzho-passport-text" type="button" data-kzho-auth-resend>' . esc_html(kzho_auth_text('resend')) . '</button></p></form>';
    return kzho_auth_panel('login', $state, $login)
        . kzho_auth_panel('register', $state, $register . kzho_auth_foot('have_account', 'login', 'login_now'))
        . kzho_auth_panel('code', $state, kzho_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kzho_auth_other('login', 'with_password') . kzho_auth_foot('no_account', 'register', 'register_now'))
        . kzho_auth_panel('lost', $state, kzho_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kzho_auth_foot('remembered', 'login', 'login_now'))
        . kzho_auth_panel('otp', $state, $code);
}

function kzho_auth_brand(): string
{
    $brand = kzho_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kzho-passport-brand">' . $brand . '</div>';
}

function kzho_auth_close(string $mode): string
{
    return '<a class="kzho-passport-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kzho-auth-close' : '') . ' aria-label="' . esc_attr(kzho_auth_text('close')) . '">&times;</a>';
}

function kzho_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kzho_auth_text($key);
    }
    $colors = '--kzho-auth-c:' . kzho_member_look('brand') . ';--kzho-auth-h:' . kzho_member_look('header') . ';--kzho-auth-a:' . kzho_member_look('accent');
    return '<div class="kzho-passport kzho-passport-mode-' . esc_attr($mode) . '" data-kzho-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KZHO_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kzho-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kzho-passport-shade"' . ($mode === 'popup' ? ' data-kzho-auth-close' : '') . '></div>'
        . kzho_auth_frame($mode, kzho_auth_panels($state))
        . '</div>';
}

function kzho_auth_page(array $state): void
{
    if (kzho_pretty_enabled()) {
        ob_start('kzho_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kzho_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kzho_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KZHO_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kzho_member_asset('css/auth.css')); ?>">
</head>
<body class="kzho-passport-page">
<?php echo kzho_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kzho_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
