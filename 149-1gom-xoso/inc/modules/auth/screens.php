<?php

defined('ABSPATH') || exit;

function goxs_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'goxs-gate-' . str_replace(array('goxs_auth_', '_'), array('', '-'), $name);
    return '<div class="goxs-gate-field"><label for="' . esc_attr($id) . '">' . esc_html(goxs_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="goxs-gate-eye" type="button" data-goxs-auth-eye aria-label="' . esc_attr(goxs_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(goxs_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="goxs-gate-hint">' . esc_html(goxs_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function goxs_auth_passwords(string $first, string $second): string
{
    return goxs_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . goxs_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function goxs_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(goxs_auth_url($view)) . '" data-goxs-auth-go="' . esc_attr($view) . '">' . esc_html(goxs_auth_text($label)) . '</a>';
}

function goxs_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="goxs-gate-foot">' . esc_html(goxs_auth_text($text)) . ' ' . goxs_auth_go($view, $label) . '</p>';
}

function goxs_auth_other(string $view, string $label): string
{
    return '<p class="goxs-gate-or"><span>' . esc_html(goxs_auth_text('or')) . '</span></p>' . goxs_auth_go($view, $label, 'goxs-gate-ghost');
}

function goxs_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(goxs_auth_text($label)) . '</a>';
        }
    }
    return '<label class="goxs-gate-agree"><input type="checkbox" name="goxs_auth_agree" value="1" required><span>' . esc_html(goxs_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(goxs_auth_text('and')) . ' ', $links) . '</span></label>';
}

function goxs_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="goxs-gate-form" method="post" action="' . esc_url(goxs_auth_url($view)) . '"' . ($otp !== '' ? ' data-goxs-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="goxs_auth_nonce" value="' . esc_attr(wp_create_nonce('goxs_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="goxs-gate-btn" type="submit">' . esc_html(goxs_auth_text($button)) . '</button></form>';
}

function goxs_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="goxs-gate-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="goxs-gate-panel" data-goxs-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="goxs-gate-title">' . esc_html(goxs_auth_text($view . '_title')) . '</h1>'
        . '<p class="goxs-gate-lead">' . esc_html(goxs_auth_text($view . '_lead')) . '</p>'
        . '<div data-goxs-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function goxs_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return goxs_auth_panel('setpass', $state, goxs_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . goxs_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => goxs_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-goxs-auth-email');
    $login = goxs_auth_form('login', $state, goxs_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . goxs_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="goxs-gate-row"><label class="goxs-gate-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(goxs_auth_text('remember')) . '</span></label>' . goxs_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . goxs_auth_other('code', 'code_title')
        . goxs_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? goxs_auth_form('register', $state, goxs_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . goxs_auth_passwords('goxs_auth_pass', 'goxs_auth_pass2') . goxs_auth_agree(), 'register_button', 'register')
        : '<p class="goxs-gate-alert">' . esc_html(goxs_auth_text('registration_closed')) . '</p>';
    $code = '<form class="goxs-gate-form" data-goxs-auth-code novalidate>'
        . '<p class="goxs-gate-sent">' . esc_html(goxs_auth_text('otp_to')) . ' <b data-goxs-auth-to></b></p>'
        . '<input class="goxs-gate-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(goxs_auth_text('otp_label')) . '">'
        . '<p class="goxs-gate-note" data-goxs-auth-note role="status"></p>'
        . '<button class="goxs-gate-btn" type="submit">' . esc_html(goxs_auth_text('otp_button')) . '</button>'
        . '<p class="goxs-gate-row"><button class="goxs-gate-text" type="button" data-goxs-auth-back>' . esc_html(goxs_auth_text('otp_back')) . '</button>'
        . '<button class="goxs-gate-text" type="button" data-goxs-auth-resend>' . esc_html(goxs_auth_text('resend')) . '</button></p></form>';
    return goxs_auth_panel('login', $state, $login)
        . goxs_auth_panel('register', $state, $register . goxs_auth_foot('have_account', 'login', 'login_now'))
        . goxs_auth_panel('code', $state, goxs_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . goxs_auth_other('login', 'with_password') . goxs_auth_foot('no_account', 'register', 'register_now'))
        . goxs_auth_panel('lost', $state, goxs_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . goxs_auth_foot('remembered', 'login', 'login_now'))
        . goxs_auth_panel('otp', $state, $code);
}

function goxs_auth_brand(): string
{
    $brand = goxs_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="goxs-gate-brand">' . $brand . '</div>';
}

function goxs_auth_close(string $mode): string
{
    return '<a class="goxs-gate-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-goxs-auth-close' : '') . ' aria-label="' . esc_attr(goxs_auth_text('close')) . '">&times;</a>';
}

function goxs_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = goxs_auth_text($key);
    }
    $colors = '--goxs-auth-c:' . goxs_member_look('brand') . ';--goxs-auth-h:' . goxs_member_look('header') . ';--goxs-auth-a:' . goxs_member_look('accent');
    return '<div class="goxs-gate goxs-gate-mode-' . esc_attr($mode) . '" data-goxs-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GOXS_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-goxs-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="goxs-gate-shade"' . ($mode === 'popup' ? ' data-goxs-auth-close' : '') . '></div>'
        . goxs_auth_frame($mode, goxs_auth_panels($state))
        . '</div>';
}

function goxs_auth_page(array $state): void
{
    if (goxs_pretty_enabled()) {
        ob_start('goxs_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(goxs_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php goxs_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GOXS_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(goxs_member_asset('css/auth.css')); ?>">
</head>
<body class="goxs-gate-page">
<?php echo goxs_auth_card('page', $state); ?>
<script src="<?php echo esc_url(goxs_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
