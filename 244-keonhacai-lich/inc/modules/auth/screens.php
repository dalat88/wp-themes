<?php

defined('ABSPATH') || exit;

function knli_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knli-doorway-' . str_replace(array('knli_auth_', '_'), array('', '-'), $name);
    return '<div class="knli-doorway-field"><label for="' . esc_attr($id) . '">' . esc_html(knli_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knli-doorway-eye" type="button" data-knli-auth-eye aria-label="' . esc_attr(knli_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knli_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knli-doorway-hint">' . esc_html(knli_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knli_auth_passwords(string $first, string $second): string
{
    return knli_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knli_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knli_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knli_auth_url($view)) . '" data-knli-auth-go="' . esc_attr($view) . '">' . esc_html(knli_auth_text($label)) . '</a>';
}

function knli_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knli-doorway-foot">' . esc_html(knli_auth_text($text)) . ' ' . knli_auth_go($view, $label) . '</p>';
}

function knli_auth_other(string $view, string $label): string
{
    return '<p class="knli-doorway-or"><span>' . esc_html(knli_auth_text('or')) . '</span></p>' . knli_auth_go($view, $label, 'knli-doorway-ghost');
}

function knli_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knli_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knli-doorway-agree"><input type="checkbox" name="knli_auth_agree" value="1" required><span>' . esc_html(knli_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knli_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knli_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knli-doorway-form" method="post" action="' . esc_url(knli_auth_url($view)) . '"' . ($otp !== '' ? ' data-knli-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knli_auth_nonce" value="' . esc_attr(wp_create_nonce('knli_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knli-doorway-btn" type="submit">' . esc_html(knli_auth_text($button)) . '</button></form>';
}

function knli_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knli-doorway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knli-doorway-panel" data-knli-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knli-doorway-title">' . esc_html(knli_auth_text($view . '_title')) . '</h1>'
        . '<p class="knli-doorway-lead">' . esc_html(knli_auth_text($view . '_lead')) . '</p>'
        . '<div data-knli-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knli_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knli_auth_panel('setpass', $state, knli_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knli_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knli_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knli-auth-email');
    $login = knli_auth_form('login', $state, knli_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knli_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knli-doorway-row"><label class="knli-doorway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knli_auth_text('remember')) . '</span></label>' . knli_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knli_auth_other('code', 'code_title')
        . knli_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knli_auth_form('register', $state, knli_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knli_auth_passwords('knli_auth_pass', 'knli_auth_pass2') . knli_auth_agree(), 'register_button', 'register')
        : '<p class="knli-doorway-alert">' . esc_html(knli_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knli-doorway-form" data-knli-auth-code novalidate>'
        . '<p class="knli-doorway-sent">' . esc_html(knli_auth_text('otp_to')) . ' <b data-knli-auth-to></b></p>'
        . '<input class="knli-doorway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knli_auth_text('otp_label')) . '">'
        . '<p class="knli-doorway-note" data-knli-auth-note role="status"></p>'
        . '<button class="knli-doorway-btn" type="submit">' . esc_html(knli_auth_text('otp_button')) . '</button>'
        . '<p class="knli-doorway-row"><button class="knli-doorway-text" type="button" data-knli-auth-back>' . esc_html(knli_auth_text('otp_back')) . '</button>'
        . '<button class="knli-doorway-text" type="button" data-knli-auth-resend>' . esc_html(knli_auth_text('resend')) . '</button></p></form>';
    return knli_auth_panel('login', $state, $login)
        . knli_auth_panel('register', $state, $register . knli_auth_foot('have_account', 'login', 'login_now'))
        . knli_auth_panel('code', $state, knli_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knli_auth_other('login', 'with_password') . knli_auth_foot('no_account', 'register', 'register_now'))
        . knli_auth_panel('lost', $state, knli_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knli_auth_foot('remembered', 'login', 'login_now'))
        . knli_auth_panel('otp', $state, $code);
}

function knli_auth_brand(): string
{
    $brand = knli_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knli-doorway-brand">' . $brand . '</div>';
}

function knli_auth_close(string $mode): string
{
    return '<a class="knli-doorway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knli-auth-close' : '') . ' aria-label="' . esc_attr(knli_auth_text('close')) . '">&times;</a>';
}

function knli_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knli_auth_text($key);
    }
    $colors = '--knli-auth-c:' . knli_member_look('brand') . ';--knli-auth-h:' . knli_member_look('header') . ';--knli-auth-a:' . knli_member_look('accent');
    return '<div class="knli-doorway knli-doorway-mode-' . esc_attr($mode) . '" data-knli-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNLI_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knli-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knli-doorway-shade"' . ($mode === 'popup' ? ' data-knli-auth-close' : '') . '></div>'
        . knli_auth_frame($mode, knli_auth_panels($state))
        . '</div>';
}

function knli_auth_page(array $state): void
{
    if (knli_pretty_enabled()) {
        ob_start('knli_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knli_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knli_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNLI_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knli_member_asset('css/auth.css')); ?>">
</head>
<body class="knli-doorway-page">
<?php echo knli_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knli_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
