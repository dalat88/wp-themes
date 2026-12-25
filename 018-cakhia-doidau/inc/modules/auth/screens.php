<?php

defined('ABSPATH') || exit;

function ckdd_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ckdd-entry-' . str_replace(array('ckdd_auth_', '_'), array('', '-'), $name);
    return '<div class="ckdd-entry-field"><label for="' . esc_attr($id) . '">' . esc_html(ckdd_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ckdd-entry-eye" type="button" data-ckdd-auth-eye aria-label="' . esc_attr(ckdd_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ckdd_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ckdd-entry-hint">' . esc_html(ckdd_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ckdd_auth_passwords(string $first, string $second): string
{
    return ckdd_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ckdd_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ckdd_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ckdd_auth_url($view)) . '" data-ckdd-auth-go="' . esc_attr($view) . '">' . esc_html(ckdd_auth_text($label)) . '</a>';
}

function ckdd_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ckdd-entry-foot">' . esc_html(ckdd_auth_text($text)) . ' ' . ckdd_auth_go($view, $label) . '</p>';
}

function ckdd_auth_other(string $view, string $label): string
{
    return '<p class="ckdd-entry-or"><span>' . esc_html(ckdd_auth_text('or')) . '</span></p>' . ckdd_auth_go($view, $label, 'ckdd-entry-ghost');
}

function ckdd_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ckdd_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ckdd-entry-agree"><input type="checkbox" name="ckdd_auth_agree" value="1" required><span>' . esc_html(ckdd_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ckdd_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ckdd_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ckdd-entry-form" method="post" action="' . esc_url(ckdd_auth_url($view)) . '"' . ($otp !== '' ? ' data-ckdd-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ckdd_auth_nonce" value="' . esc_attr(wp_create_nonce('ckdd_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ckdd-entry-btn" type="submit">' . esc_html(ckdd_auth_text($button)) . '</button></form>';
}

function ckdd_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ckdd-entry-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ckdd-entry-panel" data-ckdd-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ckdd-entry-title">' . esc_html(ckdd_auth_text($view . '_title')) . '</h1>'
        . '<p class="ckdd-entry-lead">' . esc_html(ckdd_auth_text($view . '_lead')) . '</p>'
        . '<div data-ckdd-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ckdd_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ckdd_auth_panel('setpass', $state, ckdd_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ckdd_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ckdd_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ckdd-auth-email');
    $login = ckdd_auth_form('login', $state, ckdd_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ckdd_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ckdd-entry-row"><label class="ckdd-entry-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ckdd_auth_text('remember')) . '</span></label>' . ckdd_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ckdd_auth_other('code', 'code_title')
        . ckdd_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ckdd_auth_form('register', $state, ckdd_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ckdd_auth_passwords('ckdd_auth_pass', 'ckdd_auth_pass2') . ckdd_auth_agree(), 'register_button', 'register')
        : '<p class="ckdd-entry-alert">' . esc_html(ckdd_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ckdd-entry-form" data-ckdd-auth-code novalidate>'
        . '<p class="ckdd-entry-sent">' . esc_html(ckdd_auth_text('otp_to')) . ' <b data-ckdd-auth-to></b></p>'
        . '<input class="ckdd-entry-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ckdd_auth_text('otp_label')) . '">'
        . '<p class="ckdd-entry-note" data-ckdd-auth-note role="status"></p>'
        . '<button class="ckdd-entry-btn" type="submit">' . esc_html(ckdd_auth_text('otp_button')) . '</button>'
        . '<p class="ckdd-entry-row"><button class="ckdd-entry-text" type="button" data-ckdd-auth-back>' . esc_html(ckdd_auth_text('otp_back')) . '</button>'
        . '<button class="ckdd-entry-text" type="button" data-ckdd-auth-resend>' . esc_html(ckdd_auth_text('resend')) . '</button></p></form>';
    return ckdd_auth_panel('login', $state, $login)
        . ckdd_auth_panel('register', $state, $register . ckdd_auth_foot('have_account', 'login', 'login_now'))
        . ckdd_auth_panel('code', $state, ckdd_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ckdd_auth_other('login', 'with_password') . ckdd_auth_foot('no_account', 'register', 'register_now'))
        . ckdd_auth_panel('lost', $state, ckdd_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ckdd_auth_foot('remembered', 'login', 'login_now'))
        . ckdd_auth_panel('otp', $state, $code);
}

function ckdd_auth_brand(): string
{
    $brand = ckdd_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ckdd-entry-brand">' . $brand . '</div>';
}

function ckdd_auth_close(string $mode): string
{
    return '<a class="ckdd-entry-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ckdd-auth-close' : '') . ' aria-label="' . esc_attr(ckdd_auth_text('close')) . '">&times;</a>';
}

function ckdd_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ckdd_auth_text($key);
    }
    $colors = '--ckdd-auth-c:' . ckdd_member_look('brand') . ';--ckdd-auth-h:' . ckdd_member_look('header') . ';--ckdd-auth-a:' . ckdd_member_look('accent');
    return '<div class="ckdd-entry ckdd-entry-mode-' . esc_attr($mode) . '" data-ckdd-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CKDD_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ckdd-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ckdd-entry-shade"' . ($mode === 'popup' ? ' data-ckdd-auth-close' : '') . '></div>'
        . ckdd_auth_frame($mode, ckdd_auth_panels($state))
        . '</div>';
}

function ckdd_auth_page(array $state): void
{
    if (ckdd_pretty_enabled()) {
        ob_start('ckdd_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ckdd_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ckdd_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CKDD_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ckdd_member_asset('css/auth.css')); ?>">
</head>
<body class="ckdd-entry-page">
<?php echo ckdd_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ckdd_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
