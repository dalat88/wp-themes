<?php

defined('ABSPATH') || exit;

function ckpr_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ckpr-gateway-' . str_replace(array('ckpr_auth_', '_'), array('', '-'), $name);
    return '<div class="ckpr-gateway-field"><label for="' . esc_attr($id) . '">' . esc_html(ckpr_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ckpr-gateway-eye" type="button" data-ckpr-auth-eye aria-label="' . esc_attr(ckpr_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ckpr_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ckpr-gateway-hint">' . esc_html(ckpr_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ckpr_auth_passwords(string $first, string $second): string
{
    return ckpr_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ckpr_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ckpr_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ckpr_auth_url($view)) . '" data-ckpr-auth-go="' . esc_attr($view) . '">' . esc_html(ckpr_auth_text($label)) . '</a>';
}

function ckpr_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ckpr-gateway-foot">' . esc_html(ckpr_auth_text($text)) . ' ' . ckpr_auth_go($view, $label) . '</p>';
}

function ckpr_auth_other(string $view, string $label): string
{
    return '<p class="ckpr-gateway-or"><span>' . esc_html(ckpr_auth_text('or')) . '</span></p>' . ckpr_auth_go($view, $label, 'ckpr-gateway-ghost');
}

function ckpr_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ckpr_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ckpr-gateway-agree"><input type="checkbox" name="ckpr_auth_agree" value="1" required><span>' . esc_html(ckpr_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ckpr_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ckpr_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ckpr-gateway-form" method="post" action="' . esc_url(ckpr_auth_url($view)) . '"' . ($otp !== '' ? ' data-ckpr-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ckpr_auth_nonce" value="' . esc_attr(wp_create_nonce('ckpr_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ckpr-gateway-btn" type="submit">' . esc_html(ckpr_auth_text($button)) . '</button></form>';
}

function ckpr_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ckpr-gateway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ckpr-gateway-panel" data-ckpr-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ckpr-gateway-title">' . esc_html(ckpr_auth_text($view . '_title')) . '</h1>'
        . '<p class="ckpr-gateway-lead">' . esc_html(ckpr_auth_text($view . '_lead')) . '</p>'
        . '<div data-ckpr-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ckpr_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ckpr_auth_panel('setpass', $state, ckpr_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ckpr_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ckpr_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ckpr-auth-email');
    $login = ckpr_auth_form('login', $state, ckpr_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ckpr_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ckpr-gateway-row"><label class="ckpr-gateway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ckpr_auth_text('remember')) . '</span></label>' . ckpr_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ckpr_auth_other('code', 'code_title')
        . ckpr_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ckpr_auth_form('register', $state, ckpr_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ckpr_auth_passwords('ckpr_auth_pass', 'ckpr_auth_pass2') . ckpr_auth_agree(), 'register_button', 'register')
        : '<p class="ckpr-gateway-alert">' . esc_html(ckpr_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ckpr-gateway-form" data-ckpr-auth-code novalidate>'
        . '<p class="ckpr-gateway-sent">' . esc_html(ckpr_auth_text('otp_to')) . ' <b data-ckpr-auth-to></b></p>'
        . '<input class="ckpr-gateway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ckpr_auth_text('otp_label')) . '">'
        . '<p class="ckpr-gateway-note" data-ckpr-auth-note role="status"></p>'
        . '<button class="ckpr-gateway-btn" type="submit">' . esc_html(ckpr_auth_text('otp_button')) . '</button>'
        . '<p class="ckpr-gateway-row"><button class="ckpr-gateway-text" type="button" data-ckpr-auth-back>' . esc_html(ckpr_auth_text('otp_back')) . '</button>'
        . '<button class="ckpr-gateway-text" type="button" data-ckpr-auth-resend>' . esc_html(ckpr_auth_text('resend')) . '</button></p></form>';
    return ckpr_auth_panel('login', $state, $login)
        . ckpr_auth_panel('register', $state, $register . ckpr_auth_foot('have_account', 'login', 'login_now'))
        . ckpr_auth_panel('code', $state, ckpr_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ckpr_auth_other('login', 'with_password') . ckpr_auth_foot('no_account', 'register', 'register_now'))
        . ckpr_auth_panel('lost', $state, ckpr_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ckpr_auth_foot('remembered', 'login', 'login_now'))
        . ckpr_auth_panel('otp', $state, $code);
}

function ckpr_auth_brand(): string
{
    $brand = ckpr_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ckpr-gateway-brand">' . $brand . '</div>';
}

function ckpr_auth_close(string $mode): string
{
    return '<a class="ckpr-gateway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ckpr-auth-close' : '') . ' aria-label="' . esc_attr(ckpr_auth_text('close')) . '">&times;</a>';
}

function ckpr_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ckpr_auth_text($key);
    }
    $colors = '--ckpr-auth-c:' . ckpr_member_look('brand') . ';--ckpr-auth-h:' . ckpr_member_look('header') . ';--ckpr-auth-a:' . ckpr_member_look('accent');
    return '<div class="ckpr-gateway ckpr-gateway-mode-' . esc_attr($mode) . '" data-ckpr-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CKPR_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ckpr-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ckpr-gateway-shade"' . ($mode === 'popup' ? ' data-ckpr-auth-close' : '') . '></div>'
        . ckpr_auth_frame($mode, ckpr_auth_panels($state))
        . '</div>';
}

function ckpr_auth_page(array $state): void
{
    if (ckpr_pretty_enabled()) {
        ob_start('ckpr_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ckpr_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ckpr_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CKPR_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ckpr_member_asset('css/auth.css')); ?>">
</head>
<body class="ckpr-gateway-page">
<?php echo ckpr_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ckpr_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
