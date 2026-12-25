<?php

defined('ABSPATH') || exit;

function lde_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'lde-lockbox-' . str_replace(array('lde_auth_', '_'), array('', '-'), $name);
    return '<div class="lde-lockbox-field"><label for="' . esc_attr($id) . '">' . esc_html(lde_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="lde-lockbox-eye" type="button" data-lde-auth-eye aria-label="' . esc_attr(lde_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(lde_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="lde-lockbox-hint">' . esc_html(lde_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function lde_auth_passwords(string $first, string $second): string
{
    return lde_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . lde_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function lde_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(lde_auth_url($view)) . '" data-lde-auth-go="' . esc_attr($view) . '">' . esc_html(lde_auth_text($label)) . '</a>';
}

function lde_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="lde-lockbox-foot">' . esc_html(lde_auth_text($text)) . ' ' . lde_auth_go($view, $label) . '</p>';
}

function lde_auth_other(string $view, string $label): string
{
    return '<p class="lde-lockbox-or"><span>' . esc_html(lde_auth_text('or')) . '</span></p>' . lde_auth_go($view, $label, 'lde-lockbox-ghost');
}

function lde_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(lde_auth_text($label)) . '</a>';
        }
    }
    return '<label class="lde-lockbox-agree"><input type="checkbox" name="lde_auth_agree" value="1" required><span>' . esc_html(lde_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(lde_auth_text('and')) . ' ', $links) . '</span></label>';
}

function lde_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="lde-lockbox-form" method="post" action="' . esc_url(lde_auth_url($view)) . '"' . ($otp !== '' ? ' data-lde-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="lde_auth_nonce" value="' . esc_attr(wp_create_nonce('lde_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="lde-lockbox-btn" type="submit">' . esc_html(lde_auth_text($button)) . '</button></form>';
}

function lde_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="lde-lockbox-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="lde-lockbox-panel" data-lde-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="lde-lockbox-title">' . esc_html(lde_auth_text($view . '_title')) . '</h1>'
        . '<p class="lde-lockbox-lead">' . esc_html(lde_auth_text($view . '_lead')) . '</p>'
        . '<div data-lde-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function lde_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return lde_auth_panel('setpass', $state, lde_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . lde_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => lde_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-lde-auth-email');
    $login = lde_auth_form('login', $state, lde_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . lde_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="lde-lockbox-row"><label class="lde-lockbox-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(lde_auth_text('remember')) . '</span></label>' . lde_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . lde_auth_other('code', 'code_title')
        . lde_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? lde_auth_form('register', $state, lde_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . lde_auth_passwords('lde_auth_pass', 'lde_auth_pass2') . lde_auth_agree(), 'register_button', 'register')
        : '<p class="lde-lockbox-alert">' . esc_html(lde_auth_text('registration_closed')) . '</p>';
    $code = '<form class="lde-lockbox-form" data-lde-auth-code novalidate>'
        . '<p class="lde-lockbox-sent">' . esc_html(lde_auth_text('otp_to')) . ' <b data-lde-auth-to></b></p>'
        . '<input class="lde-lockbox-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(lde_auth_text('otp_label')) . '">'
        . '<p class="lde-lockbox-note" data-lde-auth-note role="status"></p>'
        . '<button class="lde-lockbox-btn" type="submit">' . esc_html(lde_auth_text('otp_button')) . '</button>'
        . '<p class="lde-lockbox-row"><button class="lde-lockbox-text" type="button" data-lde-auth-back>' . esc_html(lde_auth_text('otp_back')) . '</button>'
        . '<button class="lde-lockbox-text" type="button" data-lde-auth-resend>' . esc_html(lde_auth_text('resend')) . '</button></p></form>';
    return lde_auth_panel('login', $state, $login)
        . lde_auth_panel('register', $state, $register . lde_auth_foot('have_account', 'login', 'login_now'))
        . lde_auth_panel('code', $state, lde_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . lde_auth_other('login', 'with_password') . lde_auth_foot('no_account', 'register', 'register_now'))
        . lde_auth_panel('lost', $state, lde_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . lde_auth_foot('remembered', 'login', 'login_now'))
        . lde_auth_panel('otp', $state, $code);
}

function lde_auth_brand(): string
{
    $brand = lde_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="lde-lockbox-brand">' . $brand . '</div>';
}

function lde_auth_close(string $mode): string
{
    return '<a class="lde-lockbox-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-lde-auth-close' : '') . ' aria-label="' . esc_attr(lde_auth_text('close')) . '">&times;</a>';
}

function lde_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = lde_auth_text($key);
    }
    $colors = '--lde-auth-c:' . lde_member_look('brand') . ';--lde-auth-h:' . lde_member_look('header') . ';--lde-auth-a:' . lde_member_look('accent');
    return '<div class="lde-lockbox lde-lockbox-mode-' . esc_attr($mode) . '" data-lde-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(LDE_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-lde-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="lde-lockbox-shade"' . ($mode === 'popup' ? ' data-lde-auth-close' : '') . '></div>'
        . lde_auth_frame($mode, lde_auth_panels($state))
        . '</div>';
}

function lde_auth_page(array $state): void
{
    if (lde_pretty_enabled()) {
        ob_start('lde_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(lde_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php lde_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(LDE_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(lde_member_asset('css/auth.css')); ?>">
</head>
<body class="lde-lockbox-page">
<?php echo lde_auth_card('page', $state); ?>
<script src="<?php echo esc_url(lde_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
