<?php

defined('ABSPATH') || exit;

function bznh_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bznh-passport-' . str_replace(array('bznh_auth_', '_'), array('', '-'), $name);
    return '<div class="bznh-passport-field"><label for="' . esc_attr($id) . '">' . esc_html(bznh_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bznh-passport-eye" type="button" data-bznh-auth-eye aria-label="' . esc_attr(bznh_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bznh_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bznh-passport-hint">' . esc_html(bznh_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bznh_auth_passwords(string $first, string $second): string
{
    return bznh_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bznh_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bznh_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bznh_auth_url($view)) . '" data-bznh-auth-go="' . esc_attr($view) . '">' . esc_html(bznh_auth_text($label)) . '</a>';
}

function bznh_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bznh-passport-foot">' . esc_html(bznh_auth_text($text)) . ' ' . bznh_auth_go($view, $label) . '</p>';
}

function bznh_auth_other(string $view, string $label): string
{
    return '<p class="bznh-passport-or"><span>' . esc_html(bznh_auth_text('or')) . '</span></p>' . bznh_auth_go($view, $label, 'bznh-passport-ghost');
}

function bznh_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bznh_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bznh-passport-agree"><input type="checkbox" name="bznh_auth_agree" value="1" required><span>' . esc_html(bznh_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bznh_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bznh_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bznh-passport-form" method="post" action="' . esc_url(bznh_auth_url($view)) . '"' . ($otp !== '' ? ' data-bznh-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bznh_auth_nonce" value="' . esc_attr(wp_create_nonce('bznh_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bznh-passport-btn" type="submit">' . esc_html(bznh_auth_text($button)) . '</button></form>';
}

function bznh_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bznh-passport-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bznh-passport-panel" data-bznh-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bznh-passport-title">' . esc_html(bznh_auth_text($view . '_title')) . '</h1>'
        . '<p class="bznh-passport-lead">' . esc_html(bznh_auth_text($view . '_lead')) . '</p>'
        . '<div data-bznh-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bznh_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bznh_auth_panel('setpass', $state, bznh_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bznh_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bznh_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bznh-auth-email');
    $login = bznh_auth_form('login', $state, bznh_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bznh_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bznh-passport-row"><label class="bznh-passport-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bznh_auth_text('remember')) . '</span></label>' . bznh_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bznh_auth_other('code', 'code_title')
        . bznh_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bznh_auth_form('register', $state, bznh_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bznh_auth_passwords('bznh_auth_pass', 'bznh_auth_pass2') . bznh_auth_agree(), 'register_button', 'register')
        : '<p class="bznh-passport-alert">' . esc_html(bznh_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bznh-passport-form" data-bznh-auth-code novalidate>'
        . '<p class="bznh-passport-sent">' . esc_html(bznh_auth_text('otp_to')) . ' <b data-bznh-auth-to></b></p>'
        . '<input class="bznh-passport-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bznh_auth_text('otp_label')) . '">'
        . '<p class="bznh-passport-note" data-bznh-auth-note role="status"></p>'
        . '<button class="bznh-passport-btn" type="submit">' . esc_html(bznh_auth_text('otp_button')) . '</button>'
        . '<p class="bznh-passport-row"><button class="bznh-passport-text" type="button" data-bznh-auth-back>' . esc_html(bznh_auth_text('otp_back')) . '</button>'
        . '<button class="bznh-passport-text" type="button" data-bznh-auth-resend>' . esc_html(bznh_auth_text('resend')) . '</button></p></form>';
    return bznh_auth_panel('login', $state, $login)
        . bznh_auth_panel('register', $state, $register . bznh_auth_foot('have_account', 'login', 'login_now'))
        . bznh_auth_panel('code', $state, bznh_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bznh_auth_other('login', 'with_password') . bznh_auth_foot('no_account', 'register', 'register_now'))
        . bznh_auth_panel('lost', $state, bznh_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bznh_auth_foot('remembered', 'login', 'login_now'))
        . bznh_auth_panel('otp', $state, $code);
}

function bznh_auth_brand(): string
{
    $brand = bznh_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bznh-passport-brand">' . $brand . '</div>';
}

function bznh_auth_close(string $mode): string
{
    return '<a class="bznh-passport-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bznh-auth-close' : '') . ' aria-label="' . esc_attr(bznh_auth_text('close')) . '">&times;</a>';
}

function bznh_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bznh_auth_text($key);
    }
    $colors = '--bznh-auth-c:' . bznh_member_look('brand') . ';--bznh-auth-h:' . bznh_member_look('header') . ';--bznh-auth-a:' . bznh_member_look('accent');
    return '<div class="bznh-passport bznh-passport-mode-' . esc_attr($mode) . '" data-bznh-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BZNH_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bznh-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bznh-passport-shade"' . ($mode === 'popup' ? ' data-bznh-auth-close' : '') . '></div>'
        . bznh_auth_frame($mode, bznh_auth_panels($state))
        . '</div>';
}

function bznh_auth_page(array $state): void
{
    if (bznh_pretty_enabled()) {
        ob_start('bznh_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bznh_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bznh_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BZNH_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bznh_member_asset('css/auth.css')); ?>">
</head>
<body class="bznh-passport-page">
<?php echo bznh_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bznh_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
