<?php

defined('ABSPATH') || exit;

function tlh_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'tlh-idcheck-' . str_replace(array('tlh_auth_', '_'), array('', '-'), $name);
    return '<div class="tlh-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(tlh_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="tlh-idcheck-eye" type="button" data-tlh-auth-eye aria-label="' . esc_attr(tlh_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(tlh_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="tlh-idcheck-hint">' . esc_html(tlh_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function tlh_auth_passwords(string $first, string $second): string
{
    return tlh_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . tlh_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function tlh_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(tlh_auth_url($view)) . '" data-tlh-auth-go="' . esc_attr($view) . '">' . esc_html(tlh_auth_text($label)) . '</a>';
}

function tlh_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="tlh-idcheck-foot">' . esc_html(tlh_auth_text($text)) . ' ' . tlh_auth_go($view, $label) . '</p>';
}

function tlh_auth_other(string $view, string $label): string
{
    return '<p class="tlh-idcheck-or"><span>' . esc_html(tlh_auth_text('or')) . '</span></p>' . tlh_auth_go($view, $label, 'tlh-idcheck-ghost');
}

function tlh_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(tlh_auth_text($label)) . '</a>';
        }
    }
    return '<label class="tlh-idcheck-agree"><input type="checkbox" name="tlh_auth_agree" value="1" required><span>' . esc_html(tlh_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(tlh_auth_text('and')) . ' ', $links) . '</span></label>';
}

function tlh_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="tlh-idcheck-form" method="post" action="' . esc_url(tlh_auth_url($view)) . '"' . ($otp !== '' ? ' data-tlh-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="tlh_auth_nonce" value="' . esc_attr(wp_create_nonce('tlh_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="tlh-idcheck-btn" type="submit">' . esc_html(tlh_auth_text($button)) . '</button></form>';
}

function tlh_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="tlh-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="tlh-idcheck-panel" data-tlh-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="tlh-idcheck-title">' . esc_html(tlh_auth_text($view . '_title')) . '</h1>'
        . '<p class="tlh-idcheck-lead">' . esc_html(tlh_auth_text($view . '_lead')) . '</p>'
        . '<div data-tlh-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function tlh_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return tlh_auth_panel('setpass', $state, tlh_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . tlh_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => tlh_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-tlh-auth-email');
    $login = tlh_auth_form('login', $state, tlh_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . tlh_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="tlh-idcheck-row"><label class="tlh-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(tlh_auth_text('remember')) . '</span></label>' . tlh_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . tlh_auth_other('code', 'code_title')
        . tlh_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? tlh_auth_form('register', $state, tlh_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . tlh_auth_passwords('tlh_auth_pass', 'tlh_auth_pass2') . tlh_auth_agree(), 'register_button', 'register')
        : '<p class="tlh-idcheck-alert">' . esc_html(tlh_auth_text('registration_closed')) . '</p>';
    $code = '<form class="tlh-idcheck-form" data-tlh-auth-code novalidate>'
        . '<p class="tlh-idcheck-sent">' . esc_html(tlh_auth_text('otp_to')) . ' <b data-tlh-auth-to></b></p>'
        . '<input class="tlh-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(tlh_auth_text('otp_label')) . '">'
        . '<p class="tlh-idcheck-note" data-tlh-auth-note role="status"></p>'
        . '<button class="tlh-idcheck-btn" type="submit">' . esc_html(tlh_auth_text('otp_button')) . '</button>'
        . '<p class="tlh-idcheck-row"><button class="tlh-idcheck-text" type="button" data-tlh-auth-back>' . esc_html(tlh_auth_text('otp_back')) . '</button>'
        . '<button class="tlh-idcheck-text" type="button" data-tlh-auth-resend>' . esc_html(tlh_auth_text('resend')) . '</button></p></form>';
    return tlh_auth_panel('login', $state, $login)
        . tlh_auth_panel('register', $state, $register . tlh_auth_foot('have_account', 'login', 'login_now'))
        . tlh_auth_panel('code', $state, tlh_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . tlh_auth_other('login', 'with_password') . tlh_auth_foot('no_account', 'register', 'register_now'))
        . tlh_auth_panel('lost', $state, tlh_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . tlh_auth_foot('remembered', 'login', 'login_now'))
        . tlh_auth_panel('otp', $state, $code);
}

function tlh_auth_brand(): string
{
    $brand = tlh_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="tlh-idcheck-brand">' . $brand . '</div>';
}

function tlh_auth_close(string $mode): string
{
    return '<a class="tlh-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-tlh-auth-close' : '') . ' aria-label="' . esc_attr(tlh_auth_text('close')) . '">&times;</a>';
}

function tlh_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = tlh_auth_text($key);
    }
    $colors = '--tlh-auth-c:' . tlh_member_look('brand') . ';--tlh-auth-h:' . tlh_member_look('header') . ';--tlh-auth-a:' . tlh_member_look('accent');
    return '<div class="tlh-idcheck tlh-idcheck-mode-' . esc_attr($mode) . '" data-tlh-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(TLH_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-tlh-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="tlh-idcheck-shade"' . ($mode === 'popup' ? ' data-tlh-auth-close' : '') . '></div>'
        . tlh_auth_frame($mode, tlh_auth_panels($state))
        . '</div>';
}

function tlh_auth_page(array $state): void
{
    if (tlh_pretty_enabled()) {
        ob_start('tlh_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(tlh_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php tlh_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(TLH_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(tlh_member_asset('css/auth.css')); ?>">
</head>
<body class="tlh-idcheck-page">
<?php echo tlh_auth_card('page', $state); ?>
<script src="<?php echo esc_url(tlh_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
