<?php

defined('ABSPATH') || exit;

function kbo_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kbo-access-' . str_replace(array('kbo_auth_', '_'), array('', '-'), $name);
    return '<div class="kbo-access-field"><label for="' . esc_attr($id) . '">' . esc_html(kbo_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kbo-access-eye" type="button" data-kbo-auth-eye aria-label="' . esc_attr(kbo_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kbo_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kbo-access-hint">' . esc_html(kbo_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kbo_auth_passwords(string $first, string $second): string
{
    return kbo_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kbo_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kbo_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kbo_auth_url($view)) . '" data-kbo-auth-go="' . esc_attr($view) . '">' . esc_html(kbo_auth_text($label)) . '</a>';
}

function kbo_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kbo-access-foot">' . esc_html(kbo_auth_text($text)) . ' ' . kbo_auth_go($view, $label) . '</p>';
}

function kbo_auth_other(string $view, string $label): string
{
    return '<p class="kbo-access-or"><span>' . esc_html(kbo_auth_text('or')) . '</span></p>' . kbo_auth_go($view, $label, 'kbo-access-ghost');
}

function kbo_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kbo_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kbo-access-agree"><input type="checkbox" name="kbo_auth_agree" value="1" required><span>' . esc_html(kbo_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kbo_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kbo_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kbo-access-form" method="post" action="' . esc_url(kbo_auth_url($view)) . '"' . ($otp !== '' ? ' data-kbo-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kbo_auth_nonce" value="' . esc_attr(wp_create_nonce('kbo_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kbo-access-btn" type="submit">' . esc_html(kbo_auth_text($button)) . '</button></form>';
}

function kbo_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kbo-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kbo-access-panel" data-kbo-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kbo-access-title">' . esc_html(kbo_auth_text($view . '_title')) . '</h1>'
        . '<p class="kbo-access-lead">' . esc_html(kbo_auth_text($view . '_lead')) . '</p>'
        . '<div data-kbo-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kbo_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kbo_auth_panel('setpass', $state, kbo_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kbo_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kbo_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kbo-auth-email');
    $login = kbo_auth_form('login', $state, kbo_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kbo_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kbo-access-row"><label class="kbo-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kbo_auth_text('remember')) . '</span></label>' . kbo_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kbo_auth_other('code', 'code_title')
        . kbo_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kbo_auth_form('register', $state, kbo_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kbo_auth_passwords('kbo_auth_pass', 'kbo_auth_pass2') . kbo_auth_agree(), 'register_button', 'register')
        : '<p class="kbo-access-alert">' . esc_html(kbo_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kbo-access-form" data-kbo-auth-code novalidate>'
        . '<p class="kbo-access-sent">' . esc_html(kbo_auth_text('otp_to')) . ' <b data-kbo-auth-to></b></p>'
        . '<input class="kbo-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kbo_auth_text('otp_label')) . '">'
        . '<p class="kbo-access-note" data-kbo-auth-note role="status"></p>'
        . '<button class="kbo-access-btn" type="submit">' . esc_html(kbo_auth_text('otp_button')) . '</button>'
        . '<p class="kbo-access-row"><button class="kbo-access-text" type="button" data-kbo-auth-back>' . esc_html(kbo_auth_text('otp_back')) . '</button>'
        . '<button class="kbo-access-text" type="button" data-kbo-auth-resend>' . esc_html(kbo_auth_text('resend')) . '</button></p></form>';
    return kbo_auth_panel('login', $state, $login)
        . kbo_auth_panel('register', $state, $register . kbo_auth_foot('have_account', 'login', 'login_now'))
        . kbo_auth_panel('code', $state, kbo_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kbo_auth_other('login', 'with_password') . kbo_auth_foot('no_account', 'register', 'register_now'))
        . kbo_auth_panel('lost', $state, kbo_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kbo_auth_foot('remembered', 'login', 'login_now'))
        . kbo_auth_panel('otp', $state, $code);
}

function kbo_auth_brand(): string
{
    $brand = kbo_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kbo-access-brand">' . $brand . '</div>';
}

function kbo_auth_close(string $mode): string
{
    return '<a class="kbo-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kbo-auth-close' : '') . ' aria-label="' . esc_attr(kbo_auth_text('close')) . '">&times;</a>';
}

function kbo_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kbo_auth_text($key);
    }
    $colors = '--kbo-auth-c:' . kbo_member_look('brand') . ';--kbo-auth-h:' . kbo_member_look('header') . ';--kbo-auth-a:' . kbo_member_look('accent');
    return '<div class="kbo-access kbo-access-mode-' . esc_attr($mode) . '" data-kbo-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KBO_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kbo-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kbo-access-shade"' . ($mode === 'popup' ? ' data-kbo-auth-close' : '') . '></div>'
        . kbo_auth_frame($mode, kbo_auth_panels($state))
        . '</div>';
}

function kbo_auth_page(array $state): void
{
    if (kbo_pretty_enabled()) {
        ob_start('kbo_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kbo_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kbo_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KBO_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kbo_member_asset('css/auth.css')); ?>">
</head>
<body class="kbo-access-page">
<?php echo kbo_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kbo_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
