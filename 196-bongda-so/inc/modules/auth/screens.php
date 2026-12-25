<?php

defined('ABSPATH') || exit;

function bdso_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bdso-portal-' . str_replace(array('bdso_auth_', '_'), array('', '-'), $name);
    return '<div class="bdso-portal-field"><label for="' . esc_attr($id) . '">' . esc_html(bdso_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bdso-portal-eye" type="button" data-bdso-auth-eye aria-label="' . esc_attr(bdso_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bdso_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bdso-portal-hint">' . esc_html(bdso_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bdso_auth_passwords(string $first, string $second): string
{
    return bdso_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bdso_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bdso_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bdso_auth_url($view)) . '" data-bdso-auth-go="' . esc_attr($view) . '">' . esc_html(bdso_auth_text($label)) . '</a>';
}

function bdso_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bdso-portal-foot">' . esc_html(bdso_auth_text($text)) . ' ' . bdso_auth_go($view, $label) . '</p>';
}

function bdso_auth_other(string $view, string $label): string
{
    return '<p class="bdso-portal-or"><span>' . esc_html(bdso_auth_text('or')) . '</span></p>' . bdso_auth_go($view, $label, 'bdso-portal-ghost');
}

function bdso_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bdso_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bdso-portal-agree"><input type="checkbox" name="bdso_auth_agree" value="1" required><span>' . esc_html(bdso_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bdso_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bdso_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bdso-portal-form" method="post" action="' . esc_url(bdso_auth_url($view)) . '"' . ($otp !== '' ? ' data-bdso-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bdso_auth_nonce" value="' . esc_attr(wp_create_nonce('bdso_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bdso-portal-btn" type="submit">' . esc_html(bdso_auth_text($button)) . '</button></form>';
}

function bdso_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bdso-portal-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bdso-portal-panel" data-bdso-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bdso-portal-title">' . esc_html(bdso_auth_text($view . '_title')) . '</h1>'
        . '<p class="bdso-portal-lead">' . esc_html(bdso_auth_text($view . '_lead')) . '</p>'
        . '<div data-bdso-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bdso_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bdso_auth_panel('setpass', $state, bdso_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bdso_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bdso_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bdso-auth-email');
    $login = bdso_auth_form('login', $state, bdso_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bdso_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bdso-portal-row"><label class="bdso-portal-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bdso_auth_text('remember')) . '</span></label>' . bdso_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bdso_auth_other('code', 'code_title')
        . bdso_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bdso_auth_form('register', $state, bdso_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bdso_auth_passwords('bdso_auth_pass', 'bdso_auth_pass2') . bdso_auth_agree(), 'register_button', 'register')
        : '<p class="bdso-portal-alert">' . esc_html(bdso_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bdso-portal-form" data-bdso-auth-code novalidate>'
        . '<p class="bdso-portal-sent">' . esc_html(bdso_auth_text('otp_to')) . ' <b data-bdso-auth-to></b></p>'
        . '<input class="bdso-portal-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bdso_auth_text('otp_label')) . '">'
        . '<p class="bdso-portal-note" data-bdso-auth-note role="status"></p>'
        . '<button class="bdso-portal-btn" type="submit">' . esc_html(bdso_auth_text('otp_button')) . '</button>'
        . '<p class="bdso-portal-row"><button class="bdso-portal-text" type="button" data-bdso-auth-back>' . esc_html(bdso_auth_text('otp_back')) . '</button>'
        . '<button class="bdso-portal-text" type="button" data-bdso-auth-resend>' . esc_html(bdso_auth_text('resend')) . '</button></p></form>';
    return bdso_auth_panel('login', $state, $login)
        . bdso_auth_panel('register', $state, $register . bdso_auth_foot('have_account', 'login', 'login_now'))
        . bdso_auth_panel('code', $state, bdso_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bdso_auth_other('login', 'with_password') . bdso_auth_foot('no_account', 'register', 'register_now'))
        . bdso_auth_panel('lost', $state, bdso_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bdso_auth_foot('remembered', 'login', 'login_now'))
        . bdso_auth_panel('otp', $state, $code);
}

function bdso_auth_brand(): string
{
    $brand = bdso_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bdso-portal-brand">' . $brand . '</div>';
}

function bdso_auth_close(string $mode): string
{
    return '<a class="bdso-portal-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bdso-auth-close' : '') . ' aria-label="' . esc_attr(bdso_auth_text('close')) . '">&times;</a>';
}

function bdso_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bdso_auth_text($key);
    }
    $colors = '--bdso-auth-c:' . bdso_member_look('brand') . ';--bdso-auth-h:' . bdso_member_look('header') . ';--bdso-auth-a:' . bdso_member_look('accent');
    return '<div class="bdso-portal bdso-portal-mode-' . esc_attr($mode) . '" data-bdso-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BDSO_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bdso-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bdso-portal-shade"' . ($mode === 'popup' ? ' data-bdso-auth-close' : '') . '></div>'
        . bdso_auth_frame($mode, bdso_auth_panels($state))
        . '</div>';
}

function bdso_auth_page(array $state): void
{
    if (bdso_pretty_enabled()) {
        ob_start('bdso_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bdso_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bdso_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BDSO_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bdso_member_asset('css/auth.css')); ?>">
</head>
<body class="bdso-portal-page">
<?php echo bdso_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bdso_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
