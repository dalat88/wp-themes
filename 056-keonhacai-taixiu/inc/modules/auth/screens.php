<?php

defined('ABSPATH') || exit;

function knou_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knou-lockbox-' . str_replace(array('knou_auth_', '_'), array('', '-'), $name);
    return '<div class="knou-lockbox-field"><label for="' . esc_attr($id) . '">' . esc_html(knou_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knou-lockbox-eye" type="button" data-knou-auth-eye aria-label="' . esc_attr(knou_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knou_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knou-lockbox-hint">' . esc_html(knou_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knou_auth_passwords(string $first, string $second): string
{
    return knou_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knou_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knou_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knou_auth_url($view)) . '" data-knou-auth-go="' . esc_attr($view) . '">' . esc_html(knou_auth_text($label)) . '</a>';
}

function knou_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knou-lockbox-foot">' . esc_html(knou_auth_text($text)) . ' ' . knou_auth_go($view, $label) . '</p>';
}

function knou_auth_other(string $view, string $label): string
{
    return '<p class="knou-lockbox-or"><span>' . esc_html(knou_auth_text('or')) . '</span></p>' . knou_auth_go($view, $label, 'knou-lockbox-ghost');
}

function knou_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knou_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knou-lockbox-agree"><input type="checkbox" name="knou_auth_agree" value="1" required><span>' . esc_html(knou_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knou_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knou_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knou-lockbox-form" method="post" action="' . esc_url(knou_auth_url($view)) . '"' . ($otp !== '' ? ' data-knou-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knou_auth_nonce" value="' . esc_attr(wp_create_nonce('knou_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knou-lockbox-btn" type="submit">' . esc_html(knou_auth_text($button)) . '</button></form>';
}

function knou_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knou-lockbox-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knou-lockbox-panel" data-knou-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knou-lockbox-title">' . esc_html(knou_auth_text($view . '_title')) . '</h1>'
        . '<p class="knou-lockbox-lead">' . esc_html(knou_auth_text($view . '_lead')) . '</p>'
        . '<div data-knou-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knou_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knou_auth_panel('setpass', $state, knou_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knou_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knou_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knou-auth-email');
    $login = knou_auth_form('login', $state, knou_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knou_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knou-lockbox-row"><label class="knou-lockbox-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knou_auth_text('remember')) . '</span></label>' . knou_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knou_auth_other('code', 'code_title')
        . knou_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knou_auth_form('register', $state, knou_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knou_auth_passwords('knou_auth_pass', 'knou_auth_pass2') . knou_auth_agree(), 'register_button', 'register')
        : '<p class="knou-lockbox-alert">' . esc_html(knou_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knou-lockbox-form" data-knou-auth-code novalidate>'
        . '<p class="knou-lockbox-sent">' . esc_html(knou_auth_text('otp_to')) . ' <b data-knou-auth-to></b></p>'
        . '<input class="knou-lockbox-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knou_auth_text('otp_label')) . '">'
        . '<p class="knou-lockbox-note" data-knou-auth-note role="status"></p>'
        . '<button class="knou-lockbox-btn" type="submit">' . esc_html(knou_auth_text('otp_button')) . '</button>'
        . '<p class="knou-lockbox-row"><button class="knou-lockbox-text" type="button" data-knou-auth-back>' . esc_html(knou_auth_text('otp_back')) . '</button>'
        . '<button class="knou-lockbox-text" type="button" data-knou-auth-resend>' . esc_html(knou_auth_text('resend')) . '</button></p></form>';
    return knou_auth_panel('login', $state, $login)
        . knou_auth_panel('register', $state, $register . knou_auth_foot('have_account', 'login', 'login_now'))
        . knou_auth_panel('code', $state, knou_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knou_auth_other('login', 'with_password') . knou_auth_foot('no_account', 'register', 'register_now'))
        . knou_auth_panel('lost', $state, knou_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knou_auth_foot('remembered', 'login', 'login_now'))
        . knou_auth_panel('otp', $state, $code);
}

function knou_auth_brand(): string
{
    $brand = knou_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knou-lockbox-brand">' . $brand . '</div>';
}

function knou_auth_close(string $mode): string
{
    return '<a class="knou-lockbox-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knou-auth-close' : '') . ' aria-label="' . esc_attr(knou_auth_text('close')) . '">&times;</a>';
}

function knou_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knou_auth_text($key);
    }
    $colors = '--knou-auth-c:' . knou_member_look('brand') . ';--knou-auth-h:' . knou_member_look('header') . ';--knou-auth-a:' . knou_member_look('accent');
    return '<div class="knou-lockbox knou-lockbox-mode-' . esc_attr($mode) . '" data-knou-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNOU_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knou-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knou-lockbox-shade"' . ($mode === 'popup' ? ' data-knou-auth-close' : '') . '></div>'
        . knou_auth_frame($mode, knou_auth_panels($state))
        . '</div>';
}

function knou_auth_page(array $state): void
{
    if (knou_pretty_enabled()) {
        ob_start('knou_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knou_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knou_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNOU_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knou_member_asset('css/auth.css')); ?>">
</head>
<body class="knou-lockbox-page">
<?php echo knou_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knou_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
