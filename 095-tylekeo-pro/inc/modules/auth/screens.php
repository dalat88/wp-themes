<?php

defined('ABSPATH') || exit;

function tlp_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'tlp-gate-' . str_replace(array('tlp_auth_', '_'), array('', '-'), $name);
    return '<div class="tlp-gate-field"><label for="' . esc_attr($id) . '">' . esc_html(tlp_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="tlp-gate-eye" type="button" data-tlp-auth-eye aria-label="' . esc_attr(tlp_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(tlp_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="tlp-gate-hint">' . esc_html(tlp_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function tlp_auth_passwords(string $first, string $second): string
{
    return tlp_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . tlp_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function tlp_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(tlp_auth_url($view)) . '" data-tlp-auth-go="' . esc_attr($view) . '">' . esc_html(tlp_auth_text($label)) . '</a>';
}

function tlp_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="tlp-gate-foot">' . esc_html(tlp_auth_text($text)) . ' ' . tlp_auth_go($view, $label) . '</p>';
}

function tlp_auth_other(string $view, string $label): string
{
    return '<p class="tlp-gate-or"><span>' . esc_html(tlp_auth_text('or')) . '</span></p>' . tlp_auth_go($view, $label, 'tlp-gate-ghost');
}

function tlp_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(tlp_auth_text($label)) . '</a>';
        }
    }
    return '<label class="tlp-gate-agree"><input type="checkbox" name="tlp_auth_agree" value="1" required><span>' . esc_html(tlp_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(tlp_auth_text('and')) . ' ', $links) . '</span></label>';
}

function tlp_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="tlp-gate-form" method="post" action="' . esc_url(tlp_auth_url($view)) . '"' . ($otp !== '' ? ' data-tlp-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="tlp_auth_nonce" value="' . esc_attr(wp_create_nonce('tlp_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="tlp-gate-btn" type="submit">' . esc_html(tlp_auth_text($button)) . '</button></form>';
}

function tlp_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="tlp-gate-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="tlp-gate-panel" data-tlp-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="tlp-gate-title">' . esc_html(tlp_auth_text($view . '_title')) . '</h1>'
        . '<p class="tlp-gate-lead">' . esc_html(tlp_auth_text($view . '_lead')) . '</p>'
        . '<div data-tlp-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function tlp_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return tlp_auth_panel('setpass', $state, tlp_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . tlp_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => tlp_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-tlp-auth-email');
    $login = tlp_auth_form('login', $state, tlp_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . tlp_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="tlp-gate-row"><label class="tlp-gate-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(tlp_auth_text('remember')) . '</span></label>' . tlp_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . tlp_auth_other('code', 'code_title')
        . tlp_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? tlp_auth_form('register', $state, tlp_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . tlp_auth_passwords('tlp_auth_pass', 'tlp_auth_pass2') . tlp_auth_agree(), 'register_button', 'register')
        : '<p class="tlp-gate-alert">' . esc_html(tlp_auth_text('registration_closed')) . '</p>';
    $code = '<form class="tlp-gate-form" data-tlp-auth-code novalidate>'
        . '<p class="tlp-gate-sent">' . esc_html(tlp_auth_text('otp_to')) . ' <b data-tlp-auth-to></b></p>'
        . '<input class="tlp-gate-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(tlp_auth_text('otp_label')) . '">'
        . '<p class="tlp-gate-note" data-tlp-auth-note role="status"></p>'
        . '<button class="tlp-gate-btn" type="submit">' . esc_html(tlp_auth_text('otp_button')) . '</button>'
        . '<p class="tlp-gate-row"><button class="tlp-gate-text" type="button" data-tlp-auth-back>' . esc_html(tlp_auth_text('otp_back')) . '</button>'
        . '<button class="tlp-gate-text" type="button" data-tlp-auth-resend>' . esc_html(tlp_auth_text('resend')) . '</button></p></form>';
    return tlp_auth_panel('login', $state, $login)
        . tlp_auth_panel('register', $state, $register . tlp_auth_foot('have_account', 'login', 'login_now'))
        . tlp_auth_panel('code', $state, tlp_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . tlp_auth_other('login', 'with_password') . tlp_auth_foot('no_account', 'register', 'register_now'))
        . tlp_auth_panel('lost', $state, tlp_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . tlp_auth_foot('remembered', 'login', 'login_now'))
        . tlp_auth_panel('otp', $state, $code);
}

function tlp_auth_brand(): string
{
    $brand = tlp_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="tlp-gate-brand">' . $brand . '</div>';
}

function tlp_auth_close(string $mode): string
{
    return '<a class="tlp-gate-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-tlp-auth-close' : '') . ' aria-label="' . esc_attr(tlp_auth_text('close')) . '">&times;</a>';
}

function tlp_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = tlp_auth_text($key);
    }
    $colors = '--tlp-auth-c:' . tlp_member_look('brand') . ';--tlp-auth-h:' . tlp_member_look('header') . ';--tlp-auth-a:' . tlp_member_look('accent');
    return '<div class="tlp-gate tlp-gate-mode-' . esc_attr($mode) . '" data-tlp-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(TLP_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-tlp-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="tlp-gate-shade"' . ($mode === 'popup' ? ' data-tlp-auth-close' : '') . '></div>'
        . tlp_auth_frame($mode, tlp_auth_panels($state))
        . '</div>';
}

function tlp_auth_page(array $state): void
{
    if (tlp_pretty_enabled()) {
        ob_start('tlp_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(tlp_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php tlp_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(TLP_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(tlp_member_asset('css/auth.css')); ?>">
</head>
<body class="tlp-gate-page">
<?php echo tlp_auth_card('page', $state); ?>
<script src="<?php echo esc_url(tlp_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
