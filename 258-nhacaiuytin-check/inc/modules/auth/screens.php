<?php

defined('ABSPATH') || exit;

function ncc_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ncc-gate-' . str_replace(array('ncc_auth_', '_'), array('', '-'), $name);
    return '<div class="ncc-gate-field"><label for="' . esc_attr($id) . '">' . esc_html(ncc_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ncc-gate-eye" type="button" data-ncc-auth-eye aria-label="' . esc_attr(ncc_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ncc_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ncc-gate-hint">' . esc_html(ncc_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ncc_auth_passwords(string $first, string $second): string
{
    return ncc_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ncc_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ncc_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ncc_auth_url($view)) . '" data-ncc-auth-go="' . esc_attr($view) . '">' . esc_html(ncc_auth_text($label)) . '</a>';
}

function ncc_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ncc-gate-foot">' . esc_html(ncc_auth_text($text)) . ' ' . ncc_auth_go($view, $label) . '</p>';
}

function ncc_auth_other(string $view, string $label): string
{
    return '<p class="ncc-gate-or"><span>' . esc_html(ncc_auth_text('or')) . '</span></p>' . ncc_auth_go($view, $label, 'ncc-gate-ghost');
}

function ncc_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ncc_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ncc-gate-agree"><input type="checkbox" name="ncc_auth_agree" value="1" required><span>' . esc_html(ncc_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ncc_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ncc_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ncc-gate-form" method="post" action="' . esc_url(ncc_auth_url($view)) . '"' . ($otp !== '' ? ' data-ncc-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ncc_auth_nonce" value="' . esc_attr(wp_create_nonce('ncc_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ncc-gate-btn" type="submit">' . esc_html(ncc_auth_text($button)) . '</button></form>';
}

function ncc_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ncc-gate-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ncc-gate-panel" data-ncc-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ncc-gate-title">' . esc_html(ncc_auth_text($view . '_title')) . '</h1>'
        . '<p class="ncc-gate-lead">' . esc_html(ncc_auth_text($view . '_lead')) . '</p>'
        . '<div data-ncc-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ncc_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ncc_auth_panel('setpass', $state, ncc_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ncc_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ncc_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ncc-auth-email');
    $login = ncc_auth_form('login', $state, ncc_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ncc_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ncc-gate-row"><label class="ncc-gate-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ncc_auth_text('remember')) . '</span></label>' . ncc_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ncc_auth_other('code', 'code_title')
        . ncc_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ncc_auth_form('register', $state, ncc_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ncc_auth_passwords('ncc_auth_pass', 'ncc_auth_pass2') . ncc_auth_agree(), 'register_button', 'register')
        : '<p class="ncc-gate-alert">' . esc_html(ncc_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ncc-gate-form" data-ncc-auth-code novalidate>'
        . '<p class="ncc-gate-sent">' . esc_html(ncc_auth_text('otp_to')) . ' <b data-ncc-auth-to></b></p>'
        . '<input class="ncc-gate-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ncc_auth_text('otp_label')) . '">'
        . '<p class="ncc-gate-note" data-ncc-auth-note role="status"></p>'
        . '<button class="ncc-gate-btn" type="submit">' . esc_html(ncc_auth_text('otp_button')) . '</button>'
        . '<p class="ncc-gate-row"><button class="ncc-gate-text" type="button" data-ncc-auth-back>' . esc_html(ncc_auth_text('otp_back')) . '</button>'
        . '<button class="ncc-gate-text" type="button" data-ncc-auth-resend>' . esc_html(ncc_auth_text('resend')) . '</button></p></form>';
    return ncc_auth_panel('login', $state, $login)
        . ncc_auth_panel('register', $state, $register . ncc_auth_foot('have_account', 'login', 'login_now'))
        . ncc_auth_panel('code', $state, ncc_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ncc_auth_other('login', 'with_password') . ncc_auth_foot('no_account', 'register', 'register_now'))
        . ncc_auth_panel('lost', $state, ncc_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ncc_auth_foot('remembered', 'login', 'login_now'))
        . ncc_auth_panel('otp', $state, $code);
}

function ncc_auth_brand(): string
{
    $brand = ncc_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ncc-gate-brand">' . $brand . '</div>';
}

function ncc_auth_close(string $mode): string
{
    return '<a class="ncc-gate-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ncc-auth-close' : '') . ' aria-label="' . esc_attr(ncc_auth_text('close')) . '">&times;</a>';
}

function ncc_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ncc_auth_text($key);
    }
    $colors = '--ncc-auth-c:' . ncc_member_look('brand') . ';--ncc-auth-h:' . ncc_member_look('header') . ';--ncc-auth-a:' . ncc_member_look('accent');
    return '<div class="ncc-gate ncc-gate-mode-' . esc_attr($mode) . '" data-ncc-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(NCC_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ncc-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ncc-gate-shade"' . ($mode === 'popup' ? ' data-ncc-auth-close' : '') . '></div>'
        . ncc_auth_frame($mode, ncc_auth_panels($state))
        . '</div>';
}

function ncc_auth_page(array $state): void
{
    if (ncc_pretty_enabled()) {
        ob_start('ncc_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ncc_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ncc_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(NCC_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ncc_member_asset('css/auth.css')); ?>">
</head>
<body class="ncc-gate-page">
<?php echo ncc_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ncc_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
