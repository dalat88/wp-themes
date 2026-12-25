<?php

defined('ABSPATH') || exit;

function svpl_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'm7-signdesk-' . str_replace(array('svpl_auth_', '_'), array('', '-'), $name);
    return '<div class="m7-signdesk-field"><label for="' . esc_attr($id) . '">' . esc_html(svpl_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="m7-signdesk-eye" type="button" data-m7-auth-eye aria-label="' . esc_attr(svpl_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(svpl_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="m7-signdesk-hint">' . esc_html(svpl_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function svpl_auth_passwords(string $first, string $second): string
{
    return svpl_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . svpl_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function svpl_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(svpl_auth_url($view)) . '" data-m7-auth-go="' . esc_attr($view) . '">' . esc_html(svpl_auth_text($label)) . '</a>';
}

function svpl_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="m7-signdesk-foot">' . esc_html(svpl_auth_text($text)) . ' ' . svpl_auth_go($view, $label) . '</p>';
}

function svpl_auth_other(string $view, string $label): string
{
    return '<p class="m7-signdesk-or"><span>' . esc_html(svpl_auth_text('or')) . '</span></p>' . svpl_auth_go($view, $label, 'm7-signdesk-ghost');
}

function svpl_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(svpl_auth_text($label)) . '</a>';
        }
    }
    return '<label class="m7-signdesk-agree"><input type="checkbox" name="svpl_auth_agree" value="1" required><span>' . esc_html(svpl_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(svpl_auth_text('and')) . ' ', $links) . '</span></label>';
}

function svpl_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="m7-signdesk-form" method="post" action="' . esc_url(svpl_auth_url($view)) . '"' . ($otp !== '' ? ' data-m7-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="svpl_auth_nonce" value="' . esc_attr(wp_create_nonce('svpl_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="m7-signdesk-btn" type="submit">' . esc_html(svpl_auth_text($button)) . '</button></form>';
}

function svpl_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="m7-signdesk-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="m7-signdesk-panel" data-m7-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="m7-signdesk-title">' . esc_html(svpl_auth_text($view . '_title')) . '</h1>'
        . '<p class="m7-signdesk-lead">' . esc_html(svpl_auth_text($view . '_lead')) . '</p>'
        . '<div data-m7-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function svpl_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return svpl_auth_panel('setpass', $state, svpl_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . svpl_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => svpl_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-m7-auth-email');
    $login = svpl_auth_form('login', $state, svpl_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . svpl_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="m7-signdesk-row"><label class="m7-signdesk-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(svpl_auth_text('remember')) . '</span></label>' . svpl_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . svpl_auth_other('code', 'code_title')
        . svpl_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? svpl_auth_form('register', $state, svpl_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . svpl_auth_passwords('svpl_auth_pass', 'svpl_auth_pass2') . svpl_auth_agree(), 'register_button', 'register')
        : '<p class="m7-signdesk-alert">' . esc_html(svpl_auth_text('registration_closed')) . '</p>';
    $code = '<form class="m7-signdesk-form" data-m7-auth-code novalidate>'
        . '<p class="m7-signdesk-sent">' . esc_html(svpl_auth_text('otp_to')) . ' <b data-m7-auth-to></b></p>'
        . '<input class="m7-signdesk-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(svpl_auth_text('otp_label')) . '">'
        . '<p class="m7-signdesk-note" data-m7-auth-note role="status"></p>'
        . '<button class="m7-signdesk-btn" type="submit">' . esc_html(svpl_auth_text('otp_button')) . '</button>'
        . '<p class="m7-signdesk-row"><button class="m7-signdesk-text" type="button" data-m7-auth-back>' . esc_html(svpl_auth_text('otp_back')) . '</button>'
        . '<button class="m7-signdesk-text" type="button" data-m7-auth-resend>' . esc_html(svpl_auth_text('resend')) . '</button></p></form>';
    return svpl_auth_panel('login', $state, $login)
        . svpl_auth_panel('register', $state, $register . svpl_auth_foot('have_account', 'login', 'login_now'))
        . svpl_auth_panel('code', $state, svpl_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . svpl_auth_other('login', 'with_password') . svpl_auth_foot('no_account', 'register', 'register_now'))
        . svpl_auth_panel('lost', $state, svpl_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . svpl_auth_foot('remembered', 'login', 'login_now'))
        . svpl_auth_panel('otp', $state, $code);
}

function svpl_auth_brand(): string
{
    $brand = svpl_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="m7-signdesk-brand">' . $brand . '</div>';
}

function svpl_auth_close(string $mode): string
{
    return '<a class="m7-signdesk-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . ' aria-label="' . esc_attr(svpl_auth_text('close')) . '">&times;</a>';
}

function svpl_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = svpl_auth_text($key);
    }
    $colors = '--m7-auth-c:' . svpl_member_look('brand') . ';--m7-auth-h:' . svpl_member_look('header') . ';--m7-auth-a:' . svpl_member_look('accent');
    return '<div class="m7-signdesk m7-signdesk-mode-' . esc_attr($mode) . '" data-m7-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SVPL_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-m7-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="m7-signdesk-shade"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . '></div>'
        . svpl_auth_frame($mode, svpl_auth_panels($state))
        . '</div>';
}

function svpl_auth_page(array $state): void
{
    if (svpl_pretty_enabled()) {
        ob_start('svpl_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(svpl_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php svpl_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SVPL_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(svpl_member_asset('css/auth.css')); ?>">
</head>
<body class="m7-signdesk-page">
<?php echo svpl_auth_card('page', $state); ?>
<script src="<?php echo esc_url(svpl_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
