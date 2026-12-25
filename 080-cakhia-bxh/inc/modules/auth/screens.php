<?php

defined('ABSPATH') || exit;

function ckbx_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ckbx-entry-' . str_replace(array('ckbx_auth_', '_'), array('', '-'), $name);
    return '<div class="ckbx-entry-field"><label for="' . esc_attr($id) . '">' . esc_html(ckbx_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ckbx-entry-eye" type="button" data-ckbx-auth-eye aria-label="' . esc_attr(ckbx_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ckbx_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ckbx-entry-hint">' . esc_html(ckbx_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ckbx_auth_passwords(string $first, string $second): string
{
    return ckbx_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ckbx_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ckbx_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ckbx_auth_url($view)) . '" data-ckbx-auth-go="' . esc_attr($view) . '">' . esc_html(ckbx_auth_text($label)) . '</a>';
}

function ckbx_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ckbx-entry-foot">' . esc_html(ckbx_auth_text($text)) . ' ' . ckbx_auth_go($view, $label) . '</p>';
}

function ckbx_auth_other(string $view, string $label): string
{
    return '<p class="ckbx-entry-or"><span>' . esc_html(ckbx_auth_text('or')) . '</span></p>' . ckbx_auth_go($view, $label, 'ckbx-entry-ghost');
}

function ckbx_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ckbx_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ckbx-entry-agree"><input type="checkbox" name="ckbx_auth_agree" value="1" required><span>' . esc_html(ckbx_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ckbx_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ckbx_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ckbx-entry-form" method="post" action="' . esc_url(ckbx_auth_url($view)) . '"' . ($otp !== '' ? ' data-ckbx-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ckbx_auth_nonce" value="' . esc_attr(wp_create_nonce('ckbx_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ckbx-entry-btn" type="submit">' . esc_html(ckbx_auth_text($button)) . '</button></form>';
}

function ckbx_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ckbx-entry-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ckbx-entry-panel" data-ckbx-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ckbx-entry-title">' . esc_html(ckbx_auth_text($view . '_title')) . '</h1>'
        . '<p class="ckbx-entry-lead">' . esc_html(ckbx_auth_text($view . '_lead')) . '</p>'
        . '<div data-ckbx-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ckbx_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ckbx_auth_panel('setpass', $state, ckbx_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ckbx_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ckbx_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ckbx-auth-email');
    $login = ckbx_auth_form('login', $state, ckbx_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ckbx_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ckbx-entry-row"><label class="ckbx-entry-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ckbx_auth_text('remember')) . '</span></label>' . ckbx_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ckbx_auth_other('code', 'code_title')
        . ckbx_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ckbx_auth_form('register', $state, ckbx_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ckbx_auth_passwords('ckbx_auth_pass', 'ckbx_auth_pass2') . ckbx_auth_agree(), 'register_button', 'register')
        : '<p class="ckbx-entry-alert">' . esc_html(ckbx_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ckbx-entry-form" data-ckbx-auth-code novalidate>'
        . '<p class="ckbx-entry-sent">' . esc_html(ckbx_auth_text('otp_to')) . ' <b data-ckbx-auth-to></b></p>'
        . '<input class="ckbx-entry-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ckbx_auth_text('otp_label')) . '">'
        . '<p class="ckbx-entry-note" data-ckbx-auth-note role="status"></p>'
        . '<button class="ckbx-entry-btn" type="submit">' . esc_html(ckbx_auth_text('otp_button')) . '</button>'
        . '<p class="ckbx-entry-row"><button class="ckbx-entry-text" type="button" data-ckbx-auth-back>' . esc_html(ckbx_auth_text('otp_back')) . '</button>'
        . '<button class="ckbx-entry-text" type="button" data-ckbx-auth-resend>' . esc_html(ckbx_auth_text('resend')) . '</button></p></form>';
    return ckbx_auth_panel('login', $state, $login)
        . ckbx_auth_panel('register', $state, $register . ckbx_auth_foot('have_account', 'login', 'login_now'))
        . ckbx_auth_panel('code', $state, ckbx_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ckbx_auth_other('login', 'with_password') . ckbx_auth_foot('no_account', 'register', 'register_now'))
        . ckbx_auth_panel('lost', $state, ckbx_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ckbx_auth_foot('remembered', 'login', 'login_now'))
        . ckbx_auth_panel('otp', $state, $code);
}

function ckbx_auth_brand(): string
{
    $brand = ckbx_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ckbx-entry-brand">' . $brand . '</div>';
}

function ckbx_auth_close(string $mode): string
{
    return '<a class="ckbx-entry-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ckbx-auth-close' : '') . ' aria-label="' . esc_attr(ckbx_auth_text('close')) . '">&times;</a>';
}

function ckbx_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ckbx_auth_text($key);
    }
    $colors = '--ckbx-auth-c:' . ckbx_member_look('brand') . ';--ckbx-auth-h:' . ckbx_member_look('header') . ';--ckbx-auth-a:' . ckbx_member_look('accent');
    return '<div class="ckbx-entry ckbx-entry-mode-' . esc_attr($mode) . '" data-ckbx-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CKBX_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ckbx-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ckbx-entry-shade"' . ($mode === 'popup' ? ' data-ckbx-auth-close' : '') . '></div>'
        . ckbx_auth_frame($mode, ckbx_auth_panels($state))
        . '</div>';
}

function ckbx_auth_page(array $state): void
{
    if (ckbx_pretty_enabled()) {
        ob_start('ckbx_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ckbx_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ckbx_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CKBX_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ckbx_member_asset('css/auth.css')); ?>">
</head>
<body class="ckbx-entry-page">
<?php echo ckbx_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ckbx_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
