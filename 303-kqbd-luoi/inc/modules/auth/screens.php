<?php

defined('ABSPATH') || exit;

function kzlu_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kzlu-passport-' . str_replace(array('kzlu_auth_', '_'), array('', '-'), $name);
    return '<div class="kzlu-passport-field"><label for="' . esc_attr($id) . '">' . esc_html(kzlu_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kzlu-passport-eye" type="button" data-kzlu-auth-eye aria-label="' . esc_attr(kzlu_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kzlu_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kzlu-passport-hint">' . esc_html(kzlu_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kzlu_auth_passwords(string $first, string $second): string
{
    return kzlu_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kzlu_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kzlu_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kzlu_auth_url($view)) . '" data-kzlu-auth-go="' . esc_attr($view) . '">' . esc_html(kzlu_auth_text($label)) . '</a>';
}

function kzlu_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kzlu-passport-foot">' . esc_html(kzlu_auth_text($text)) . ' ' . kzlu_auth_go($view, $label) . '</p>';
}

function kzlu_auth_other(string $view, string $label): string
{
    return '<p class="kzlu-passport-or"><span>' . esc_html(kzlu_auth_text('or')) . '</span></p>' . kzlu_auth_go($view, $label, 'kzlu-passport-ghost');
}

function kzlu_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kzlu_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kzlu-passport-agree"><input type="checkbox" name="kzlu_auth_agree" value="1" required><span>' . esc_html(kzlu_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kzlu_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kzlu_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kzlu-passport-form" method="post" action="' . esc_url(kzlu_auth_url($view)) . '"' . ($otp !== '' ? ' data-kzlu-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kzlu_auth_nonce" value="' . esc_attr(wp_create_nonce('kzlu_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kzlu-passport-btn" type="submit">' . esc_html(kzlu_auth_text($button)) . '</button></form>';
}

function kzlu_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kzlu-passport-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kzlu-passport-panel" data-kzlu-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kzlu-passport-title">' . esc_html(kzlu_auth_text($view . '_title')) . '</h1>'
        . '<p class="kzlu-passport-lead">' . esc_html(kzlu_auth_text($view . '_lead')) . '</p>'
        . '<div data-kzlu-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kzlu_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kzlu_auth_panel('setpass', $state, kzlu_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kzlu_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kzlu_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kzlu-auth-email');
    $login = kzlu_auth_form('login', $state, kzlu_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kzlu_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kzlu-passport-row"><label class="kzlu-passport-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kzlu_auth_text('remember')) . '</span></label>' . kzlu_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kzlu_auth_other('code', 'code_title')
        . kzlu_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kzlu_auth_form('register', $state, kzlu_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kzlu_auth_passwords('kzlu_auth_pass', 'kzlu_auth_pass2') . kzlu_auth_agree(), 'register_button', 'register')
        : '<p class="kzlu-passport-alert">' . esc_html(kzlu_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kzlu-passport-form" data-kzlu-auth-code novalidate>'
        . '<p class="kzlu-passport-sent">' . esc_html(kzlu_auth_text('otp_to')) . ' <b data-kzlu-auth-to></b></p>'
        . '<input class="kzlu-passport-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kzlu_auth_text('otp_label')) . '">'
        . '<p class="kzlu-passport-note" data-kzlu-auth-note role="status"></p>'
        . '<button class="kzlu-passport-btn" type="submit">' . esc_html(kzlu_auth_text('otp_button')) . '</button>'
        . '<p class="kzlu-passport-row"><button class="kzlu-passport-text" type="button" data-kzlu-auth-back>' . esc_html(kzlu_auth_text('otp_back')) . '</button>'
        . '<button class="kzlu-passport-text" type="button" data-kzlu-auth-resend>' . esc_html(kzlu_auth_text('resend')) . '</button></p></form>';
    return kzlu_auth_panel('login', $state, $login)
        . kzlu_auth_panel('register', $state, $register . kzlu_auth_foot('have_account', 'login', 'login_now'))
        . kzlu_auth_panel('code', $state, kzlu_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kzlu_auth_other('login', 'with_password') . kzlu_auth_foot('no_account', 'register', 'register_now'))
        . kzlu_auth_panel('lost', $state, kzlu_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kzlu_auth_foot('remembered', 'login', 'login_now'))
        . kzlu_auth_panel('otp', $state, $code);
}

function kzlu_auth_brand(): string
{
    $brand = kzlu_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kzlu-passport-brand">' . $brand . '</div>';
}

function kzlu_auth_close(string $mode): string
{
    return '<a class="kzlu-passport-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kzlu-auth-close' : '') . ' aria-label="' . esc_attr(kzlu_auth_text('close')) . '">&times;</a>';
}

function kzlu_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kzlu_auth_text($key);
    }
    $colors = '--kzlu-auth-c:' . kzlu_member_look('brand') . ';--kzlu-auth-h:' . kzlu_member_look('header') . ';--kzlu-auth-a:' . kzlu_member_look('accent');
    return '<div class="kzlu-passport kzlu-passport-mode-' . esc_attr($mode) . '" data-kzlu-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KZLU_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kzlu-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kzlu-passport-shade"' . ($mode === 'popup' ? ' data-kzlu-auth-close' : '') . '></div>'
        . kzlu_auth_frame($mode, kzlu_auth_panels($state))
        . '</div>';
}

function kzlu_auth_page(array $state): void
{
    if (kzlu_pretty_enabled()) {
        ob_start('kzlu_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kzlu_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kzlu_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KZLU_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kzlu_member_asset('css/auth.css')); ?>">
</head>
<body class="kzlu-passport-page">
<?php echo kzlu_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kzlu_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
