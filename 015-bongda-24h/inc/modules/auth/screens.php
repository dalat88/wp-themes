<?php

defined('ABSPATH') || exit;

function bdhh_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bdhh-turnstile-' . str_replace(array('bdhh_auth_', '_'), array('', '-'), $name);
    return '<div class="bdhh-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(bdhh_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bdhh-turnstile-eye" type="button" data-bdhh-auth-eye aria-label="' . esc_attr(bdhh_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bdhh_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bdhh-turnstile-hint">' . esc_html(bdhh_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bdhh_auth_passwords(string $first, string $second): string
{
    return bdhh_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bdhh_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bdhh_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bdhh_auth_url($view)) . '" data-bdhh-auth-go="' . esc_attr($view) . '">' . esc_html(bdhh_auth_text($label)) . '</a>';
}

function bdhh_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bdhh-turnstile-foot">' . esc_html(bdhh_auth_text($text)) . ' ' . bdhh_auth_go($view, $label) . '</p>';
}

function bdhh_auth_other(string $view, string $label): string
{
    return '<p class="bdhh-turnstile-or"><span>' . esc_html(bdhh_auth_text('or')) . '</span></p>' . bdhh_auth_go($view, $label, 'bdhh-turnstile-ghost');
}

function bdhh_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bdhh_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bdhh-turnstile-agree"><input type="checkbox" name="bdhh_auth_agree" value="1" required><span>' . esc_html(bdhh_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bdhh_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bdhh_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bdhh-turnstile-form" method="post" action="' . esc_url(bdhh_auth_url($view)) . '"' . ($otp !== '' ? ' data-bdhh-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bdhh_auth_nonce" value="' . esc_attr(wp_create_nonce('bdhh_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bdhh-turnstile-btn" type="submit">' . esc_html(bdhh_auth_text($button)) . '</button></form>';
}

function bdhh_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bdhh-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bdhh-turnstile-panel" data-bdhh-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bdhh-turnstile-title">' . esc_html(bdhh_auth_text($view . '_title')) . '</h1>'
        . '<p class="bdhh-turnstile-lead">' . esc_html(bdhh_auth_text($view . '_lead')) . '</p>'
        . '<div data-bdhh-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bdhh_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bdhh_auth_panel('setpass', $state, bdhh_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bdhh_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bdhh_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bdhh-auth-email');
    $login = bdhh_auth_form('login', $state, bdhh_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bdhh_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bdhh-turnstile-row"><label class="bdhh-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bdhh_auth_text('remember')) . '</span></label>' . bdhh_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bdhh_auth_other('code', 'code_title')
        . bdhh_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bdhh_auth_form('register', $state, bdhh_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bdhh_auth_passwords('bdhh_auth_pass', 'bdhh_auth_pass2') . bdhh_auth_agree(), 'register_button', 'register')
        : '<p class="bdhh-turnstile-alert">' . esc_html(bdhh_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bdhh-turnstile-form" data-bdhh-auth-code novalidate>'
        . '<p class="bdhh-turnstile-sent">' . esc_html(bdhh_auth_text('otp_to')) . ' <b data-bdhh-auth-to></b></p>'
        . '<input class="bdhh-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bdhh_auth_text('otp_label')) . '">'
        . '<p class="bdhh-turnstile-note" data-bdhh-auth-note role="status"></p>'
        . '<button class="bdhh-turnstile-btn" type="submit">' . esc_html(bdhh_auth_text('otp_button')) . '</button>'
        . '<p class="bdhh-turnstile-row"><button class="bdhh-turnstile-text" type="button" data-bdhh-auth-back>' . esc_html(bdhh_auth_text('otp_back')) . '</button>'
        . '<button class="bdhh-turnstile-text" type="button" data-bdhh-auth-resend>' . esc_html(bdhh_auth_text('resend')) . '</button></p></form>';
    return bdhh_auth_panel('login', $state, $login)
        . bdhh_auth_panel('register', $state, $register . bdhh_auth_foot('have_account', 'login', 'login_now'))
        . bdhh_auth_panel('code', $state, bdhh_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bdhh_auth_other('login', 'with_password') . bdhh_auth_foot('no_account', 'register', 'register_now'))
        . bdhh_auth_panel('lost', $state, bdhh_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bdhh_auth_foot('remembered', 'login', 'login_now'))
        . bdhh_auth_panel('otp', $state, $code);
}

function bdhh_auth_brand(): string
{
    $brand = bdhh_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bdhh-turnstile-brand">' . $brand . '</div>';
}

function bdhh_auth_close(string $mode): string
{
    return '<a class="bdhh-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bdhh-auth-close' : '') . ' aria-label="' . esc_attr(bdhh_auth_text('close')) . '">&times;</a>';
}

function bdhh_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bdhh_auth_text($key);
    }
    $colors = '--bdhh-auth-c:' . bdhh_member_look('brand') . ';--bdhh-auth-h:' . bdhh_member_look('header') . ';--bdhh-auth-a:' . bdhh_member_look('accent');
    return '<div class="bdhh-turnstile bdhh-turnstile-mode-' . esc_attr($mode) . '" data-bdhh-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BDHH_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bdhh-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bdhh-turnstile-shade"' . ($mode === 'popup' ? ' data-bdhh-auth-close' : '') . '></div>'
        . bdhh_auth_frame($mode, bdhh_auth_panels($state))
        . '</div>';
}

function bdhh_auth_page(array $state): void
{
    if (bdhh_pretty_enabled()) {
        ob_start('bdhh_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bdhh_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bdhh_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BDHH_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bdhh_member_asset('css/auth.css')); ?>">
</head>
<body class="bdhh-turnstile-page">
<?php echo bdhh_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bdhh_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
