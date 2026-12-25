<?php

defined('ABSPATH') || exit;

function nct_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'nct-access-' . str_replace(array('nct_auth_', '_'), array('', '-'), $name);
    return '<div class="nct-access-field"><label for="' . esc_attr($id) . '">' . esc_html(nct_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="nct-access-eye" type="button" data-nct-auth-eye aria-label="' . esc_attr(nct_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(nct_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="nct-access-hint">' . esc_html(nct_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function nct_auth_passwords(string $first, string $second): string
{
    return nct_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . nct_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function nct_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(nct_auth_url($view)) . '" data-nct-auth-go="' . esc_attr($view) . '">' . esc_html(nct_auth_text($label)) . '</a>';
}

function nct_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="nct-access-foot">' . esc_html(nct_auth_text($text)) . ' ' . nct_auth_go($view, $label) . '</p>';
}

function nct_auth_other(string $view, string $label): string
{
    return '<p class="nct-access-or"><span>' . esc_html(nct_auth_text('or')) . '</span></p>' . nct_auth_go($view, $label, 'nct-access-ghost');
}

function nct_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(nct_auth_text($label)) . '</a>';
        }
    }
    return '<label class="nct-access-agree"><input type="checkbox" name="nct_auth_agree" value="1" required><span>' . esc_html(nct_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(nct_auth_text('and')) . ' ', $links) . '</span></label>';
}

function nct_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="nct-access-form" method="post" action="' . esc_url(nct_auth_url($view)) . '"' . ($otp !== '' ? ' data-nct-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="nct_auth_nonce" value="' . esc_attr(wp_create_nonce('nct_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="nct-access-btn" type="submit">' . esc_html(nct_auth_text($button)) . '</button></form>';
}

function nct_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="nct-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="nct-access-panel" data-nct-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="nct-access-title">' . esc_html(nct_auth_text($view . '_title')) . '</h1>'
        . '<p class="nct-access-lead">' . esc_html(nct_auth_text($view . '_lead')) . '</p>'
        . '<div data-nct-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function nct_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return nct_auth_panel('setpass', $state, nct_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . nct_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => nct_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-nct-auth-email');
    $login = nct_auth_form('login', $state, nct_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . nct_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="nct-access-row"><label class="nct-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(nct_auth_text('remember')) . '</span></label>' . nct_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . nct_auth_other('code', 'code_title')
        . nct_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? nct_auth_form('register', $state, nct_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . nct_auth_passwords('nct_auth_pass', 'nct_auth_pass2') . nct_auth_agree(), 'register_button', 'register')
        : '<p class="nct-access-alert">' . esc_html(nct_auth_text('registration_closed')) . '</p>';
    $code = '<form class="nct-access-form" data-nct-auth-code novalidate>'
        . '<p class="nct-access-sent">' . esc_html(nct_auth_text('otp_to')) . ' <b data-nct-auth-to></b></p>'
        . '<input class="nct-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(nct_auth_text('otp_label')) . '">'
        . '<p class="nct-access-note" data-nct-auth-note role="status"></p>'
        . '<button class="nct-access-btn" type="submit">' . esc_html(nct_auth_text('otp_button')) . '</button>'
        . '<p class="nct-access-row"><button class="nct-access-text" type="button" data-nct-auth-back>' . esc_html(nct_auth_text('otp_back')) . '</button>'
        . '<button class="nct-access-text" type="button" data-nct-auth-resend>' . esc_html(nct_auth_text('resend')) . '</button></p></form>';
    return nct_auth_panel('login', $state, $login)
        . nct_auth_panel('register', $state, $register . nct_auth_foot('have_account', 'login', 'login_now'))
        . nct_auth_panel('code', $state, nct_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . nct_auth_other('login', 'with_password') . nct_auth_foot('no_account', 'register', 'register_now'))
        . nct_auth_panel('lost', $state, nct_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . nct_auth_foot('remembered', 'login', 'login_now'))
        . nct_auth_panel('otp', $state, $code);
}

function nct_auth_brand(): string
{
    $brand = nct_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="nct-access-brand">' . $brand . '</div>';
}

function nct_auth_close(string $mode): string
{
    return '<a class="nct-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-nct-auth-close' : '') . ' aria-label="' . esc_attr(nct_auth_text('close')) . '">&times;</a>';
}

function nct_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = nct_auth_text($key);
    }
    $colors = '--nct-auth-c:' . nct_member_look('brand') . ';--nct-auth-h:' . nct_member_look('header') . ';--nct-auth-a:' . nct_member_look('accent');
    return '<div class="nct-access nct-access-mode-' . esc_attr($mode) . '" data-nct-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(NCT_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-nct-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="nct-access-shade"' . ($mode === 'popup' ? ' data-nct-auth-close' : '') . '></div>'
        . nct_auth_frame($mode, nct_auth_panels($state))
        . '</div>';
}

function nct_auth_page(array $state): void
{
    if (nct_pretty_enabled()) {
        ob_start('nct_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(nct_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php nct_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(NCT_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(nct_member_asset('css/auth.css')); ?>">
</head>
<body class="nct-access-page">
<?php echo nct_auth_card('page', $state); ?>
<script src="<?php echo esc_url(nct_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
