<?php

defined('ABSPATH') || exit;

function bzde_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bzde-access-' . str_replace(array('bzde_auth_', '_'), array('', '-'), $name);
    return '<div class="bzde-access-field"><label for="' . esc_attr($id) . '">' . esc_html(bzde_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bzde-access-eye" type="button" data-bzde-auth-eye aria-label="' . esc_attr(bzde_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bzde_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bzde-access-hint">' . esc_html(bzde_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bzde_auth_passwords(string $first, string $second): string
{
    return bzde_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bzde_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bzde_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bzde_auth_url($view)) . '" data-bzde-auth-go="' . esc_attr($view) . '">' . esc_html(bzde_auth_text($label)) . '</a>';
}

function bzde_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bzde-access-foot">' . esc_html(bzde_auth_text($text)) . ' ' . bzde_auth_go($view, $label) . '</p>';
}

function bzde_auth_other(string $view, string $label): string
{
    return '<p class="bzde-access-or"><span>' . esc_html(bzde_auth_text('or')) . '</span></p>' . bzde_auth_go($view, $label, 'bzde-access-ghost');
}

function bzde_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bzde_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bzde-access-agree"><input type="checkbox" name="bzde_auth_agree" value="1" required><span>' . esc_html(bzde_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bzde_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bzde_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bzde-access-form" method="post" action="' . esc_url(bzde_auth_url($view)) . '"' . ($otp !== '' ? ' data-bzde-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bzde_auth_nonce" value="' . esc_attr(wp_create_nonce('bzde_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bzde-access-btn" type="submit">' . esc_html(bzde_auth_text($button)) . '</button></form>';
}

function bzde_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bzde-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bzde-access-panel" data-bzde-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bzde-access-title">' . esc_html(bzde_auth_text($view . '_title')) . '</h1>'
        . '<p class="bzde-access-lead">' . esc_html(bzde_auth_text($view . '_lead')) . '</p>'
        . '<div data-bzde-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bzde_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bzde_auth_panel('setpass', $state, bzde_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bzde_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bzde_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bzde-auth-email');
    $login = bzde_auth_form('login', $state, bzde_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bzde_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bzde-access-row"><label class="bzde-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bzde_auth_text('remember')) . '</span></label>' . bzde_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bzde_auth_other('code', 'code_title')
        . bzde_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bzde_auth_form('register', $state, bzde_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bzde_auth_passwords('bzde_auth_pass', 'bzde_auth_pass2') . bzde_auth_agree(), 'register_button', 'register')
        : '<p class="bzde-access-alert">' . esc_html(bzde_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bzde-access-form" data-bzde-auth-code novalidate>'
        . '<p class="bzde-access-sent">' . esc_html(bzde_auth_text('otp_to')) . ' <b data-bzde-auth-to></b></p>'
        . '<input class="bzde-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bzde_auth_text('otp_label')) . '">'
        . '<p class="bzde-access-note" data-bzde-auth-note role="status"></p>'
        . '<button class="bzde-access-btn" type="submit">' . esc_html(bzde_auth_text('otp_button')) . '</button>'
        . '<p class="bzde-access-row"><button class="bzde-access-text" type="button" data-bzde-auth-back>' . esc_html(bzde_auth_text('otp_back')) . '</button>'
        . '<button class="bzde-access-text" type="button" data-bzde-auth-resend>' . esc_html(bzde_auth_text('resend')) . '</button></p></form>';
    return bzde_auth_panel('login', $state, $login)
        . bzde_auth_panel('register', $state, $register . bzde_auth_foot('have_account', 'login', 'login_now'))
        . bzde_auth_panel('code', $state, bzde_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bzde_auth_other('login', 'with_password') . bzde_auth_foot('no_account', 'register', 'register_now'))
        . bzde_auth_panel('lost', $state, bzde_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bzde_auth_foot('remembered', 'login', 'login_now'))
        . bzde_auth_panel('otp', $state, $code);
}

function bzde_auth_brand(): string
{
    $brand = bzde_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bzde-access-brand">' . $brand . '</div>';
}

function bzde_auth_close(string $mode): string
{
    return '<a class="bzde-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bzde-auth-close' : '') . ' aria-label="' . esc_attr(bzde_auth_text('close')) . '">&times;</a>';
}

function bzde_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bzde_auth_text($key);
    }
    $colors = '--bzde-auth-c:' . bzde_member_look('brand') . ';--bzde-auth-h:' . bzde_member_look('header') . ';--bzde-auth-a:' . bzde_member_look('accent');
    return '<div class="bzde-access bzde-access-mode-' . esc_attr($mode) . '" data-bzde-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BZDE_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bzde-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bzde-access-shade"' . ($mode === 'popup' ? ' data-bzde-auth-close' : '') . '></div>'
        . bzde_auth_frame($mode, bzde_auth_panels($state))
        . '</div>';
}

function bzde_auth_page(array $state): void
{
    if (bzde_pretty_enabled()) {
        ob_start('bzde_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bzde_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bzde_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BZDE_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bzde_member_asset('css/auth.css')); ?>">
</head>
<body class="bzde-access-page">
<?php echo bzde_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bzde_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
