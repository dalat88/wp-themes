<?php

defined('ABSPATH') || exit;

function bzsa_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bzsa-idcheck-' . str_replace(array('bzsa_auth_', '_'), array('', '-'), $name);
    return '<div class="bzsa-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(bzsa_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bzsa-idcheck-eye" type="button" data-bzsa-auth-eye aria-label="' . esc_attr(bzsa_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bzsa_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bzsa-idcheck-hint">' . esc_html(bzsa_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bzsa_auth_passwords(string $first, string $second): string
{
    return bzsa_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bzsa_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bzsa_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bzsa_auth_url($view)) . '" data-bzsa-auth-go="' . esc_attr($view) . '">' . esc_html(bzsa_auth_text($label)) . '</a>';
}

function bzsa_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bzsa-idcheck-foot">' . esc_html(bzsa_auth_text($text)) . ' ' . bzsa_auth_go($view, $label) . '</p>';
}

function bzsa_auth_other(string $view, string $label): string
{
    return '<p class="bzsa-idcheck-or"><span>' . esc_html(bzsa_auth_text('or')) . '</span></p>' . bzsa_auth_go($view, $label, 'bzsa-idcheck-ghost');
}

function bzsa_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bzsa_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bzsa-idcheck-agree"><input type="checkbox" name="bzsa_auth_agree" value="1" required><span>' . esc_html(bzsa_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bzsa_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bzsa_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bzsa-idcheck-form" method="post" action="' . esc_url(bzsa_auth_url($view)) . '"' . ($otp !== '' ? ' data-bzsa-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bzsa_auth_nonce" value="' . esc_attr(wp_create_nonce('bzsa_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bzsa-idcheck-btn" type="submit">' . esc_html(bzsa_auth_text($button)) . '</button></form>';
}

function bzsa_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bzsa-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bzsa-idcheck-panel" data-bzsa-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bzsa-idcheck-title">' . esc_html(bzsa_auth_text($view . '_title')) . '</h1>'
        . '<p class="bzsa-idcheck-lead">' . esc_html(bzsa_auth_text($view . '_lead')) . '</p>'
        . '<div data-bzsa-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bzsa_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bzsa_auth_panel('setpass', $state, bzsa_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bzsa_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bzsa_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bzsa-auth-email');
    $login = bzsa_auth_form('login', $state, bzsa_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bzsa_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bzsa-idcheck-row"><label class="bzsa-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bzsa_auth_text('remember')) . '</span></label>' . bzsa_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bzsa_auth_other('code', 'code_title')
        . bzsa_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bzsa_auth_form('register', $state, bzsa_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bzsa_auth_passwords('bzsa_auth_pass', 'bzsa_auth_pass2') . bzsa_auth_agree(), 'register_button', 'register')
        : '<p class="bzsa-idcheck-alert">' . esc_html(bzsa_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bzsa-idcheck-form" data-bzsa-auth-code novalidate>'
        . '<p class="bzsa-idcheck-sent">' . esc_html(bzsa_auth_text('otp_to')) . ' <b data-bzsa-auth-to></b></p>'
        . '<input class="bzsa-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bzsa_auth_text('otp_label')) . '">'
        . '<p class="bzsa-idcheck-note" data-bzsa-auth-note role="status"></p>'
        . '<button class="bzsa-idcheck-btn" type="submit">' . esc_html(bzsa_auth_text('otp_button')) . '</button>'
        . '<p class="bzsa-idcheck-row"><button class="bzsa-idcheck-text" type="button" data-bzsa-auth-back>' . esc_html(bzsa_auth_text('otp_back')) . '</button>'
        . '<button class="bzsa-idcheck-text" type="button" data-bzsa-auth-resend>' . esc_html(bzsa_auth_text('resend')) . '</button></p></form>';
    return bzsa_auth_panel('login', $state, $login)
        . bzsa_auth_panel('register', $state, $register . bzsa_auth_foot('have_account', 'login', 'login_now'))
        . bzsa_auth_panel('code', $state, bzsa_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bzsa_auth_other('login', 'with_password') . bzsa_auth_foot('no_account', 'register', 'register_now'))
        . bzsa_auth_panel('lost', $state, bzsa_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bzsa_auth_foot('remembered', 'login', 'login_now'))
        . bzsa_auth_panel('otp', $state, $code);
}

function bzsa_auth_brand(): string
{
    $brand = bzsa_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bzsa-idcheck-brand">' . $brand . '</div>';
}

function bzsa_auth_close(string $mode): string
{
    return '<a class="bzsa-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bzsa-auth-close' : '') . ' aria-label="' . esc_attr(bzsa_auth_text('close')) . '">&times;</a>';
}

function bzsa_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bzsa_auth_text($key);
    }
    $colors = '--bzsa-auth-c:' . bzsa_member_look('brand') . ';--bzsa-auth-h:' . bzsa_member_look('header') . ';--bzsa-auth-a:' . bzsa_member_look('accent');
    return '<div class="bzsa-idcheck bzsa-idcheck-mode-' . esc_attr($mode) . '" data-bzsa-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BZSA_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bzsa-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bzsa-idcheck-shade"' . ($mode === 'popup' ? ' data-bzsa-auth-close' : '') . '></div>'
        . bzsa_auth_frame($mode, bzsa_auth_panels($state))
        . '</div>';
}

function bzsa_auth_page(array $state): void
{
    if (bzsa_pretty_enabled()) {
        ob_start('bzsa_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bzsa_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bzsa_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BZSA_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bzsa_member_asset('css/auth.css')); ?>">
</head>
<body class="bzsa-idcheck-page">
<?php echo bzsa_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bzsa_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
