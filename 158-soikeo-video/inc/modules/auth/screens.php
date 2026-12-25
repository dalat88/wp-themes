<?php

defined('ABSPATH') || exit;

function skvd_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'skvd-gate-' . str_replace(array('skvd_auth_', '_'), array('', '-'), $name);
    return '<div class="skvd-gate-field"><label for="' . esc_attr($id) . '">' . esc_html(skvd_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="skvd-gate-eye" type="button" data-skvd-auth-eye aria-label="' . esc_attr(skvd_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(skvd_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="skvd-gate-hint">' . esc_html(skvd_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function skvd_auth_passwords(string $first, string $second): string
{
    return skvd_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . skvd_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function skvd_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(skvd_auth_url($view)) . '" data-skvd-auth-go="' . esc_attr($view) . '">' . esc_html(skvd_auth_text($label)) . '</a>';
}

function skvd_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="skvd-gate-foot">' . esc_html(skvd_auth_text($text)) . ' ' . skvd_auth_go($view, $label) . '</p>';
}

function skvd_auth_other(string $view, string $label): string
{
    return '<p class="skvd-gate-or"><span>' . esc_html(skvd_auth_text('or')) . '</span></p>' . skvd_auth_go($view, $label, 'skvd-gate-ghost');
}

function skvd_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(skvd_auth_text($label)) . '</a>';
        }
    }
    return '<label class="skvd-gate-agree"><input type="checkbox" name="skvd_auth_agree" value="1" required><span>' . esc_html(skvd_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(skvd_auth_text('and')) . ' ', $links) . '</span></label>';
}

function skvd_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="skvd-gate-form" method="post" action="' . esc_url(skvd_auth_url($view)) . '"' . ($otp !== '' ? ' data-skvd-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="skvd_auth_nonce" value="' . esc_attr(wp_create_nonce('skvd_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="skvd-gate-btn" type="submit">' . esc_html(skvd_auth_text($button)) . '</button></form>';
}

function skvd_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="skvd-gate-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="skvd-gate-panel" data-skvd-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="skvd-gate-title">' . esc_html(skvd_auth_text($view . '_title')) . '</h1>'
        . '<p class="skvd-gate-lead">' . esc_html(skvd_auth_text($view . '_lead')) . '</p>'
        . '<div data-skvd-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function skvd_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return skvd_auth_panel('setpass', $state, skvd_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . skvd_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => skvd_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-skvd-auth-email');
    $login = skvd_auth_form('login', $state, skvd_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . skvd_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="skvd-gate-row"><label class="skvd-gate-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(skvd_auth_text('remember')) . '</span></label>' . skvd_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . skvd_auth_other('code', 'code_title')
        . skvd_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? skvd_auth_form('register', $state, skvd_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . skvd_auth_passwords('skvd_auth_pass', 'skvd_auth_pass2') . skvd_auth_agree(), 'register_button', 'register')
        : '<p class="skvd-gate-alert">' . esc_html(skvd_auth_text('registration_closed')) . '</p>';
    $code = '<form class="skvd-gate-form" data-skvd-auth-code novalidate>'
        . '<p class="skvd-gate-sent">' . esc_html(skvd_auth_text('otp_to')) . ' <b data-skvd-auth-to></b></p>'
        . '<input class="skvd-gate-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(skvd_auth_text('otp_label')) . '">'
        . '<p class="skvd-gate-note" data-skvd-auth-note role="status"></p>'
        . '<button class="skvd-gate-btn" type="submit">' . esc_html(skvd_auth_text('otp_button')) . '</button>'
        . '<p class="skvd-gate-row"><button class="skvd-gate-text" type="button" data-skvd-auth-back>' . esc_html(skvd_auth_text('otp_back')) . '</button>'
        . '<button class="skvd-gate-text" type="button" data-skvd-auth-resend>' . esc_html(skvd_auth_text('resend')) . '</button></p></form>';
    return skvd_auth_panel('login', $state, $login)
        . skvd_auth_panel('register', $state, $register . skvd_auth_foot('have_account', 'login', 'login_now'))
        . skvd_auth_panel('code', $state, skvd_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . skvd_auth_other('login', 'with_password') . skvd_auth_foot('no_account', 'register', 'register_now'))
        . skvd_auth_panel('lost', $state, skvd_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . skvd_auth_foot('remembered', 'login', 'login_now'))
        . skvd_auth_panel('otp', $state, $code);
}

function skvd_auth_brand(): string
{
    $brand = skvd_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="skvd-gate-brand">' . $brand . '</div>';
}

function skvd_auth_close(string $mode): string
{
    return '<a class="skvd-gate-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-skvd-auth-close' : '') . ' aria-label="' . esc_attr(skvd_auth_text('close')) . '">&times;</a>';
}

function skvd_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = skvd_auth_text($key);
    }
    $colors = '--skvd-auth-c:' . skvd_member_look('brand') . ';--skvd-auth-h:' . skvd_member_look('header') . ';--skvd-auth-a:' . skvd_member_look('accent');
    return '<div class="skvd-gate skvd-gate-mode-' . esc_attr($mode) . '" data-skvd-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SKVD_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-skvd-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="skvd-gate-shade"' . ($mode === 'popup' ? ' data-skvd-auth-close' : '') . '></div>'
        . skvd_auth_frame($mode, skvd_auth_panels($state))
        . '</div>';
}

function skvd_auth_page(array $state): void
{
    if (skvd_pretty_enabled()) {
        ob_start('skvd_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(skvd_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php skvd_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SKVD_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(skvd_member_asset('css/auth.css')); ?>">
</head>
<body class="skvd-gate-page">
<?php echo skvd_auth_card('page', $state); ?>
<script src="<?php echo esc_url(skvd_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
