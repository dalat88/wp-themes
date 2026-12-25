<?php

defined('ABSPATH') || exit;

function utbi_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'utbi-doorway-' . str_replace(array('utbi_auth_', '_'), array('', '-'), $name);
    return '<div class="utbi-doorway-field"><label for="' . esc_attr($id) . '">' . esc_html(utbi_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="utbi-doorway-eye" type="button" data-utbi-auth-eye aria-label="' . esc_attr(utbi_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(utbi_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="utbi-doorway-hint">' . esc_html(utbi_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function utbi_auth_passwords(string $first, string $second): string
{
    return utbi_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . utbi_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function utbi_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(utbi_auth_url($view)) . '" data-utbi-auth-go="' . esc_attr($view) . '">' . esc_html(utbi_auth_text($label)) . '</a>';
}

function utbi_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="utbi-doorway-foot">' . esc_html(utbi_auth_text($text)) . ' ' . utbi_auth_go($view, $label) . '</p>';
}

function utbi_auth_other(string $view, string $label): string
{
    return '<p class="utbi-doorway-or"><span>' . esc_html(utbi_auth_text('or')) . '</span></p>' . utbi_auth_go($view, $label, 'utbi-doorway-ghost');
}

function utbi_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(utbi_auth_text($label)) . '</a>';
        }
    }
    return '<label class="utbi-doorway-agree"><input type="checkbox" name="utbi_auth_agree" value="1" required><span>' . esc_html(utbi_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(utbi_auth_text('and')) . ' ', $links) . '</span></label>';
}

function utbi_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="utbi-doorway-form" method="post" action="' . esc_url(utbi_auth_url($view)) . '"' . ($otp !== '' ? ' data-utbi-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="utbi_auth_nonce" value="' . esc_attr(wp_create_nonce('utbi_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="utbi-doorway-btn" type="submit">' . esc_html(utbi_auth_text($button)) . '</button></form>';
}

function utbi_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="utbi-doorway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="utbi-doorway-panel" data-utbi-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="utbi-doorway-title">' . esc_html(utbi_auth_text($view . '_title')) . '</h1>'
        . '<p class="utbi-doorway-lead">' . esc_html(utbi_auth_text($view . '_lead')) . '</p>'
        . '<div data-utbi-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function utbi_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return utbi_auth_panel('setpass', $state, utbi_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . utbi_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => utbi_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-utbi-auth-email');
    $login = utbi_auth_form('login', $state, utbi_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . utbi_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="utbi-doorway-row"><label class="utbi-doorway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(utbi_auth_text('remember')) . '</span></label>' . utbi_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . utbi_auth_other('code', 'code_title')
        . utbi_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? utbi_auth_form('register', $state, utbi_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . utbi_auth_passwords('utbi_auth_pass', 'utbi_auth_pass2') . utbi_auth_agree(), 'register_button', 'register')
        : '<p class="utbi-doorway-alert">' . esc_html(utbi_auth_text('registration_closed')) . '</p>';
    $code = '<form class="utbi-doorway-form" data-utbi-auth-code novalidate>'
        . '<p class="utbi-doorway-sent">' . esc_html(utbi_auth_text('otp_to')) . ' <b data-utbi-auth-to></b></p>'
        . '<input class="utbi-doorway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(utbi_auth_text('otp_label')) . '">'
        . '<p class="utbi-doorway-note" data-utbi-auth-note role="status"></p>'
        . '<button class="utbi-doorway-btn" type="submit">' . esc_html(utbi_auth_text('otp_button')) . '</button>'
        . '<p class="utbi-doorway-row"><button class="utbi-doorway-text" type="button" data-utbi-auth-back>' . esc_html(utbi_auth_text('otp_back')) . '</button>'
        . '<button class="utbi-doorway-text" type="button" data-utbi-auth-resend>' . esc_html(utbi_auth_text('resend')) . '</button></p></form>';
    return utbi_auth_panel('login', $state, $login)
        . utbi_auth_panel('register', $state, $register . utbi_auth_foot('have_account', 'login', 'login_now'))
        . utbi_auth_panel('code', $state, utbi_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . utbi_auth_other('login', 'with_password') . utbi_auth_foot('no_account', 'register', 'register_now'))
        . utbi_auth_panel('lost', $state, utbi_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . utbi_auth_foot('remembered', 'login', 'login_now'))
        . utbi_auth_panel('otp', $state, $code);
}

function utbi_auth_brand(): string
{
    $brand = utbi_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="utbi-doorway-brand">' . $brand . '</div>';
}

function utbi_auth_close(string $mode): string
{
    return '<a class="utbi-doorway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-utbi-auth-close' : '') . ' aria-label="' . esc_attr(utbi_auth_text('close')) . '">&times;</a>';
}

function utbi_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = utbi_auth_text($key);
    }
    $colors = '--utbi-auth-c:' . utbi_member_look('brand') . ';--utbi-auth-h:' . utbi_member_look('header') . ';--utbi-auth-a:' . utbi_member_look('accent');
    return '<div class="utbi-doorway utbi-doorway-mode-' . esc_attr($mode) . '" data-utbi-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(UTBI_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-utbi-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="utbi-doorway-shade"' . ($mode === 'popup' ? ' data-utbi-auth-close' : '') . '></div>'
        . utbi_auth_frame($mode, utbi_auth_panels($state))
        . '</div>';
}

function utbi_auth_page(array $state): void
{
    if (utbi_pretty_enabled()) {
        ob_start('utbi_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(utbi_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php utbi_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(UTBI_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(utbi_member_asset('css/auth.css')); ?>">
</head>
<body class="utbi-doorway-page">
<?php echo utbi_auth_card('page', $state); ?>
<script src="<?php echo esc_url(utbi_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
