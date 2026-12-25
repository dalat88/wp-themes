<?php

defined('ABSPATH') || exit;

function xs_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'xs-idcheck-' . str_replace(array('xs_auth_', '_'), array('', '-'), $name);
    return '<div class="xs-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(xs_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="xs-idcheck-eye" type="button" data-xs-auth-eye aria-label="' . esc_attr(xs_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(xs_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="xs-idcheck-hint">' . esc_html(xs_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function xs_auth_passwords(string $first, string $second): string
{
    return xs_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . xs_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function xs_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(xs_auth_url($view)) . '" data-xs-auth-go="' . esc_attr($view) . '">' . esc_html(xs_auth_text($label)) . '</a>';
}

function xs_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="xs-idcheck-foot">' . esc_html(xs_auth_text($text)) . ' ' . xs_auth_go($view, $label) . '</p>';
}

function xs_auth_other(string $view, string $label): string
{
    return '<p class="xs-idcheck-or"><span>' . esc_html(xs_auth_text('or')) . '</span></p>' . xs_auth_go($view, $label, 'xs-idcheck-ghost');
}

function xs_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(xs_auth_text($label)) . '</a>';
        }
    }
    return '<label class="xs-idcheck-agree"><input type="checkbox" name="xs_auth_agree" value="1" required><span>' . esc_html(xs_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(xs_auth_text('and')) . ' ', $links) . '</span></label>';
}

function xs_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="xs-idcheck-form" method="post" action="' . esc_url(xs_auth_url($view)) . '"' . ($otp !== '' ? ' data-xs-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="xs_auth_nonce" value="' . esc_attr(wp_create_nonce('xs_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="xs-idcheck-btn" type="submit">' . esc_html(xs_auth_text($button)) . '</button></form>';
}

function xs_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="xs-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="xs-idcheck-panel" data-xs-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="xs-idcheck-title">' . esc_html(xs_auth_text($view . '_title')) . '</h1>'
        . '<p class="xs-idcheck-lead">' . esc_html(xs_auth_text($view . '_lead')) . '</p>'
        . '<div data-xs-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function xs_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return xs_auth_panel('setpass', $state, xs_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . xs_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => xs_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-xs-auth-email');
    $login = xs_auth_form('login', $state, xs_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . xs_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="xs-idcheck-row"><label class="xs-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(xs_auth_text('remember')) . '</span></label>' . xs_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . xs_auth_other('code', 'code_title')
        . xs_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? xs_auth_form('register', $state, xs_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . xs_auth_passwords('xs_auth_pass', 'xs_auth_pass2') . xs_auth_agree(), 'register_button', 'register')
        : '<p class="xs-idcheck-alert">' . esc_html(xs_auth_text('registration_closed')) . '</p>';
    $code = '<form class="xs-idcheck-form" data-xs-auth-code novalidate>'
        . '<p class="xs-idcheck-sent">' . esc_html(xs_auth_text('otp_to')) . ' <b data-xs-auth-to></b></p>'
        . '<input class="xs-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(xs_auth_text('otp_label')) . '">'
        . '<p class="xs-idcheck-note" data-xs-auth-note role="status"></p>'
        . '<button class="xs-idcheck-btn" type="submit">' . esc_html(xs_auth_text('otp_button')) . '</button>'
        . '<p class="xs-idcheck-row"><button class="xs-idcheck-text" type="button" data-xs-auth-back>' . esc_html(xs_auth_text('otp_back')) . '</button>'
        . '<button class="xs-idcheck-text" type="button" data-xs-auth-resend>' . esc_html(xs_auth_text('resend')) . '</button></p></form>';
    return xs_auth_panel('login', $state, $login)
        . xs_auth_panel('register', $state, $register . xs_auth_foot('have_account', 'login', 'login_now'))
        . xs_auth_panel('code', $state, xs_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . xs_auth_other('login', 'with_password') . xs_auth_foot('no_account', 'register', 'register_now'))
        . xs_auth_panel('lost', $state, xs_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . xs_auth_foot('remembered', 'login', 'login_now'))
        . xs_auth_panel('otp', $state, $code);
}

function xs_auth_brand(): string
{
    $brand = xs_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="xs-idcheck-brand">' . $brand . '</div>';
}

function xs_auth_close(string $mode): string
{
    return '<a class="xs-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-xs-auth-close' : '') . ' aria-label="' . esc_attr(xs_auth_text('close')) . '">&times;</a>';
}

function xs_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = xs_auth_text($key);
    }
    $colors = '--xs-auth-c:' . xs_member_look('brand') . ';--xs-auth-h:' . xs_member_look('header') . ';--xs-auth-a:' . xs_member_look('accent');
    return '<div class="xs-idcheck xs-idcheck-mode-' . esc_attr($mode) . '" data-xs-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(XS_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-xs-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="xs-idcheck-shade"' . ($mode === 'popup' ? ' data-xs-auth-close' : '') . '></div>'
        . xs_auth_frame($mode, xs_auth_panels($state))
        . '</div>';
}

function xs_auth_page(array $state): void
{
    if (xs_pretty_enabled()) {
        ob_start('xs_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(xs_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php xs_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(XS_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(xs_member_asset('css/auth.css')); ?>">
</head>
<body class="xs-idcheck-page">
<?php echo xs_auth_card('page', $state); ?>
<script src="<?php echo esc_url(xs_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
