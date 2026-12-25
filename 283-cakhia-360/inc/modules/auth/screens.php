<?php

defined('ABSPATH') || exit;

function ckts_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ckts-gateway-' . str_replace(array('ckts_auth_', '_'), array('', '-'), $name);
    return '<div class="ckts-gateway-field"><label for="' . esc_attr($id) . '">' . esc_html(ckts_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ckts-gateway-eye" type="button" data-ckts-auth-eye aria-label="' . esc_attr(ckts_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ckts_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ckts-gateway-hint">' . esc_html(ckts_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ckts_auth_passwords(string $first, string $second): string
{
    return ckts_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ckts_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ckts_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ckts_auth_url($view)) . '" data-ckts-auth-go="' . esc_attr($view) . '">' . esc_html(ckts_auth_text($label)) . '</a>';
}

function ckts_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ckts-gateway-foot">' . esc_html(ckts_auth_text($text)) . ' ' . ckts_auth_go($view, $label) . '</p>';
}

function ckts_auth_other(string $view, string $label): string
{
    return '<p class="ckts-gateway-or"><span>' . esc_html(ckts_auth_text('or')) . '</span></p>' . ckts_auth_go($view, $label, 'ckts-gateway-ghost');
}

function ckts_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ckts_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ckts-gateway-agree"><input type="checkbox" name="ckts_auth_agree" value="1" required><span>' . esc_html(ckts_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ckts_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ckts_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ckts-gateway-form" method="post" action="' . esc_url(ckts_auth_url($view)) . '"' . ($otp !== '' ? ' data-ckts-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ckts_auth_nonce" value="' . esc_attr(wp_create_nonce('ckts_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ckts-gateway-btn" type="submit">' . esc_html(ckts_auth_text($button)) . '</button></form>';
}

function ckts_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ckts-gateway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ckts-gateway-panel" data-ckts-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ckts-gateway-title">' . esc_html(ckts_auth_text($view . '_title')) . '</h1>'
        . '<p class="ckts-gateway-lead">' . esc_html(ckts_auth_text($view . '_lead')) . '</p>'
        . '<div data-ckts-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ckts_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ckts_auth_panel('setpass', $state, ckts_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ckts_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ckts_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ckts-auth-email');
    $login = ckts_auth_form('login', $state, ckts_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ckts_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ckts-gateway-row"><label class="ckts-gateway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ckts_auth_text('remember')) . '</span></label>' . ckts_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ckts_auth_other('code', 'code_title')
        . ckts_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ckts_auth_form('register', $state, ckts_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ckts_auth_passwords('ckts_auth_pass', 'ckts_auth_pass2') . ckts_auth_agree(), 'register_button', 'register')
        : '<p class="ckts-gateway-alert">' . esc_html(ckts_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ckts-gateway-form" data-ckts-auth-code novalidate>'
        . '<p class="ckts-gateway-sent">' . esc_html(ckts_auth_text('otp_to')) . ' <b data-ckts-auth-to></b></p>'
        . '<input class="ckts-gateway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ckts_auth_text('otp_label')) . '">'
        . '<p class="ckts-gateway-note" data-ckts-auth-note role="status"></p>'
        . '<button class="ckts-gateway-btn" type="submit">' . esc_html(ckts_auth_text('otp_button')) . '</button>'
        . '<p class="ckts-gateway-row"><button class="ckts-gateway-text" type="button" data-ckts-auth-back>' . esc_html(ckts_auth_text('otp_back')) . '</button>'
        . '<button class="ckts-gateway-text" type="button" data-ckts-auth-resend>' . esc_html(ckts_auth_text('resend')) . '</button></p></form>';
    return ckts_auth_panel('login', $state, $login)
        . ckts_auth_panel('register', $state, $register . ckts_auth_foot('have_account', 'login', 'login_now'))
        . ckts_auth_panel('code', $state, ckts_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ckts_auth_other('login', 'with_password') . ckts_auth_foot('no_account', 'register', 'register_now'))
        . ckts_auth_panel('lost', $state, ckts_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ckts_auth_foot('remembered', 'login', 'login_now'))
        . ckts_auth_panel('otp', $state, $code);
}

function ckts_auth_brand(): string
{
    $brand = ckts_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ckts-gateway-brand">' . $brand . '</div>';
}

function ckts_auth_close(string $mode): string
{
    return '<a class="ckts-gateway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ckts-auth-close' : '') . ' aria-label="' . esc_attr(ckts_auth_text('close')) . '">&times;</a>';
}

function ckts_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ckts_auth_text($key);
    }
    $colors = '--ckts-auth-c:' . ckts_member_look('brand') . ';--ckts-auth-h:' . ckts_member_look('header') . ';--ckts-auth-a:' . ckts_member_look('accent');
    return '<div class="ckts-gateway ckts-gateway-mode-' . esc_attr($mode) . '" data-ckts-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CKTS_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ckts-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ckts-gateway-shade"' . ($mode === 'popup' ? ' data-ckts-auth-close' : '') . '></div>'
        . ckts_auth_frame($mode, ckts_auth_panels($state))
        . '</div>';
}

function ckts_auth_page(array $state): void
{
    if (ckts_pretty_enabled()) {
        ob_start('ckts_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ckts_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ckts_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CKTS_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ckts_member_asset('css/auth.css')); ?>">
</head>
<body class="ckts-gateway-page">
<?php echo ckts_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ckts_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
