<?php

defined('ABSPATH') || exit;

function skt_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'skt-portal-' . str_replace(array('skt_auth_', '_'), array('', '-'), $name);
    return '<div class="skt-portal-field"><label for="' . esc_attr($id) . '">' . esc_html(skt_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="skt-portal-eye" type="button" data-skt-auth-eye aria-label="' . esc_attr(skt_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(skt_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="skt-portal-hint">' . esc_html(skt_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function skt_auth_passwords(string $first, string $second): string
{
    return skt_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . skt_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function skt_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(skt_auth_url($view)) . '" data-skt-auth-go="' . esc_attr($view) . '">' . esc_html(skt_auth_text($label)) . '</a>';
}

function skt_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="skt-portal-foot">' . esc_html(skt_auth_text($text)) . ' ' . skt_auth_go($view, $label) . '</p>';
}

function skt_auth_other(string $view, string $label): string
{
    return '<p class="skt-portal-or"><span>' . esc_html(skt_auth_text('or')) . '</span></p>' . skt_auth_go($view, $label, 'skt-portal-ghost');
}

function skt_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(skt_auth_text($label)) . '</a>';
        }
    }
    return '<label class="skt-portal-agree"><input type="checkbox" name="skt_auth_agree" value="1" required><span>' . esc_html(skt_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(skt_auth_text('and')) . ' ', $links) . '</span></label>';
}

function skt_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="skt-portal-form" method="post" action="' . esc_url(skt_auth_url($view)) . '"' . ($otp !== '' ? ' data-skt-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="skt_auth_nonce" value="' . esc_attr(wp_create_nonce('skt_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="skt-portal-btn" type="submit">' . esc_html(skt_auth_text($button)) . '</button></form>';
}

function skt_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="skt-portal-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="skt-portal-panel" data-skt-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="skt-portal-title">' . esc_html(skt_auth_text($view . '_title')) . '</h1>'
        . '<p class="skt-portal-lead">' . esc_html(skt_auth_text($view . '_lead')) . '</p>'
        . '<div data-skt-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function skt_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return skt_auth_panel('setpass', $state, skt_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . skt_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => skt_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-skt-auth-email');
    $login = skt_auth_form('login', $state, skt_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . skt_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="skt-portal-row"><label class="skt-portal-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(skt_auth_text('remember')) . '</span></label>' . skt_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . skt_auth_other('code', 'code_title')
        . skt_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? skt_auth_form('register', $state, skt_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . skt_auth_passwords('skt_auth_pass', 'skt_auth_pass2') . skt_auth_agree(), 'register_button', 'register')
        : '<p class="skt-portal-alert">' . esc_html(skt_auth_text('registration_closed')) . '</p>';
    $code = '<form class="skt-portal-form" data-skt-auth-code novalidate>'
        . '<p class="skt-portal-sent">' . esc_html(skt_auth_text('otp_to')) . ' <b data-skt-auth-to></b></p>'
        . '<input class="skt-portal-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(skt_auth_text('otp_label')) . '">'
        . '<p class="skt-portal-note" data-skt-auth-note role="status"></p>'
        . '<button class="skt-portal-btn" type="submit">' . esc_html(skt_auth_text('otp_button')) . '</button>'
        . '<p class="skt-portal-row"><button class="skt-portal-text" type="button" data-skt-auth-back>' . esc_html(skt_auth_text('otp_back')) . '</button>'
        . '<button class="skt-portal-text" type="button" data-skt-auth-resend>' . esc_html(skt_auth_text('resend')) . '</button></p></form>';
    return skt_auth_panel('login', $state, $login)
        . skt_auth_panel('register', $state, $register . skt_auth_foot('have_account', 'login', 'login_now'))
        . skt_auth_panel('code', $state, skt_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . skt_auth_other('login', 'with_password') . skt_auth_foot('no_account', 'register', 'register_now'))
        . skt_auth_panel('lost', $state, skt_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . skt_auth_foot('remembered', 'login', 'login_now'))
        . skt_auth_panel('otp', $state, $code);
}

function skt_auth_brand(): string
{
    $brand = skt_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="skt-portal-brand">' . $brand . '</div>';
}

function skt_auth_close(string $mode): string
{
    return '<a class="skt-portal-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-skt-auth-close' : '') . ' aria-label="' . esc_attr(skt_auth_text('close')) . '">&times;</a>';
}

function skt_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = skt_auth_text($key);
    }
    $colors = '--skt-auth-c:' . skt_member_look('brand') . ';--skt-auth-h:' . skt_member_look('header') . ';--skt-auth-a:' . skt_member_look('accent');
    return '<div class="skt-portal skt-portal-mode-' . esc_attr($mode) . '" data-skt-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SKT_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-skt-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="skt-portal-shade"' . ($mode === 'popup' ? ' data-skt-auth-close' : '') . '></div>'
        . skt_auth_frame($mode, skt_auth_panels($state))
        . '</div>';
}

function skt_auth_page(array $state): void
{
    if (skt_pretty_enabled()) {
        ob_start('skt_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(skt_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php skt_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SKT_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(skt_member_asset('css/auth.css')); ?>">
</head>
<body class="skt-portal-page">
<?php echo skt_auth_card('page', $state); ?>
<script src="<?php echo esc_url(skt_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
