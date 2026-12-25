<?php

defined('ABSPATH') || exit;

function utli_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'utli-vestibule-' . str_replace(array('utli_auth_', '_'), array('', '-'), $name);
    return '<div class="utli-vestibule-field"><label for="' . esc_attr($id) . '">' . esc_html(utli_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="utli-vestibule-eye" type="button" data-utli-auth-eye aria-label="' . esc_attr(utli_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(utli_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="utli-vestibule-hint">' . esc_html(utli_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function utli_auth_passwords(string $first, string $second): string
{
    return utli_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . utli_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function utli_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(utli_auth_url($view)) . '" data-utli-auth-go="' . esc_attr($view) . '">' . esc_html(utli_auth_text($label)) . '</a>';
}

function utli_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="utli-vestibule-foot">' . esc_html(utli_auth_text($text)) . ' ' . utli_auth_go($view, $label) . '</p>';
}

function utli_auth_other(string $view, string $label): string
{
    return '<p class="utli-vestibule-or"><span>' . esc_html(utli_auth_text('or')) . '</span></p>' . utli_auth_go($view, $label, 'utli-vestibule-ghost');
}

function utli_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(utli_auth_text($label)) . '</a>';
        }
    }
    return '<label class="utli-vestibule-agree"><input type="checkbox" name="utli_auth_agree" value="1" required><span>' . esc_html(utli_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(utli_auth_text('and')) . ' ', $links) . '</span></label>';
}

function utli_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="utli-vestibule-form" method="post" action="' . esc_url(utli_auth_url($view)) . '"' . ($otp !== '' ? ' data-utli-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="utli_auth_nonce" value="' . esc_attr(wp_create_nonce('utli_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="utli-vestibule-btn" type="submit">' . esc_html(utli_auth_text($button)) . '</button></form>';
}

function utli_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="utli-vestibule-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="utli-vestibule-panel" data-utli-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="utli-vestibule-title">' . esc_html(utli_auth_text($view . '_title')) . '</h1>'
        . '<p class="utli-vestibule-lead">' . esc_html(utli_auth_text($view . '_lead')) . '</p>'
        . '<div data-utli-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function utli_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return utli_auth_panel('setpass', $state, utli_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . utli_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => utli_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-utli-auth-email');
    $login = utli_auth_form('login', $state, utli_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . utli_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="utli-vestibule-row"><label class="utli-vestibule-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(utli_auth_text('remember')) . '</span></label>' . utli_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . utli_auth_other('code', 'code_title')
        . utli_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? utli_auth_form('register', $state, utli_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . utli_auth_passwords('utli_auth_pass', 'utli_auth_pass2') . utli_auth_agree(), 'register_button', 'register')
        : '<p class="utli-vestibule-alert">' . esc_html(utli_auth_text('registration_closed')) . '</p>';
    $code = '<form class="utli-vestibule-form" data-utli-auth-code novalidate>'
        . '<p class="utli-vestibule-sent">' . esc_html(utli_auth_text('otp_to')) . ' <b data-utli-auth-to></b></p>'
        . '<input class="utli-vestibule-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(utli_auth_text('otp_label')) . '">'
        . '<p class="utli-vestibule-note" data-utli-auth-note role="status"></p>'
        . '<button class="utli-vestibule-btn" type="submit">' . esc_html(utli_auth_text('otp_button')) . '</button>'
        . '<p class="utli-vestibule-row"><button class="utli-vestibule-text" type="button" data-utli-auth-back>' . esc_html(utli_auth_text('otp_back')) . '</button>'
        . '<button class="utli-vestibule-text" type="button" data-utli-auth-resend>' . esc_html(utli_auth_text('resend')) . '</button></p></form>';
    return utli_auth_panel('login', $state, $login)
        . utli_auth_panel('register', $state, $register . utli_auth_foot('have_account', 'login', 'login_now'))
        . utli_auth_panel('code', $state, utli_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . utli_auth_other('login', 'with_password') . utli_auth_foot('no_account', 'register', 'register_now'))
        . utli_auth_panel('lost', $state, utli_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . utli_auth_foot('remembered', 'login', 'login_now'))
        . utli_auth_panel('otp', $state, $code);
}

function utli_auth_brand(): string
{
    $brand = utli_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="utli-vestibule-brand">' . $brand . '</div>';
}

function utli_auth_close(string $mode): string
{
    return '<a class="utli-vestibule-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-utli-auth-close' : '') . ' aria-label="' . esc_attr(utli_auth_text('close')) . '">&times;</a>';
}

function utli_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = utli_auth_text($key);
    }
    $colors = '--utli-auth-c:' . utli_member_look('brand') . ';--utli-auth-h:' . utli_member_look('header') . ';--utli-auth-a:' . utli_member_look('accent');
    return '<div class="utli-vestibule utli-vestibule-mode-' . esc_attr($mode) . '" data-utli-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(UTLI_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-utli-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="utli-vestibule-shade"' . ($mode === 'popup' ? ' data-utli-auth-close' : '') . '></div>'
        . utli_auth_frame($mode, utli_auth_panels($state))
        . '</div>';
}

function utli_auth_page(array $state): void
{
    if (utli_pretty_enabled()) {
        ob_start('utli_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(utli_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php utli_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(UTLI_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(utli_member_asset('css/auth.css')); ?>">
</head>
<body class="utli-vestibule-page">
<?php echo utli_auth_card('page', $state); ?>
<script src="<?php echo esc_url(utli_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
