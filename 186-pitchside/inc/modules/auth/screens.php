<?php

defined('ABSPATH') || exit;

function ps_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ps-checkpoint-' . str_replace(array('ps_auth_', '_'), array('', '-'), $name);
    return '<div class="ps-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(ps_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ps-checkpoint-eye" type="button" data-ps-auth-eye aria-label="' . esc_attr(ps_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ps_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ps-checkpoint-hint">' . esc_html(ps_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ps_auth_passwords(string $first, string $second): string
{
    return ps_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ps_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ps_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ps_auth_url($view)) . '" data-ps-auth-go="' . esc_attr($view) . '">' . esc_html(ps_auth_text($label)) . '</a>';
}

function ps_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ps-checkpoint-foot">' . esc_html(ps_auth_text($text)) . ' ' . ps_auth_go($view, $label) . '</p>';
}

function ps_auth_other(string $view, string $label): string
{
    return '<p class="ps-checkpoint-or"><span>' . esc_html(ps_auth_text('or')) . '</span></p>' . ps_auth_go($view, $label, 'ps-checkpoint-ghost');
}

function ps_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ps_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ps-checkpoint-agree"><input type="checkbox" name="ps_auth_agree" value="1" required><span>' . esc_html(ps_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ps_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ps_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ps-checkpoint-form" method="post" action="' . esc_url(ps_auth_url($view)) . '"' . ($otp !== '' ? ' data-ps-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ps_auth_nonce" value="' . esc_attr(wp_create_nonce('ps_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ps-checkpoint-btn" type="submit">' . esc_html(ps_auth_text($button)) . '</button></form>';
}

function ps_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ps-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ps-checkpoint-panel" data-ps-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ps-checkpoint-title">' . esc_html(ps_auth_text($view . '_title')) . '</h1>'
        . '<p class="ps-checkpoint-lead">' . esc_html(ps_auth_text($view . '_lead')) . '</p>'
        . '<div data-ps-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ps_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ps_auth_panel('setpass', $state, ps_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ps_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ps_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ps-auth-email');
    $login = ps_auth_form('login', $state, ps_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ps_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ps-checkpoint-row"><label class="ps-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ps_auth_text('remember')) . '</span></label>' . ps_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ps_auth_other('code', 'code_title')
        . ps_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ps_auth_form('register', $state, ps_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ps_auth_passwords('ps_auth_pass', 'ps_auth_pass2') . ps_auth_agree(), 'register_button', 'register')
        : '<p class="ps-checkpoint-alert">' . esc_html(ps_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ps-checkpoint-form" data-ps-auth-code novalidate>'
        . '<p class="ps-checkpoint-sent">' . esc_html(ps_auth_text('otp_to')) . ' <b data-ps-auth-to></b></p>'
        . '<input class="ps-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ps_auth_text('otp_label')) . '">'
        . '<p class="ps-checkpoint-note" data-ps-auth-note role="status"></p>'
        . '<button class="ps-checkpoint-btn" type="submit">' . esc_html(ps_auth_text('otp_button')) . '</button>'
        . '<p class="ps-checkpoint-row"><button class="ps-checkpoint-text" type="button" data-ps-auth-back>' . esc_html(ps_auth_text('otp_back')) . '</button>'
        . '<button class="ps-checkpoint-text" type="button" data-ps-auth-resend>' . esc_html(ps_auth_text('resend')) . '</button></p></form>';
    return ps_auth_panel('login', $state, $login)
        . ps_auth_panel('register', $state, $register . ps_auth_foot('have_account', 'login', 'login_now'))
        . ps_auth_panel('code', $state, ps_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ps_auth_other('login', 'with_password') . ps_auth_foot('no_account', 'register', 'register_now'))
        . ps_auth_panel('lost', $state, ps_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ps_auth_foot('remembered', 'login', 'login_now'))
        . ps_auth_panel('otp', $state, $code);
}

function ps_auth_brand(): string
{
    $brand = ps_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ps-checkpoint-brand">' . $brand . '</div>';
}

function ps_auth_close(string $mode): string
{
    return '<a class="ps-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ps-auth-close' : '') . ' aria-label="' . esc_attr(ps_auth_text('close')) . '">&times;</a>';
}

function ps_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ps_auth_text($key);
    }
    $colors = '--ps-auth-c:' . ps_member_look('brand') . ';--ps-auth-h:' . ps_member_look('header') . ';--ps-auth-a:' . ps_member_look('accent');
    return '<div class="ps-checkpoint ps-checkpoint-mode-' . esc_attr($mode) . '" data-ps-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(PS_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ps-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ps-checkpoint-shade"' . ($mode === 'popup' ? ' data-ps-auth-close' : '') . '></div>'
        . ps_auth_frame($mode, ps_auth_panels($state))
        . '</div>';
}

function ps_auth_page(array $state): void
{
    if (ps_pretty_enabled()) {
        ob_start('ps_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ps_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ps_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(PS_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ps_member_asset('css/auth.css')); ?>">
</head>
<body class="ps-checkpoint-page">
<?php echo ps_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ps_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
