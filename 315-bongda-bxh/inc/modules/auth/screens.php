<?php

defined('ABSPATH') || exit;

function bdbh_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bdbh-lockbox-' . str_replace(array('bdbh_auth_', '_'), array('', '-'), $name);
    return '<div class="bdbh-lockbox-field"><label for="' . esc_attr($id) . '">' . esc_html(bdbh_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bdbh-lockbox-eye" type="button" data-bdbh-auth-eye aria-label="' . esc_attr(bdbh_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bdbh_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bdbh-lockbox-hint">' . esc_html(bdbh_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bdbh_auth_passwords(string $first, string $second): string
{
    return bdbh_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bdbh_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bdbh_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bdbh_auth_url($view)) . '" data-bdbh-auth-go="' . esc_attr($view) . '">' . esc_html(bdbh_auth_text($label)) . '</a>';
}

function bdbh_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bdbh-lockbox-foot">' . esc_html(bdbh_auth_text($text)) . ' ' . bdbh_auth_go($view, $label) . '</p>';
}

function bdbh_auth_other(string $view, string $label): string
{
    return '<p class="bdbh-lockbox-or"><span>' . esc_html(bdbh_auth_text('or')) . '</span></p>' . bdbh_auth_go($view, $label, 'bdbh-lockbox-ghost');
}

function bdbh_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bdbh_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bdbh-lockbox-agree"><input type="checkbox" name="bdbh_auth_agree" value="1" required><span>' . esc_html(bdbh_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bdbh_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bdbh_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bdbh-lockbox-form" method="post" action="' . esc_url(bdbh_auth_url($view)) . '"' . ($otp !== '' ? ' data-bdbh-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bdbh_auth_nonce" value="' . esc_attr(wp_create_nonce('bdbh_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bdbh-lockbox-btn" type="submit">' . esc_html(bdbh_auth_text($button)) . '</button></form>';
}

function bdbh_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bdbh-lockbox-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bdbh-lockbox-panel" data-bdbh-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bdbh-lockbox-title">' . esc_html(bdbh_auth_text($view . '_title')) . '</h1>'
        . '<p class="bdbh-lockbox-lead">' . esc_html(bdbh_auth_text($view . '_lead')) . '</p>'
        . '<div data-bdbh-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bdbh_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bdbh_auth_panel('setpass', $state, bdbh_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bdbh_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bdbh_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bdbh-auth-email');
    $login = bdbh_auth_form('login', $state, bdbh_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bdbh_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bdbh-lockbox-row"><label class="bdbh-lockbox-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bdbh_auth_text('remember')) . '</span></label>' . bdbh_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bdbh_auth_other('code', 'code_title')
        . bdbh_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bdbh_auth_form('register', $state, bdbh_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bdbh_auth_passwords('bdbh_auth_pass', 'bdbh_auth_pass2') . bdbh_auth_agree(), 'register_button', 'register')
        : '<p class="bdbh-lockbox-alert">' . esc_html(bdbh_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bdbh-lockbox-form" data-bdbh-auth-code novalidate>'
        . '<p class="bdbh-lockbox-sent">' . esc_html(bdbh_auth_text('otp_to')) . ' <b data-bdbh-auth-to></b></p>'
        . '<input class="bdbh-lockbox-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bdbh_auth_text('otp_label')) . '">'
        . '<p class="bdbh-lockbox-note" data-bdbh-auth-note role="status"></p>'
        . '<button class="bdbh-lockbox-btn" type="submit">' . esc_html(bdbh_auth_text('otp_button')) . '</button>'
        . '<p class="bdbh-lockbox-row"><button class="bdbh-lockbox-text" type="button" data-bdbh-auth-back>' . esc_html(bdbh_auth_text('otp_back')) . '</button>'
        . '<button class="bdbh-lockbox-text" type="button" data-bdbh-auth-resend>' . esc_html(bdbh_auth_text('resend')) . '</button></p></form>';
    return bdbh_auth_panel('login', $state, $login)
        . bdbh_auth_panel('register', $state, $register . bdbh_auth_foot('have_account', 'login', 'login_now'))
        . bdbh_auth_panel('code', $state, bdbh_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bdbh_auth_other('login', 'with_password') . bdbh_auth_foot('no_account', 'register', 'register_now'))
        . bdbh_auth_panel('lost', $state, bdbh_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bdbh_auth_foot('remembered', 'login', 'login_now'))
        . bdbh_auth_panel('otp', $state, $code);
}

function bdbh_auth_brand(): string
{
    $brand = bdbh_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bdbh-lockbox-brand">' . $brand . '</div>';
}

function bdbh_auth_close(string $mode): string
{
    return '<a class="bdbh-lockbox-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bdbh-auth-close' : '') . ' aria-label="' . esc_attr(bdbh_auth_text('close')) . '">&times;</a>';
}

function bdbh_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bdbh_auth_text($key);
    }
    $colors = '--bdbh-auth-c:' . bdbh_member_look('brand') . ';--bdbh-auth-h:' . bdbh_member_look('header') . ';--bdbh-auth-a:' . bdbh_member_look('accent');
    return '<div class="bdbh-lockbox bdbh-lockbox-mode-' . esc_attr($mode) . '" data-bdbh-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BDBH_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bdbh-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bdbh-lockbox-shade"' . ($mode === 'popup' ? ' data-bdbh-auth-close' : '') . '></div>'
        . bdbh_auth_frame($mode, bdbh_auth_panels($state))
        . '</div>';
}

function bdbh_auth_page(array $state): void
{
    if (bdbh_pretty_enabled()) {
        ob_start('bdbh_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bdbh_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bdbh_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BDBH_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bdbh_member_asset('css/auth.css')); ?>">
</head>
<body class="bdbh-lockbox-page">
<?php echo bdbh_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bdbh_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
