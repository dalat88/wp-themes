<?php

defined('ABSPATH') || exit;

function gost_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'gost-turnstile-' . str_replace(array('gost_auth_', '_'), array('', '-'), $name);
    return '<div class="gost-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(gost_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="gost-turnstile-eye" type="button" data-gost-auth-eye aria-label="' . esc_attr(gost_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(gost_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="gost-turnstile-hint">' . esc_html(gost_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function gost_auth_passwords(string $first, string $second): string
{
    return gost_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . gost_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function gost_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(gost_auth_url($view)) . '" data-gost-auth-go="' . esc_attr($view) . '">' . esc_html(gost_auth_text($label)) . '</a>';
}

function gost_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="gost-turnstile-foot">' . esc_html(gost_auth_text($text)) . ' ' . gost_auth_go($view, $label) . '</p>';
}

function gost_auth_other(string $view, string $label): string
{
    return '<p class="gost-turnstile-or"><span>' . esc_html(gost_auth_text('or')) . '</span></p>' . gost_auth_go($view, $label, 'gost-turnstile-ghost');
}

function gost_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(gost_auth_text($label)) . '</a>';
        }
    }
    return '<label class="gost-turnstile-agree"><input type="checkbox" name="gost_auth_agree" value="1" required><span>' . esc_html(gost_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(gost_auth_text('and')) . ' ', $links) . '</span></label>';
}

function gost_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="gost-turnstile-form" method="post" action="' . esc_url(gost_auth_url($view)) . '"' . ($otp !== '' ? ' data-gost-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="gost_auth_nonce" value="' . esc_attr(wp_create_nonce('gost_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="gost-turnstile-btn" type="submit">' . esc_html(gost_auth_text($button)) . '</button></form>';
}

function gost_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="gost-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="gost-turnstile-panel" data-gost-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="gost-turnstile-title">' . esc_html(gost_auth_text($view . '_title')) . '</h1>'
        . '<p class="gost-turnstile-lead">' . esc_html(gost_auth_text($view . '_lead')) . '</p>'
        . '<div data-gost-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function gost_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return gost_auth_panel('setpass', $state, gost_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . gost_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => gost_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-gost-auth-email');
    $login = gost_auth_form('login', $state, gost_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . gost_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="gost-turnstile-row"><label class="gost-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(gost_auth_text('remember')) . '</span></label>' . gost_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . gost_auth_other('code', 'code_title')
        . gost_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? gost_auth_form('register', $state, gost_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . gost_auth_passwords('gost_auth_pass', 'gost_auth_pass2') . gost_auth_agree(), 'register_button', 'register')
        : '<p class="gost-turnstile-alert">' . esc_html(gost_auth_text('registration_closed')) . '</p>';
    $code = '<form class="gost-turnstile-form" data-gost-auth-code novalidate>'
        . '<p class="gost-turnstile-sent">' . esc_html(gost_auth_text('otp_to')) . ' <b data-gost-auth-to></b></p>'
        . '<input class="gost-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(gost_auth_text('otp_label')) . '">'
        . '<p class="gost-turnstile-note" data-gost-auth-note role="status"></p>'
        . '<button class="gost-turnstile-btn" type="submit">' . esc_html(gost_auth_text('otp_button')) . '</button>'
        . '<p class="gost-turnstile-row"><button class="gost-turnstile-text" type="button" data-gost-auth-back>' . esc_html(gost_auth_text('otp_back')) . '</button>'
        . '<button class="gost-turnstile-text" type="button" data-gost-auth-resend>' . esc_html(gost_auth_text('resend')) . '</button></p></form>';
    return gost_auth_panel('login', $state, $login)
        . gost_auth_panel('register', $state, $register . gost_auth_foot('have_account', 'login', 'login_now'))
        . gost_auth_panel('code', $state, gost_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . gost_auth_other('login', 'with_password') . gost_auth_foot('no_account', 'register', 'register_now'))
        . gost_auth_panel('lost', $state, gost_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . gost_auth_foot('remembered', 'login', 'login_now'))
        . gost_auth_panel('otp', $state, $code);
}

function gost_auth_brand(): string
{
    $brand = gost_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="gost-turnstile-brand">' . $brand . '</div>';
}

function gost_auth_close(string $mode): string
{
    return '<a class="gost-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-gost-auth-close' : '') . ' aria-label="' . esc_attr(gost_auth_text('close')) . '">&times;</a>';
}

function gost_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = gost_auth_text($key);
    }
    $colors = '--gost-auth-c:' . gost_member_look('brand') . ';--gost-auth-h:' . gost_member_look('header') . ';--gost-auth-a:' . gost_member_look('accent');
    return '<div class="gost-turnstile gost-turnstile-mode-' . esc_attr($mode) . '" data-gost-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GOST_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-gost-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="gost-turnstile-shade"' . ($mode === 'popup' ? ' data-gost-auth-close' : '') . '></div>'
        . gost_auth_frame($mode, gost_auth_panels($state))
        . '</div>';
}

function gost_auth_page(array $state): void
{
    if (gost_pretty_enabled()) {
        ob_start('gost_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(gost_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php gost_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GOST_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(gost_member_asset('css/auth.css')); ?>">
</head>
<body class="gost-turnstile-page">
<?php echo gost_auth_card('page', $state); ?>
<script src="<?php echo esc_url(gost_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
