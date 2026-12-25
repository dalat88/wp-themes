<?php

defined('ABSPATH') || exit;

function skmw_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'skmw-turnstile-' . str_replace(array('skmw_auth_', '_'), array('', '-'), $name);
    return '<div class="skmw-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(skmw_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="skmw-turnstile-eye" type="button" data-skmw-auth-eye aria-label="' . esc_attr(skmw_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(skmw_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="skmw-turnstile-hint">' . esc_html(skmw_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function skmw_auth_passwords(string $first, string $second): string
{
    return skmw_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . skmw_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function skmw_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(skmw_auth_url($view)) . '" data-skmw-auth-go="' . esc_attr($view) . '">' . esc_html(skmw_auth_text($label)) . '</a>';
}

function skmw_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="skmw-turnstile-foot">' . esc_html(skmw_auth_text($text)) . ' ' . skmw_auth_go($view, $label) . '</p>';
}

function skmw_auth_other(string $view, string $label): string
{
    return '<p class="skmw-turnstile-or"><span>' . esc_html(skmw_auth_text('or')) . '</span></p>' . skmw_auth_go($view, $label, 'skmw-turnstile-ghost');
}

function skmw_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(skmw_auth_text($label)) . '</a>';
        }
    }
    return '<label class="skmw-turnstile-agree"><input type="checkbox" name="skmw_auth_agree" value="1" required><span>' . esc_html(skmw_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(skmw_auth_text('and')) . ' ', $links) . '</span></label>';
}

function skmw_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="skmw-turnstile-form" method="post" action="' . esc_url(skmw_auth_url($view)) . '"' . ($otp !== '' ? ' data-skmw-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="skmw_auth_nonce" value="' . esc_attr(wp_create_nonce('skmw_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="skmw-turnstile-btn" type="submit">' . esc_html(skmw_auth_text($button)) . '</button></form>';
}

function skmw_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="skmw-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="skmw-turnstile-panel" data-skmw-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="skmw-turnstile-title">' . esc_html(skmw_auth_text($view . '_title')) . '</h1>'
        . '<p class="skmw-turnstile-lead">' . esc_html(skmw_auth_text($view . '_lead')) . '</p>'
        . '<div data-skmw-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function skmw_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return skmw_auth_panel('setpass', $state, skmw_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . skmw_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => skmw_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-skmw-auth-email');
    $login = skmw_auth_form('login', $state, skmw_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . skmw_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="skmw-turnstile-row"><label class="skmw-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(skmw_auth_text('remember')) . '</span></label>' . skmw_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . skmw_auth_other('code', 'code_title')
        . skmw_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? skmw_auth_form('register', $state, skmw_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . skmw_auth_passwords('skmw_auth_pass', 'skmw_auth_pass2') . skmw_auth_agree(), 'register_button', 'register')
        : '<p class="skmw-turnstile-alert">' . esc_html(skmw_auth_text('registration_closed')) . '</p>';
    $code = '<form class="skmw-turnstile-form" data-skmw-auth-code novalidate>'
        . '<p class="skmw-turnstile-sent">' . esc_html(skmw_auth_text('otp_to')) . ' <b data-skmw-auth-to></b></p>'
        . '<input class="skmw-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(skmw_auth_text('otp_label')) . '">'
        . '<p class="skmw-turnstile-note" data-skmw-auth-note role="status"></p>'
        . '<button class="skmw-turnstile-btn" type="submit">' . esc_html(skmw_auth_text('otp_button')) . '</button>'
        . '<p class="skmw-turnstile-row"><button class="skmw-turnstile-text" type="button" data-skmw-auth-back>' . esc_html(skmw_auth_text('otp_back')) . '</button>'
        . '<button class="skmw-turnstile-text" type="button" data-skmw-auth-resend>' . esc_html(skmw_auth_text('resend')) . '</button></p></form>';
    return skmw_auth_panel('login', $state, $login)
        . skmw_auth_panel('register', $state, $register . skmw_auth_foot('have_account', 'login', 'login_now'))
        . skmw_auth_panel('code', $state, skmw_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . skmw_auth_other('login', 'with_password') . skmw_auth_foot('no_account', 'register', 'register_now'))
        . skmw_auth_panel('lost', $state, skmw_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . skmw_auth_foot('remembered', 'login', 'login_now'))
        . skmw_auth_panel('otp', $state, $code);
}

function skmw_auth_brand(): string
{
    $brand = skmw_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="skmw-turnstile-brand">' . $brand . '</div>';
}

function skmw_auth_close(string $mode): string
{
    return '<a class="skmw-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-skmw-auth-close' : '') . ' aria-label="' . esc_attr(skmw_auth_text('close')) . '">&times;</a>';
}

function skmw_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = skmw_auth_text($key);
    }
    $colors = '--skmw-auth-c:' . skmw_member_look('brand') . ';--skmw-auth-h:' . skmw_member_look('header') . ';--skmw-auth-a:' . skmw_member_look('accent');
    return '<div class="skmw-turnstile skmw-turnstile-mode-' . esc_attr($mode) . '" data-skmw-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SKMW_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-skmw-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="skmw-turnstile-shade"' . ($mode === 'popup' ? ' data-skmw-auth-close' : '') . '></div>'
        . skmw_auth_frame($mode, skmw_auth_panels($state))
        . '</div>';
}

function skmw_auth_page(array $state): void
{
    if (skmw_pretty_enabled()) {
        ob_start('skmw_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(skmw_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php skmw_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SKMW_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(skmw_member_asset('css/auth.css')); ?>">
</head>
<body class="skmw-turnstile-page">
<?php echo skmw_auth_card('page', $state); ?>
<script src="<?php echo esc_url(skmw_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
