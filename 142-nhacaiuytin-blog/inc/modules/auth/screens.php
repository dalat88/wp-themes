<?php

defined('ABSPATH') || exit;

function ncb_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ncb-signdesk-' . str_replace(array('ncb_auth_', '_'), array('', '-'), $name);
    return '<div class="ncb-signdesk-field"><label for="' . esc_attr($id) . '">' . esc_html(ncb_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ncb-signdesk-eye" type="button" data-ncb-auth-eye aria-label="' . esc_attr(ncb_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ncb_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ncb-signdesk-hint">' . esc_html(ncb_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ncb_auth_passwords(string $first, string $second): string
{
    return ncb_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ncb_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ncb_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ncb_auth_url($view)) . '" data-ncb-auth-go="' . esc_attr($view) . '">' . esc_html(ncb_auth_text($label)) . '</a>';
}

function ncb_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ncb-signdesk-foot">' . esc_html(ncb_auth_text($text)) . ' ' . ncb_auth_go($view, $label) . '</p>';
}

function ncb_auth_other(string $view, string $label): string
{
    return '<p class="ncb-signdesk-or"><span>' . esc_html(ncb_auth_text('or')) . '</span></p>' . ncb_auth_go($view, $label, 'ncb-signdesk-ghost');
}

function ncb_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ncb_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ncb-signdesk-agree"><input type="checkbox" name="ncb_auth_agree" value="1" required><span>' . esc_html(ncb_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ncb_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ncb_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ncb-signdesk-form" method="post" action="' . esc_url(ncb_auth_url($view)) . '"' . ($otp !== '' ? ' data-ncb-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ncb_auth_nonce" value="' . esc_attr(wp_create_nonce('ncb_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ncb-signdesk-btn" type="submit">' . esc_html(ncb_auth_text($button)) . '</button></form>';
}

function ncb_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ncb-signdesk-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ncb-signdesk-panel" data-ncb-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ncb-signdesk-title">' . esc_html(ncb_auth_text($view . '_title')) . '</h1>'
        . '<p class="ncb-signdesk-lead">' . esc_html(ncb_auth_text($view . '_lead')) . '</p>'
        . '<div data-ncb-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ncb_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ncb_auth_panel('setpass', $state, ncb_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ncb_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ncb_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ncb-auth-email');
    $login = ncb_auth_form('login', $state, ncb_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ncb_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ncb-signdesk-row"><label class="ncb-signdesk-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ncb_auth_text('remember')) . '</span></label>' . ncb_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ncb_auth_other('code', 'code_title')
        . ncb_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ncb_auth_form('register', $state, ncb_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ncb_auth_passwords('ncb_auth_pass', 'ncb_auth_pass2') . ncb_auth_agree(), 'register_button', 'register')
        : '<p class="ncb-signdesk-alert">' . esc_html(ncb_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ncb-signdesk-form" data-ncb-auth-code novalidate>'
        . '<p class="ncb-signdesk-sent">' . esc_html(ncb_auth_text('otp_to')) . ' <b data-ncb-auth-to></b></p>'
        . '<input class="ncb-signdesk-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ncb_auth_text('otp_label')) . '">'
        . '<p class="ncb-signdesk-note" data-ncb-auth-note role="status"></p>'
        . '<button class="ncb-signdesk-btn" type="submit">' . esc_html(ncb_auth_text('otp_button')) . '</button>'
        . '<p class="ncb-signdesk-row"><button class="ncb-signdesk-text" type="button" data-ncb-auth-back>' . esc_html(ncb_auth_text('otp_back')) . '</button>'
        . '<button class="ncb-signdesk-text" type="button" data-ncb-auth-resend>' . esc_html(ncb_auth_text('resend')) . '</button></p></form>';
    return ncb_auth_panel('login', $state, $login)
        . ncb_auth_panel('register', $state, $register . ncb_auth_foot('have_account', 'login', 'login_now'))
        . ncb_auth_panel('code', $state, ncb_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ncb_auth_other('login', 'with_password') . ncb_auth_foot('no_account', 'register', 'register_now'))
        . ncb_auth_panel('lost', $state, ncb_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ncb_auth_foot('remembered', 'login', 'login_now'))
        . ncb_auth_panel('otp', $state, $code);
}

function ncb_auth_brand(): string
{
    $brand = ncb_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ncb-signdesk-brand">' . $brand . '</div>';
}

function ncb_auth_close(string $mode): string
{
    return '<a class="ncb-signdesk-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ncb-auth-close' : '') . ' aria-label="' . esc_attr(ncb_auth_text('close')) . '">&times;</a>';
}

function ncb_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ncb_auth_text($key);
    }
    $colors = '--ncb-auth-c:' . ncb_member_look('brand') . ';--ncb-auth-h:' . ncb_member_look('header') . ';--ncb-auth-a:' . ncb_member_look('accent');
    return '<div class="ncb-signdesk ncb-signdesk-mode-' . esc_attr($mode) . '" data-ncb-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(NCB_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ncb-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ncb-signdesk-shade"' . ($mode === 'popup' ? ' data-ncb-auth-close' : '') . '></div>'
        . ncb_auth_frame($mode, ncb_auth_panels($state))
        . '</div>';
}

function ncb_auth_page(array $state): void
{
    if (ncb_pretty_enabled()) {
        ob_start('ncb_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ncb_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ncb_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(NCB_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ncb_member_asset('css/auth.css')); ?>">
</head>
<body class="ncb-signdesk-page">
<?php echo ncb_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ncb_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
