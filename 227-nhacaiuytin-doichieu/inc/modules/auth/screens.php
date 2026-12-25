<?php

defined('ABSPATH') || exit;

function utdc_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'utdc-vestibule-' . str_replace(array('utdc_auth_', '_'), array('', '-'), $name);
    return '<div class="utdc-vestibule-field"><label for="' . esc_attr($id) . '">' . esc_html(utdc_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="utdc-vestibule-eye" type="button" data-utdc-auth-eye aria-label="' . esc_attr(utdc_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(utdc_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="utdc-vestibule-hint">' . esc_html(utdc_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function utdc_auth_passwords(string $first, string $second): string
{
    return utdc_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . utdc_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function utdc_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(utdc_auth_url($view)) . '" data-utdc-auth-go="' . esc_attr($view) . '">' . esc_html(utdc_auth_text($label)) . '</a>';
}

function utdc_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="utdc-vestibule-foot">' . esc_html(utdc_auth_text($text)) . ' ' . utdc_auth_go($view, $label) . '</p>';
}

function utdc_auth_other(string $view, string $label): string
{
    return '<p class="utdc-vestibule-or"><span>' . esc_html(utdc_auth_text('or')) . '</span></p>' . utdc_auth_go($view, $label, 'utdc-vestibule-ghost');
}

function utdc_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(utdc_auth_text($label)) . '</a>';
        }
    }
    return '<label class="utdc-vestibule-agree"><input type="checkbox" name="utdc_auth_agree" value="1" required><span>' . esc_html(utdc_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(utdc_auth_text('and')) . ' ', $links) . '</span></label>';
}

function utdc_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="utdc-vestibule-form" method="post" action="' . esc_url(utdc_auth_url($view)) . '"' . ($otp !== '' ? ' data-utdc-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="utdc_auth_nonce" value="' . esc_attr(wp_create_nonce('utdc_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="utdc-vestibule-btn" type="submit">' . esc_html(utdc_auth_text($button)) . '</button></form>';
}

function utdc_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="utdc-vestibule-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="utdc-vestibule-panel" data-utdc-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="utdc-vestibule-title">' . esc_html(utdc_auth_text($view . '_title')) . '</h1>'
        . '<p class="utdc-vestibule-lead">' . esc_html(utdc_auth_text($view . '_lead')) . '</p>'
        . '<div data-utdc-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function utdc_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return utdc_auth_panel('setpass', $state, utdc_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . utdc_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => utdc_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-utdc-auth-email');
    $login = utdc_auth_form('login', $state, utdc_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . utdc_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="utdc-vestibule-row"><label class="utdc-vestibule-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(utdc_auth_text('remember')) . '</span></label>' . utdc_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . utdc_auth_other('code', 'code_title')
        . utdc_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? utdc_auth_form('register', $state, utdc_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . utdc_auth_passwords('utdc_auth_pass', 'utdc_auth_pass2') . utdc_auth_agree(), 'register_button', 'register')
        : '<p class="utdc-vestibule-alert">' . esc_html(utdc_auth_text('registration_closed')) . '</p>';
    $code = '<form class="utdc-vestibule-form" data-utdc-auth-code novalidate>'
        . '<p class="utdc-vestibule-sent">' . esc_html(utdc_auth_text('otp_to')) . ' <b data-utdc-auth-to></b></p>'
        . '<input class="utdc-vestibule-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(utdc_auth_text('otp_label')) . '">'
        . '<p class="utdc-vestibule-note" data-utdc-auth-note role="status"></p>'
        . '<button class="utdc-vestibule-btn" type="submit">' . esc_html(utdc_auth_text('otp_button')) . '</button>'
        . '<p class="utdc-vestibule-row"><button class="utdc-vestibule-text" type="button" data-utdc-auth-back>' . esc_html(utdc_auth_text('otp_back')) . '</button>'
        . '<button class="utdc-vestibule-text" type="button" data-utdc-auth-resend>' . esc_html(utdc_auth_text('resend')) . '</button></p></form>';
    return utdc_auth_panel('login', $state, $login)
        . utdc_auth_panel('register', $state, $register . utdc_auth_foot('have_account', 'login', 'login_now'))
        . utdc_auth_panel('code', $state, utdc_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . utdc_auth_other('login', 'with_password') . utdc_auth_foot('no_account', 'register', 'register_now'))
        . utdc_auth_panel('lost', $state, utdc_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . utdc_auth_foot('remembered', 'login', 'login_now'))
        . utdc_auth_panel('otp', $state, $code);
}

function utdc_auth_brand(): string
{
    $brand = utdc_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="utdc-vestibule-brand">' . $brand . '</div>';
}

function utdc_auth_close(string $mode): string
{
    return '<a class="utdc-vestibule-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-utdc-auth-close' : '') . ' aria-label="' . esc_attr(utdc_auth_text('close')) . '">&times;</a>';
}

function utdc_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = utdc_auth_text($key);
    }
    $colors = '--utdc-auth-c:' . utdc_member_look('brand') . ';--utdc-auth-h:' . utdc_member_look('header') . ';--utdc-auth-a:' . utdc_member_look('accent');
    return '<div class="utdc-vestibule utdc-vestibule-mode-' . esc_attr($mode) . '" data-utdc-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(UTDC_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-utdc-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="utdc-vestibule-shade"' . ($mode === 'popup' ? ' data-utdc-auth-close' : '') . '></div>'
        . utdc_auth_frame($mode, utdc_auth_panels($state))
        . '</div>';
}

function utdc_auth_page(array $state): void
{
    if (utdc_pretty_enabled()) {
        ob_start('utdc_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(utdc_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php utdc_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(UTDC_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(utdc_member_asset('css/auth.css')); ?>">
</head>
<body class="utdc-vestibule-page">
<?php echo utdc_auth_card('page', $state); ?>
<script src="<?php echo esc_url(utdc_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
