<?php

defined('ABSPATH') || exit;

function knp_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knp-gate-' . str_replace(array('knp_auth_', '_'), array('', '-'), $name);
    return '<div class="knp-gate-field"><label for="' . esc_attr($id) . '">' . esc_html(knp_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knp-gate-eye" type="button" data-knp-auth-eye aria-label="' . esc_attr(knp_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knp_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knp-gate-hint">' . esc_html(knp_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knp_auth_passwords(string $first, string $second): string
{
    return knp_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knp_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knp_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knp_auth_url($view)) . '" data-knp-auth-go="' . esc_attr($view) . '">' . esc_html(knp_auth_text($label)) . '</a>';
}

function knp_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knp-gate-foot">' . esc_html(knp_auth_text($text)) . ' ' . knp_auth_go($view, $label) . '</p>';
}

function knp_auth_other(string $view, string $label): string
{
    return '<p class="knp-gate-or"><span>' . esc_html(knp_auth_text('or')) . '</span></p>' . knp_auth_go($view, $label, 'knp-gate-ghost');
}

function knp_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knp_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knp-gate-agree"><input type="checkbox" name="knp_auth_agree" value="1" required><span>' . esc_html(knp_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knp_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knp_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knp-gate-form" method="post" action="' . esc_url(knp_auth_url($view)) . '"' . ($otp !== '' ? ' data-knp-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knp_auth_nonce" value="' . esc_attr(wp_create_nonce('knp_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knp-gate-btn" type="submit">' . esc_html(knp_auth_text($button)) . '</button></form>';
}

function knp_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knp-gate-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knp-gate-panel" data-knp-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knp-gate-title">' . esc_html(knp_auth_text($view . '_title')) . '</h1>'
        . '<p class="knp-gate-lead">' . esc_html(knp_auth_text($view . '_lead')) . '</p>'
        . '<div data-knp-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knp_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knp_auth_panel('setpass', $state, knp_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knp_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knp_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knp-auth-email');
    $login = knp_auth_form('login', $state, knp_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knp_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knp-gate-row"><label class="knp-gate-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knp_auth_text('remember')) . '</span></label>' . knp_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knp_auth_other('code', 'code_title')
        . knp_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knp_auth_form('register', $state, knp_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knp_auth_passwords('knp_auth_pass', 'knp_auth_pass2') . knp_auth_agree(), 'register_button', 'register')
        : '<p class="knp-gate-alert">' . esc_html(knp_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knp-gate-form" data-knp-auth-code novalidate>'
        . '<p class="knp-gate-sent">' . esc_html(knp_auth_text('otp_to')) . ' <b data-knp-auth-to></b></p>'
        . '<input class="knp-gate-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knp_auth_text('otp_label')) . '">'
        . '<p class="knp-gate-note" data-knp-auth-note role="status"></p>'
        . '<button class="knp-gate-btn" type="submit">' . esc_html(knp_auth_text('otp_button')) . '</button>'
        . '<p class="knp-gate-row"><button class="knp-gate-text" type="button" data-knp-auth-back>' . esc_html(knp_auth_text('otp_back')) . '</button>'
        . '<button class="knp-gate-text" type="button" data-knp-auth-resend>' . esc_html(knp_auth_text('resend')) . '</button></p></form>';
    return knp_auth_panel('login', $state, $login)
        . knp_auth_panel('register', $state, $register . knp_auth_foot('have_account', 'login', 'login_now'))
        . knp_auth_panel('code', $state, knp_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knp_auth_other('login', 'with_password') . knp_auth_foot('no_account', 'register', 'register_now'))
        . knp_auth_panel('lost', $state, knp_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knp_auth_foot('remembered', 'login', 'login_now'))
        . knp_auth_panel('otp', $state, $code);
}

function knp_auth_brand(): string
{
    $brand = knp_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knp-gate-brand">' . $brand . '</div>';
}

function knp_auth_close(string $mode): string
{
    return '<a class="knp-gate-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knp-auth-close' : '') . ' aria-label="' . esc_attr(knp_auth_text('close')) . '">&times;</a>';
}

function knp_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knp_auth_text($key);
    }
    $colors = '--knp-auth-c:' . knp_member_look('brand') . ';--knp-auth-h:' . knp_member_look('header') . ';--knp-auth-a:' . knp_member_look('accent');
    return '<div class="knp-gate knp-gate-mode-' . esc_attr($mode) . '" data-knp-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNP_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knp-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knp-gate-shade"' . ($mode === 'popup' ? ' data-knp-auth-close' : '') . '></div>'
        . knp_auth_frame($mode, knp_auth_panels($state))
        . '</div>';
}

function knp_auth_page(array $state): void
{
    if (knp_pretty_enabled()) {
        ob_start('knp_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knp_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knp_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNP_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knp_member_asset('css/auth.css')); ?>">
</head>
<body class="knp-gate-page">
<?php echo knp_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knp_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
