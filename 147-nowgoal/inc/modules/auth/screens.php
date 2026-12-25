<?php

defined('ABSPATH') || exit;

function nwg_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'nwg-turnstile-' . str_replace(array('nwg_auth_', '_'), array('', '-'), $name);
    return '<div class="nwg-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(nwg_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="nwg-turnstile-eye" type="button" data-nwg-auth-eye aria-label="' . esc_attr(nwg_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(nwg_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="nwg-turnstile-hint">' . esc_html(nwg_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function nwg_auth_passwords(string $first, string $second): string
{
    return nwg_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . nwg_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function nwg_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(nwg_auth_url($view)) . '" data-nwg-auth-go="' . esc_attr($view) . '">' . esc_html(nwg_auth_text($label)) . '</a>';
}

function nwg_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="nwg-turnstile-foot">' . esc_html(nwg_auth_text($text)) . ' ' . nwg_auth_go($view, $label) . '</p>';
}

function nwg_auth_other(string $view, string $label): string
{
    return '<p class="nwg-turnstile-or"><span>' . esc_html(nwg_auth_text('or')) . '</span></p>' . nwg_auth_go($view, $label, 'nwg-turnstile-ghost');
}

function nwg_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(nwg_auth_text($label)) . '</a>';
        }
    }
    return '<label class="nwg-turnstile-agree"><input type="checkbox" name="nwg_auth_agree" value="1" required><span>' . esc_html(nwg_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(nwg_auth_text('and')) . ' ', $links) . '</span></label>';
}

function nwg_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="nwg-turnstile-form" method="post" action="' . esc_url(nwg_auth_url($view)) . '"' . ($otp !== '' ? ' data-nwg-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="nwg_auth_nonce" value="' . esc_attr(wp_create_nonce('nwg_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="nwg-turnstile-btn" type="submit">' . esc_html(nwg_auth_text($button)) . '</button></form>';
}

function nwg_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="nwg-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="nwg-turnstile-panel" data-nwg-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="nwg-turnstile-title">' . esc_html(nwg_auth_text($view . '_title')) . '</h1>'
        . '<p class="nwg-turnstile-lead">' . esc_html(nwg_auth_text($view . '_lead')) . '</p>'
        . '<div data-nwg-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function nwg_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return nwg_auth_panel('setpass', $state, nwg_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . nwg_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => nwg_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-nwg-auth-email');
    $login = nwg_auth_form('login', $state, nwg_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . nwg_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="nwg-turnstile-row"><label class="nwg-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(nwg_auth_text('remember')) . '</span></label>' . nwg_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . nwg_auth_other('code', 'code_title')
        . nwg_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? nwg_auth_form('register', $state, nwg_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . nwg_auth_passwords('nwg_auth_pass', 'nwg_auth_pass2') . nwg_auth_agree(), 'register_button', 'register')
        : '<p class="nwg-turnstile-alert">' . esc_html(nwg_auth_text('registration_closed')) . '</p>';
    $code = '<form class="nwg-turnstile-form" data-nwg-auth-code novalidate>'
        . '<p class="nwg-turnstile-sent">' . esc_html(nwg_auth_text('otp_to')) . ' <b data-nwg-auth-to></b></p>'
        . '<input class="nwg-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(nwg_auth_text('otp_label')) . '">'
        . '<p class="nwg-turnstile-note" data-nwg-auth-note role="status"></p>'
        . '<button class="nwg-turnstile-btn" type="submit">' . esc_html(nwg_auth_text('otp_button')) . '</button>'
        . '<p class="nwg-turnstile-row"><button class="nwg-turnstile-text" type="button" data-nwg-auth-back>' . esc_html(nwg_auth_text('otp_back')) . '</button>'
        . '<button class="nwg-turnstile-text" type="button" data-nwg-auth-resend>' . esc_html(nwg_auth_text('resend')) . '</button></p></form>';
    return nwg_auth_panel('login', $state, $login)
        . nwg_auth_panel('register', $state, $register . nwg_auth_foot('have_account', 'login', 'login_now'))
        . nwg_auth_panel('code', $state, nwg_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . nwg_auth_other('login', 'with_password') . nwg_auth_foot('no_account', 'register', 'register_now'))
        . nwg_auth_panel('lost', $state, nwg_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . nwg_auth_foot('remembered', 'login', 'login_now'))
        . nwg_auth_panel('otp', $state, $code);
}

function nwg_auth_brand(): string
{
    $brand = nwg_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="nwg-turnstile-brand">' . $brand . '</div>';
}

function nwg_auth_close(string $mode): string
{
    return '<a class="nwg-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-nwg-auth-close' : '') . ' aria-label="' . esc_attr(nwg_auth_text('close')) . '">&times;</a>';
}

function nwg_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = nwg_auth_text($key);
    }
    $colors = '--nwg-auth-c:' . nwg_member_look('brand') . ';--nwg-auth-h:' . nwg_member_look('header') . ';--nwg-auth-a:' . nwg_member_look('accent');
    return '<div class="nwg-turnstile nwg-turnstile-mode-' . esc_attr($mode) . '" data-nwg-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(NWG_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-nwg-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="nwg-turnstile-shade"' . ($mode === 'popup' ? ' data-nwg-auth-close' : '') . '></div>'
        . nwg_auth_frame($mode, nwg_auth_panels($state))
        . '</div>';
}

function nwg_auth_page(array $state): void
{
    if (nwg_pretty_enabled()) {
        ob_start('nwg_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(nwg_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php nwg_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(NWG_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(nwg_member_asset('css/auth.css')); ?>">
</head>
<body class="nwg-turnstile-page">
<?php echo nwg_auth_card('page', $state); ?>
<script src="<?php echo esc_url(nwg_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
