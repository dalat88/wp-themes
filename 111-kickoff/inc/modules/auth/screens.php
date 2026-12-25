<?php

defined('ABSPATH') || exit;

function kf_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kf-turnstile-' . str_replace(array('kf_auth_', '_'), array('', '-'), $name);
    return '<div class="kf-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(kf_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kf-turnstile-eye" type="button" data-kf-auth-eye aria-label="' . esc_attr(kf_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kf_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kf-turnstile-hint">' . esc_html(kf_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kf_auth_passwords(string $first, string $second): string
{
    return kf_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kf_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kf_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kf_auth_url($view)) . '" data-kf-auth-go="' . esc_attr($view) . '">' . esc_html(kf_auth_text($label)) . '</a>';
}

function kf_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kf-turnstile-foot">' . esc_html(kf_auth_text($text)) . ' ' . kf_auth_go($view, $label) . '</p>';
}

function kf_auth_other(string $view, string $label): string
{
    return '<p class="kf-turnstile-or"><span>' . esc_html(kf_auth_text('or')) . '</span></p>' . kf_auth_go($view, $label, 'kf-turnstile-ghost');
}

function kf_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kf_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kf-turnstile-agree"><input type="checkbox" name="kf_auth_agree" value="1" required><span>' . esc_html(kf_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kf_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kf_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kf-turnstile-form" method="post" action="' . esc_url(kf_auth_url($view)) . '"' . ($otp !== '' ? ' data-kf-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kf_auth_nonce" value="' . esc_attr(wp_create_nonce('kf_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kf-turnstile-btn" type="submit">' . esc_html(kf_auth_text($button)) . '</button></form>';
}

function kf_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kf-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kf-turnstile-panel" data-kf-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kf-turnstile-title">' . esc_html(kf_auth_text($view . '_title')) . '</h1>'
        . '<p class="kf-turnstile-lead">' . esc_html(kf_auth_text($view . '_lead')) . '</p>'
        . '<div data-kf-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kf_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kf_auth_panel('setpass', $state, kf_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kf_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kf_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kf-auth-email');
    $login = kf_auth_form('login', $state, kf_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kf_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kf-turnstile-row"><label class="kf-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kf_auth_text('remember')) . '</span></label>' . kf_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kf_auth_other('code', 'code_title')
        . kf_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kf_auth_form('register', $state, kf_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kf_auth_passwords('kf_auth_pass', 'kf_auth_pass2') . kf_auth_agree(), 'register_button', 'register')
        : '<p class="kf-turnstile-alert">' . esc_html(kf_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kf-turnstile-form" data-kf-auth-code novalidate>'
        . '<p class="kf-turnstile-sent">' . esc_html(kf_auth_text('otp_to')) . ' <b data-kf-auth-to></b></p>'
        . '<input class="kf-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kf_auth_text('otp_label')) . '">'
        . '<p class="kf-turnstile-note" data-kf-auth-note role="status"></p>'
        . '<button class="kf-turnstile-btn" type="submit">' . esc_html(kf_auth_text('otp_button')) . '</button>'
        . '<p class="kf-turnstile-row"><button class="kf-turnstile-text" type="button" data-kf-auth-back>' . esc_html(kf_auth_text('otp_back')) . '</button>'
        . '<button class="kf-turnstile-text" type="button" data-kf-auth-resend>' . esc_html(kf_auth_text('resend')) . '</button></p></form>';
    return kf_auth_panel('login', $state, $login)
        . kf_auth_panel('register', $state, $register . kf_auth_foot('have_account', 'login', 'login_now'))
        . kf_auth_panel('code', $state, kf_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kf_auth_other('login', 'with_password') . kf_auth_foot('no_account', 'register', 'register_now'))
        . kf_auth_panel('lost', $state, kf_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kf_auth_foot('remembered', 'login', 'login_now'))
        . kf_auth_panel('otp', $state, $code);
}

function kf_auth_brand(): string
{
    $brand = kf_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kf-turnstile-brand">' . $brand . '</div>';
}

function kf_auth_close(string $mode): string
{
    return '<a class="kf-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kf-auth-close' : '') . ' aria-label="' . esc_attr(kf_auth_text('close')) . '">&times;</a>';
}

function kf_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kf_auth_text($key);
    }
    $colors = '--kf-auth-c:' . kf_member_look('brand') . ';--kf-auth-h:' . kf_member_look('header') . ';--kf-auth-a:' . kf_member_look('accent');
    return '<div class="kf-turnstile kf-turnstile-mode-' . esc_attr($mode) . '" data-kf-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KF_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kf-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kf-turnstile-shade"' . ($mode === 'popup' ? ' data-kf-auth-close' : '') . '></div>'
        . kf_auth_frame($mode, kf_auth_panels($state))
        . '</div>';
}

function kf_auth_page(array $state): void
{
    if (kf_pretty_enabled()) {
        ob_start('kf_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kf_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kf_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KF_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kf_member_asset('css/auth.css')); ?>">
</head>
<body class="kf-turnstile-page">
<?php echo kf_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kf_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
