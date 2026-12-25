<?php

defined('ABSPATH') || exit;

function kbh_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kbh-turnstile-' . str_replace(array('kbh_auth_', '_'), array('', '-'), $name);
    return '<div class="kbh-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(kbh_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kbh-turnstile-eye" type="button" data-kbh-auth-eye aria-label="' . esc_attr(kbh_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kbh_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kbh-turnstile-hint">' . esc_html(kbh_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kbh_auth_passwords(string $first, string $second): string
{
    return kbh_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kbh_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kbh_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kbh_auth_url($view)) . '" data-kbh-auth-go="' . esc_attr($view) . '">' . esc_html(kbh_auth_text($label)) . '</a>';
}

function kbh_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kbh-turnstile-foot">' . esc_html(kbh_auth_text($text)) . ' ' . kbh_auth_go($view, $label) . '</p>';
}

function kbh_auth_other(string $view, string $label): string
{
    return '<p class="kbh-turnstile-or"><span>' . esc_html(kbh_auth_text('or')) . '</span></p>' . kbh_auth_go($view, $label, 'kbh-turnstile-ghost');
}

function kbh_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kbh_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kbh-turnstile-agree"><input type="checkbox" name="kbh_auth_agree" value="1" required><span>' . esc_html(kbh_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kbh_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kbh_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kbh-turnstile-form" method="post" action="' . esc_url(kbh_auth_url($view)) . '"' . ($otp !== '' ? ' data-kbh-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kbh_auth_nonce" value="' . esc_attr(wp_create_nonce('kbh_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kbh-turnstile-btn" type="submit">' . esc_html(kbh_auth_text($button)) . '</button></form>';
}

function kbh_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kbh-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kbh-turnstile-panel" data-kbh-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kbh-turnstile-title">' . esc_html(kbh_auth_text($view . '_title')) . '</h1>'
        . '<p class="kbh-turnstile-lead">' . esc_html(kbh_auth_text($view . '_lead')) . '</p>'
        . '<div data-kbh-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kbh_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kbh_auth_panel('setpass', $state, kbh_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kbh_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kbh_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kbh-auth-email');
    $login = kbh_auth_form('login', $state, kbh_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kbh_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kbh-turnstile-row"><label class="kbh-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kbh_auth_text('remember')) . '</span></label>' . kbh_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kbh_auth_other('code', 'code_title')
        . kbh_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kbh_auth_form('register', $state, kbh_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kbh_auth_passwords('kbh_auth_pass', 'kbh_auth_pass2') . kbh_auth_agree(), 'register_button', 'register')
        : '<p class="kbh-turnstile-alert">' . esc_html(kbh_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kbh-turnstile-form" data-kbh-auth-code novalidate>'
        . '<p class="kbh-turnstile-sent">' . esc_html(kbh_auth_text('otp_to')) . ' <b data-kbh-auth-to></b></p>'
        . '<input class="kbh-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kbh_auth_text('otp_label')) . '">'
        . '<p class="kbh-turnstile-note" data-kbh-auth-note role="status"></p>'
        . '<button class="kbh-turnstile-btn" type="submit">' . esc_html(kbh_auth_text('otp_button')) . '</button>'
        . '<p class="kbh-turnstile-row"><button class="kbh-turnstile-text" type="button" data-kbh-auth-back>' . esc_html(kbh_auth_text('otp_back')) . '</button>'
        . '<button class="kbh-turnstile-text" type="button" data-kbh-auth-resend>' . esc_html(kbh_auth_text('resend')) . '</button></p></form>';
    return kbh_auth_panel('login', $state, $login)
        . kbh_auth_panel('register', $state, $register . kbh_auth_foot('have_account', 'login', 'login_now'))
        . kbh_auth_panel('code', $state, kbh_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kbh_auth_other('login', 'with_password') . kbh_auth_foot('no_account', 'register', 'register_now'))
        . kbh_auth_panel('lost', $state, kbh_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kbh_auth_foot('remembered', 'login', 'login_now'))
        . kbh_auth_panel('otp', $state, $code);
}

function kbh_auth_brand(): string
{
    $brand = kbh_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kbh-turnstile-brand">' . $brand . '</div>';
}

function kbh_auth_close(string $mode): string
{
    return '<a class="kbh-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kbh-auth-close' : '') . ' aria-label="' . esc_attr(kbh_auth_text('close')) . '">&times;</a>';
}

function kbh_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kbh_auth_text($key);
    }
    $colors = '--kbh-auth-c:' . kbh_member_look('brand') . ';--kbh-auth-h:' . kbh_member_look('header') . ';--kbh-auth-a:' . kbh_member_look('accent');
    return '<div class="kbh-turnstile kbh-turnstile-mode-' . esc_attr($mode) . '" data-kbh-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KBH_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kbh-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kbh-turnstile-shade"' . ($mode === 'popup' ? ' data-kbh-auth-close' : '') . '></div>'
        . kbh_auth_frame($mode, kbh_auth_panels($state))
        . '</div>';
}

function kbh_auth_page(array $state): void
{
    if (kbh_pretty_enabled()) {
        ob_start('kbh_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kbh_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kbh_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KBH_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kbh_member_asset('css/auth.css')); ?>">
</head>
<body class="kbh-turnstile-page">
<?php echo kbh_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kbh_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
