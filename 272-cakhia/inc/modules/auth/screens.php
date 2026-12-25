<?php

defined('ABSPATH') || exit;

function ck_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ck-portal-' . str_replace(array('ck_auth_', '_'), array('', '-'), $name);
    return '<div class="ck-portal-field"><label for="' . esc_attr($id) . '">' . esc_html(ck_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ck-portal-eye" type="button" data-ck-auth-eye aria-label="' . esc_attr(ck_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ck_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ck-portal-hint">' . esc_html(ck_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ck_auth_passwords(string $first, string $second): string
{
    return ck_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ck_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ck_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ck_auth_url($view)) . '" data-ck-auth-go="' . esc_attr($view) . '">' . esc_html(ck_auth_text($label)) . '</a>';
}

function ck_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ck-portal-foot">' . esc_html(ck_auth_text($text)) . ' ' . ck_auth_go($view, $label) . '</p>';
}

function ck_auth_other(string $view, string $label): string
{
    return '<p class="ck-portal-or"><span>' . esc_html(ck_auth_text('or')) . '</span></p>' . ck_auth_go($view, $label, 'ck-portal-ghost');
}

function ck_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ck_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ck-portal-agree"><input type="checkbox" name="ck_auth_agree" value="1" required><span>' . esc_html(ck_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ck_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ck_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ck-portal-form" method="post" action="' . esc_url(ck_auth_url($view)) . '"' . ($otp !== '' ? ' data-ck-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ck_auth_nonce" value="' . esc_attr(wp_create_nonce('ck_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ck-portal-btn" type="submit">' . esc_html(ck_auth_text($button)) . '</button></form>';
}

function ck_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ck-portal-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ck-portal-panel" data-ck-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ck-portal-title">' . esc_html(ck_auth_text($view . '_title')) . '</h1>'
        . '<p class="ck-portal-lead">' . esc_html(ck_auth_text($view . '_lead')) . '</p>'
        . '<div data-ck-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ck_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ck_auth_panel('setpass', $state, ck_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ck_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ck_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ck-auth-email');
    $login = ck_auth_form('login', $state, ck_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ck_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ck-portal-row"><label class="ck-portal-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ck_auth_text('remember')) . '</span></label>' . ck_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ck_auth_other('code', 'code_title')
        . ck_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ck_auth_form('register', $state, ck_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ck_auth_passwords('ck_auth_pass', 'ck_auth_pass2') . ck_auth_agree(), 'register_button', 'register')
        : '<p class="ck-portal-alert">' . esc_html(ck_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ck-portal-form" data-ck-auth-code novalidate>'
        . '<p class="ck-portal-sent">' . esc_html(ck_auth_text('otp_to')) . ' <b data-ck-auth-to></b></p>'
        . '<input class="ck-portal-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ck_auth_text('otp_label')) . '">'
        . '<p class="ck-portal-note" data-ck-auth-note role="status"></p>'
        . '<button class="ck-portal-btn" type="submit">' . esc_html(ck_auth_text('otp_button')) . '</button>'
        . '<p class="ck-portal-row"><button class="ck-portal-text" type="button" data-ck-auth-back>' . esc_html(ck_auth_text('otp_back')) . '</button>'
        . '<button class="ck-portal-text" type="button" data-ck-auth-resend>' . esc_html(ck_auth_text('resend')) . '</button></p></form>';
    return ck_auth_panel('login', $state, $login)
        . ck_auth_panel('register', $state, $register . ck_auth_foot('have_account', 'login', 'login_now'))
        . ck_auth_panel('code', $state, ck_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ck_auth_other('login', 'with_password') . ck_auth_foot('no_account', 'register', 'register_now'))
        . ck_auth_panel('lost', $state, ck_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ck_auth_foot('remembered', 'login', 'login_now'))
        . ck_auth_panel('otp', $state, $code);
}

function ck_auth_brand(): string
{
    $brand = ck_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ck-portal-brand">' . $brand . '</div>';
}

function ck_auth_close(string $mode): string
{
    return '<a class="ck-portal-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ck-auth-close' : '') . ' aria-label="' . esc_attr(ck_auth_text('close')) . '">&times;</a>';
}

function ck_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ck_auth_text($key);
    }
    $colors = '--ck-auth-c:' . ck_member_look('brand') . ';--ck-auth-h:' . ck_member_look('header') . ';--ck-auth-a:' . ck_member_look('accent');
    return '<div class="ck-portal ck-portal-mode-' . esc_attr($mode) . '" data-ck-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CK_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ck-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ck-portal-shade"' . ($mode === 'popup' ? ' data-ck-auth-close' : '') . '></div>'
        . ck_auth_frame($mode, ck_auth_panels($state))
        . '</div>';
}

function ck_auth_page(array $state): void
{
    if (ck_pretty_enabled()) {
        ob_start('ck_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ck_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ck_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CK_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ck_member_asset('css/auth.css')); ?>">
</head>
<body class="ck-portal-page">
<?php echo ck_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ck_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
