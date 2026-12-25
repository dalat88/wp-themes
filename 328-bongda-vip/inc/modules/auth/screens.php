<?php

defined('ABSPATH') || exit;

function bzvi_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bzvi-access-' . str_replace(array('bzvi_auth_', '_'), array('', '-'), $name);
    return '<div class="bzvi-access-field"><label for="' . esc_attr($id) . '">' . esc_html(bzvi_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bzvi-access-eye" type="button" data-bzvi-auth-eye aria-label="' . esc_attr(bzvi_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bzvi_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bzvi-access-hint">' . esc_html(bzvi_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bzvi_auth_passwords(string $first, string $second): string
{
    return bzvi_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bzvi_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bzvi_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bzvi_auth_url($view)) . '" data-bzvi-auth-go="' . esc_attr($view) . '">' . esc_html(bzvi_auth_text($label)) . '</a>';
}

function bzvi_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bzvi-access-foot">' . esc_html(bzvi_auth_text($text)) . ' ' . bzvi_auth_go($view, $label) . '</p>';
}

function bzvi_auth_other(string $view, string $label): string
{
    return '<p class="bzvi-access-or"><span>' . esc_html(bzvi_auth_text('or')) . '</span></p>' . bzvi_auth_go($view, $label, 'bzvi-access-ghost');
}

function bzvi_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bzvi_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bzvi-access-agree"><input type="checkbox" name="bzvi_auth_agree" value="1" required><span>' . esc_html(bzvi_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bzvi_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bzvi_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bzvi-access-form" method="post" action="' . esc_url(bzvi_auth_url($view)) . '"' . ($otp !== '' ? ' data-bzvi-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bzvi_auth_nonce" value="' . esc_attr(wp_create_nonce('bzvi_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bzvi-access-btn" type="submit">' . esc_html(bzvi_auth_text($button)) . '</button></form>';
}

function bzvi_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bzvi-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bzvi-access-panel" data-bzvi-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bzvi-access-title">' . esc_html(bzvi_auth_text($view . '_title')) . '</h1>'
        . '<p class="bzvi-access-lead">' . esc_html(bzvi_auth_text($view . '_lead')) . '</p>'
        . '<div data-bzvi-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bzvi_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bzvi_auth_panel('setpass', $state, bzvi_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bzvi_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bzvi_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bzvi-auth-email');
    $login = bzvi_auth_form('login', $state, bzvi_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bzvi_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bzvi-access-row"><label class="bzvi-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bzvi_auth_text('remember')) . '</span></label>' . bzvi_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bzvi_auth_other('code', 'code_title')
        . bzvi_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bzvi_auth_form('register', $state, bzvi_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bzvi_auth_passwords('bzvi_auth_pass', 'bzvi_auth_pass2') . bzvi_auth_agree(), 'register_button', 'register')
        : '<p class="bzvi-access-alert">' . esc_html(bzvi_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bzvi-access-form" data-bzvi-auth-code novalidate>'
        . '<p class="bzvi-access-sent">' . esc_html(bzvi_auth_text('otp_to')) . ' <b data-bzvi-auth-to></b></p>'
        . '<input class="bzvi-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bzvi_auth_text('otp_label')) . '">'
        . '<p class="bzvi-access-note" data-bzvi-auth-note role="status"></p>'
        . '<button class="bzvi-access-btn" type="submit">' . esc_html(bzvi_auth_text('otp_button')) . '</button>'
        . '<p class="bzvi-access-row"><button class="bzvi-access-text" type="button" data-bzvi-auth-back>' . esc_html(bzvi_auth_text('otp_back')) . '</button>'
        . '<button class="bzvi-access-text" type="button" data-bzvi-auth-resend>' . esc_html(bzvi_auth_text('resend')) . '</button></p></form>';
    return bzvi_auth_panel('login', $state, $login)
        . bzvi_auth_panel('register', $state, $register . bzvi_auth_foot('have_account', 'login', 'login_now'))
        . bzvi_auth_panel('code', $state, bzvi_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bzvi_auth_other('login', 'with_password') . bzvi_auth_foot('no_account', 'register', 'register_now'))
        . bzvi_auth_panel('lost', $state, bzvi_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bzvi_auth_foot('remembered', 'login', 'login_now'))
        . bzvi_auth_panel('otp', $state, $code);
}

function bzvi_auth_brand(): string
{
    $brand = bzvi_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bzvi-access-brand">' . $brand . '</div>';
}

function bzvi_auth_close(string $mode): string
{
    return '<a class="bzvi-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bzvi-auth-close' : '') . ' aria-label="' . esc_attr(bzvi_auth_text('close')) . '">&times;</a>';
}

function bzvi_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bzvi_auth_text($key);
    }
    $colors = '--bzvi-auth-c:' . bzvi_member_look('brand') . ';--bzvi-auth-h:' . bzvi_member_look('header') . ';--bzvi-auth-a:' . bzvi_member_look('accent');
    return '<div class="bzvi-access bzvi-access-mode-' . esc_attr($mode) . '" data-bzvi-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BZVI_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bzvi-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bzvi-access-shade"' . ($mode === 'popup' ? ' data-bzvi-auth-close' : '') . '></div>'
        . bzvi_auth_frame($mode, bzvi_auth_panels($state))
        . '</div>';
}

function bzvi_auth_page(array $state): void
{
    if (bzvi_pretty_enabled()) {
        ob_start('bzvi_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bzvi_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bzvi_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BZVI_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bzvi_member_asset('css/auth.css')); ?>">
</head>
<body class="bzvi-access-page">
<?php echo bzvi_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bzvi_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
