<?php

defined('ABSPATH') || exit;

function nch_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'nch-passport-' . str_replace(array('nch_auth_', '_'), array('', '-'), $name);
    return '<div class="nch-passport-field"><label for="' . esc_attr($id) . '">' . esc_html(nch_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="nch-passport-eye" type="button" data-nch-auth-eye aria-label="' . esc_attr(nch_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(nch_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="nch-passport-hint">' . esc_html(nch_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function nch_auth_passwords(string $first, string $second): string
{
    return nch_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . nch_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function nch_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(nch_auth_url($view)) . '" data-nch-auth-go="' . esc_attr($view) . '">' . esc_html(nch_auth_text($label)) . '</a>';
}

function nch_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="nch-passport-foot">' . esc_html(nch_auth_text($text)) . ' ' . nch_auth_go($view, $label) . '</p>';
}

function nch_auth_other(string $view, string $label): string
{
    return '<p class="nch-passport-or"><span>' . esc_html(nch_auth_text('or')) . '</span></p>' . nch_auth_go($view, $label, 'nch-passport-ghost');
}

function nch_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(nch_auth_text($label)) . '</a>';
        }
    }
    return '<label class="nch-passport-agree"><input type="checkbox" name="nch_auth_agree" value="1" required><span>' . esc_html(nch_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(nch_auth_text('and')) . ' ', $links) . '</span></label>';
}

function nch_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="nch-passport-form" method="post" action="' . esc_url(nch_auth_url($view)) . '"' . ($otp !== '' ? ' data-nch-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="nch_auth_nonce" value="' . esc_attr(wp_create_nonce('nch_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="nch-passport-btn" type="submit">' . esc_html(nch_auth_text($button)) . '</button></form>';
}

function nch_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="nch-passport-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="nch-passport-panel" data-nch-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="nch-passport-title">' . esc_html(nch_auth_text($view . '_title')) . '</h1>'
        . '<p class="nch-passport-lead">' . esc_html(nch_auth_text($view . '_lead')) . '</p>'
        . '<div data-nch-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function nch_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return nch_auth_panel('setpass', $state, nch_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . nch_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => nch_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-nch-auth-email');
    $login = nch_auth_form('login', $state, nch_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . nch_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="nch-passport-row"><label class="nch-passport-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(nch_auth_text('remember')) . '</span></label>' . nch_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . nch_auth_other('code', 'code_title')
        . nch_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? nch_auth_form('register', $state, nch_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . nch_auth_passwords('nch_auth_pass', 'nch_auth_pass2') . nch_auth_agree(), 'register_button', 'register')
        : '<p class="nch-passport-alert">' . esc_html(nch_auth_text('registration_closed')) . '</p>';
    $code = '<form class="nch-passport-form" data-nch-auth-code novalidate>'
        . '<p class="nch-passport-sent">' . esc_html(nch_auth_text('otp_to')) . ' <b data-nch-auth-to></b></p>'
        . '<input class="nch-passport-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(nch_auth_text('otp_label')) . '">'
        . '<p class="nch-passport-note" data-nch-auth-note role="status"></p>'
        . '<button class="nch-passport-btn" type="submit">' . esc_html(nch_auth_text('otp_button')) . '</button>'
        . '<p class="nch-passport-row"><button class="nch-passport-text" type="button" data-nch-auth-back>' . esc_html(nch_auth_text('otp_back')) . '</button>'
        . '<button class="nch-passport-text" type="button" data-nch-auth-resend>' . esc_html(nch_auth_text('resend')) . '</button></p></form>';
    return nch_auth_panel('login', $state, $login)
        . nch_auth_panel('register', $state, $register . nch_auth_foot('have_account', 'login', 'login_now'))
        . nch_auth_panel('code', $state, nch_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . nch_auth_other('login', 'with_password') . nch_auth_foot('no_account', 'register', 'register_now'))
        . nch_auth_panel('lost', $state, nch_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . nch_auth_foot('remembered', 'login', 'login_now'))
        . nch_auth_panel('otp', $state, $code);
}

function nch_auth_brand(): string
{
    $brand = nch_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="nch-passport-brand">' . $brand . '</div>';
}

function nch_auth_close(string $mode): string
{
    return '<a class="nch-passport-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-nch-auth-close' : '') . ' aria-label="' . esc_attr(nch_auth_text('close')) . '">&times;</a>';
}

function nch_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = nch_auth_text($key);
    }
    $colors = '--nch-auth-c:' . nch_member_look('brand') . ';--nch-auth-h:' . nch_member_look('header') . ';--nch-auth-a:' . nch_member_look('accent');
    return '<div class="nch-passport nch-passport-mode-' . esc_attr($mode) . '" data-nch-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(NCH_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-nch-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="nch-passport-shade"' . ($mode === 'popup' ? ' data-nch-auth-close' : '') . '></div>'
        . nch_auth_frame($mode, nch_auth_panels($state))
        . '</div>';
}

function nch_auth_page(array $state): void
{
    if (nch_pretty_enabled()) {
        ob_start('nch_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(nch_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php nch_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(NCH_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(nch_member_asset('css/auth.css')); ?>">
</head>
<body class="nch-passport-page">
<?php echo nch_auth_card('page', $state); ?>
<script src="<?php echo esc_url(nch_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
