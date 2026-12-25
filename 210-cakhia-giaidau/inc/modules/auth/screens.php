<?php

defined('ABSPATH') || exit;

function ckgd_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ckgd-portal-' . str_replace(array('ckgd_auth_', '_'), array('', '-'), $name);
    return '<div class="ckgd-portal-field"><label for="' . esc_attr($id) . '">' . esc_html(ckgd_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ckgd-portal-eye" type="button" data-ckgd-auth-eye aria-label="' . esc_attr(ckgd_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ckgd_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ckgd-portal-hint">' . esc_html(ckgd_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ckgd_auth_passwords(string $first, string $second): string
{
    return ckgd_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ckgd_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ckgd_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ckgd_auth_url($view)) . '" data-ckgd-auth-go="' . esc_attr($view) . '">' . esc_html(ckgd_auth_text($label)) . '</a>';
}

function ckgd_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ckgd-portal-foot">' . esc_html(ckgd_auth_text($text)) . ' ' . ckgd_auth_go($view, $label) . '</p>';
}

function ckgd_auth_other(string $view, string $label): string
{
    return '<p class="ckgd-portal-or"><span>' . esc_html(ckgd_auth_text('or')) . '</span></p>' . ckgd_auth_go($view, $label, 'ckgd-portal-ghost');
}

function ckgd_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ckgd_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ckgd-portal-agree"><input type="checkbox" name="ckgd_auth_agree" value="1" required><span>' . esc_html(ckgd_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ckgd_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ckgd_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ckgd-portal-form" method="post" action="' . esc_url(ckgd_auth_url($view)) . '"' . ($otp !== '' ? ' data-ckgd-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ckgd_auth_nonce" value="' . esc_attr(wp_create_nonce('ckgd_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ckgd-portal-btn" type="submit">' . esc_html(ckgd_auth_text($button)) . '</button></form>';
}

function ckgd_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ckgd-portal-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ckgd-portal-panel" data-ckgd-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ckgd-portal-title">' . esc_html(ckgd_auth_text($view . '_title')) . '</h1>'
        . '<p class="ckgd-portal-lead">' . esc_html(ckgd_auth_text($view . '_lead')) . '</p>'
        . '<div data-ckgd-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ckgd_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ckgd_auth_panel('setpass', $state, ckgd_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ckgd_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ckgd_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ckgd-auth-email');
    $login = ckgd_auth_form('login', $state, ckgd_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ckgd_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ckgd-portal-row"><label class="ckgd-portal-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ckgd_auth_text('remember')) . '</span></label>' . ckgd_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ckgd_auth_other('code', 'code_title')
        . ckgd_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ckgd_auth_form('register', $state, ckgd_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ckgd_auth_passwords('ckgd_auth_pass', 'ckgd_auth_pass2') . ckgd_auth_agree(), 'register_button', 'register')
        : '<p class="ckgd-portal-alert">' . esc_html(ckgd_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ckgd-portal-form" data-ckgd-auth-code novalidate>'
        . '<p class="ckgd-portal-sent">' . esc_html(ckgd_auth_text('otp_to')) . ' <b data-ckgd-auth-to></b></p>'
        . '<input class="ckgd-portal-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ckgd_auth_text('otp_label')) . '">'
        . '<p class="ckgd-portal-note" data-ckgd-auth-note role="status"></p>'
        . '<button class="ckgd-portal-btn" type="submit">' . esc_html(ckgd_auth_text('otp_button')) . '</button>'
        . '<p class="ckgd-portal-row"><button class="ckgd-portal-text" type="button" data-ckgd-auth-back>' . esc_html(ckgd_auth_text('otp_back')) . '</button>'
        . '<button class="ckgd-portal-text" type="button" data-ckgd-auth-resend>' . esc_html(ckgd_auth_text('resend')) . '</button></p></form>';
    return ckgd_auth_panel('login', $state, $login)
        . ckgd_auth_panel('register', $state, $register . ckgd_auth_foot('have_account', 'login', 'login_now'))
        . ckgd_auth_panel('code', $state, ckgd_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ckgd_auth_other('login', 'with_password') . ckgd_auth_foot('no_account', 'register', 'register_now'))
        . ckgd_auth_panel('lost', $state, ckgd_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ckgd_auth_foot('remembered', 'login', 'login_now'))
        . ckgd_auth_panel('otp', $state, $code);
}

function ckgd_auth_brand(): string
{
    $brand = ckgd_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ckgd-portal-brand">' . $brand . '</div>';
}

function ckgd_auth_close(string $mode): string
{
    return '<a class="ckgd-portal-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ckgd-auth-close' : '') . ' aria-label="' . esc_attr(ckgd_auth_text('close')) . '">&times;</a>';
}

function ckgd_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ckgd_auth_text($key);
    }
    $colors = '--ckgd-auth-c:' . ckgd_member_look('brand') . ';--ckgd-auth-h:' . ckgd_member_look('header') . ';--ckgd-auth-a:' . ckgd_member_look('accent');
    return '<div class="ckgd-portal ckgd-portal-mode-' . esc_attr($mode) . '" data-ckgd-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CKGD_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ckgd-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ckgd-portal-shade"' . ($mode === 'popup' ? ' data-ckgd-auth-close' : '') . '></div>'
        . ckgd_auth_frame($mode, ckgd_auth_panels($state))
        . '</div>';
}

function ckgd_auth_page(array $state): void
{
    if (ckgd_pretty_enabled()) {
        ob_start('ckgd_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ckgd_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ckgd_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CKGD_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ckgd_member_asset('css/auth.css')); ?>">
</head>
<body class="ckgd-portal-page">
<?php echo ckgd_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ckgd_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
