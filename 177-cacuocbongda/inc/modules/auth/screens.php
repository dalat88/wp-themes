<?php

defined('ABSPATH') || exit;

function ccb_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ccb-signdesk-' . str_replace(array('ccb_auth_', '_'), array('', '-'), $name);
    return '<div class="ccb-signdesk-field"><label for="' . esc_attr($id) . '">' . esc_html(ccb_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ccb-signdesk-eye" type="button" data-ccb-auth-eye aria-label="' . esc_attr(ccb_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ccb_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ccb-signdesk-hint">' . esc_html(ccb_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ccb_auth_passwords(string $first, string $second): string
{
    return ccb_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ccb_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ccb_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ccb_auth_url($view)) . '" data-ccb-auth-go="' . esc_attr($view) . '">' . esc_html(ccb_auth_text($label)) . '</a>';
}

function ccb_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ccb-signdesk-foot">' . esc_html(ccb_auth_text($text)) . ' ' . ccb_auth_go($view, $label) . '</p>';
}

function ccb_auth_other(string $view, string $label): string
{
    return '<p class="ccb-signdesk-or"><span>' . esc_html(ccb_auth_text('or')) . '</span></p>' . ccb_auth_go($view, $label, 'ccb-signdesk-ghost');
}

function ccb_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ccb_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ccb-signdesk-agree"><input type="checkbox" name="ccb_auth_agree" value="1" required><span>' . esc_html(ccb_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ccb_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ccb_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ccb-signdesk-form" method="post" action="' . esc_url(ccb_auth_url($view)) . '"' . ($otp !== '' ? ' data-ccb-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ccb_auth_nonce" value="' . esc_attr(wp_create_nonce('ccb_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ccb-signdesk-btn" type="submit">' . esc_html(ccb_auth_text($button)) . '</button></form>';
}

function ccb_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ccb-signdesk-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ccb-signdesk-panel" data-ccb-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ccb-signdesk-title">' . esc_html(ccb_auth_text($view . '_title')) . '</h1>'
        . '<p class="ccb-signdesk-lead">' . esc_html(ccb_auth_text($view . '_lead')) . '</p>'
        . '<div data-ccb-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ccb_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ccb_auth_panel('setpass', $state, ccb_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ccb_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ccb_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ccb-auth-email');
    $login = ccb_auth_form('login', $state, ccb_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ccb_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ccb-signdesk-row"><label class="ccb-signdesk-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ccb_auth_text('remember')) . '</span></label>' . ccb_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ccb_auth_other('code', 'code_title')
        . ccb_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ccb_auth_form('register', $state, ccb_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ccb_auth_passwords('ccb_auth_pass', 'ccb_auth_pass2') . ccb_auth_agree(), 'register_button', 'register')
        : '<p class="ccb-signdesk-alert">' . esc_html(ccb_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ccb-signdesk-form" data-ccb-auth-code novalidate>'
        . '<p class="ccb-signdesk-sent">' . esc_html(ccb_auth_text('otp_to')) . ' <b data-ccb-auth-to></b></p>'
        . '<input class="ccb-signdesk-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ccb_auth_text('otp_label')) . '">'
        . '<p class="ccb-signdesk-note" data-ccb-auth-note role="status"></p>'
        . '<button class="ccb-signdesk-btn" type="submit">' . esc_html(ccb_auth_text('otp_button')) . '</button>'
        . '<p class="ccb-signdesk-row"><button class="ccb-signdesk-text" type="button" data-ccb-auth-back>' . esc_html(ccb_auth_text('otp_back')) . '</button>'
        . '<button class="ccb-signdesk-text" type="button" data-ccb-auth-resend>' . esc_html(ccb_auth_text('resend')) . '</button></p></form>';
    return ccb_auth_panel('login', $state, $login)
        . ccb_auth_panel('register', $state, $register . ccb_auth_foot('have_account', 'login', 'login_now'))
        . ccb_auth_panel('code', $state, ccb_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ccb_auth_other('login', 'with_password') . ccb_auth_foot('no_account', 'register', 'register_now'))
        . ccb_auth_panel('lost', $state, ccb_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ccb_auth_foot('remembered', 'login', 'login_now'))
        . ccb_auth_panel('otp', $state, $code);
}

function ccb_auth_brand(): string
{
    $brand = ccb_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ccb-signdesk-brand">' . $brand . '</div>';
}

function ccb_auth_close(string $mode): string
{
    return '<a class="ccb-signdesk-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ccb-auth-close' : '') . ' aria-label="' . esc_attr(ccb_auth_text('close')) . '">&times;</a>';
}

function ccb_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ccb_auth_text($key);
    }
    $colors = '--ccb-auth-c:' . ccb_member_look('brand') . ';--ccb-auth-h:' . ccb_member_look('header') . ';--ccb-auth-a:' . ccb_member_look('accent');
    return '<div class="ccb-signdesk ccb-signdesk-mode-' . esc_attr($mode) . '" data-ccb-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CCB_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ccb-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ccb-signdesk-shade"' . ($mode === 'popup' ? ' data-ccb-auth-close' : '') . '></div>'
        . ccb_auth_frame($mode, ccb_auth_panels($state))
        . '</div>';
}

function ccb_auth_page(array $state): void
{
    if (ccb_pretty_enabled()) {
        ob_start('ccb_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ccb_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ccb_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CCB_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ccb_member_asset('css/auth.css')); ?>">
</head>
<body class="ccb-signdesk-page">
<?php echo ccb_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ccb_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
