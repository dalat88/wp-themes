<?php

defined('ABSPATH') || exit;

function tln_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'tln-passport-' . str_replace(array('tln_auth_', '_'), array('', '-'), $name);
    return '<div class="tln-passport-field"><label for="' . esc_attr($id) . '">' . esc_html(tln_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="tln-passport-eye" type="button" data-tln-auth-eye aria-label="' . esc_attr(tln_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(tln_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="tln-passport-hint">' . esc_html(tln_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function tln_auth_passwords(string $first, string $second): string
{
    return tln_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . tln_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function tln_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(tln_auth_url($view)) . '" data-tln-auth-go="' . esc_attr($view) . '">' . esc_html(tln_auth_text($label)) . '</a>';
}

function tln_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="tln-passport-foot">' . esc_html(tln_auth_text($text)) . ' ' . tln_auth_go($view, $label) . '</p>';
}

function tln_auth_other(string $view, string $label): string
{
    return '<p class="tln-passport-or"><span>' . esc_html(tln_auth_text('or')) . '</span></p>' . tln_auth_go($view, $label, 'tln-passport-ghost');
}

function tln_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(tln_auth_text($label)) . '</a>';
        }
    }
    return '<label class="tln-passport-agree"><input type="checkbox" name="tln_auth_agree" value="1" required><span>' . esc_html(tln_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(tln_auth_text('and')) . ' ', $links) . '</span></label>';
}

function tln_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="tln-passport-form" method="post" action="' . esc_url(tln_auth_url($view)) . '"' . ($otp !== '' ? ' data-tln-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="tln_auth_nonce" value="' . esc_attr(wp_create_nonce('tln_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="tln-passport-btn" type="submit">' . esc_html(tln_auth_text($button)) . '</button></form>';
}

function tln_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="tln-passport-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="tln-passport-panel" data-tln-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="tln-passport-title">' . esc_html(tln_auth_text($view . '_title')) . '</h1>'
        . '<p class="tln-passport-lead">' . esc_html(tln_auth_text($view . '_lead')) . '</p>'
        . '<div data-tln-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function tln_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return tln_auth_panel('setpass', $state, tln_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . tln_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => tln_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-tln-auth-email');
    $login = tln_auth_form('login', $state, tln_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . tln_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="tln-passport-row"><label class="tln-passport-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(tln_auth_text('remember')) . '</span></label>' . tln_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . tln_auth_other('code', 'code_title')
        . tln_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? tln_auth_form('register', $state, tln_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . tln_auth_passwords('tln_auth_pass', 'tln_auth_pass2') . tln_auth_agree(), 'register_button', 'register')
        : '<p class="tln-passport-alert">' . esc_html(tln_auth_text('registration_closed')) . '</p>';
    $code = '<form class="tln-passport-form" data-tln-auth-code novalidate>'
        . '<p class="tln-passport-sent">' . esc_html(tln_auth_text('otp_to')) . ' <b data-tln-auth-to></b></p>'
        . '<input class="tln-passport-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(tln_auth_text('otp_label')) . '">'
        . '<p class="tln-passport-note" data-tln-auth-note role="status"></p>'
        . '<button class="tln-passport-btn" type="submit">' . esc_html(tln_auth_text('otp_button')) . '</button>'
        . '<p class="tln-passport-row"><button class="tln-passport-text" type="button" data-tln-auth-back>' . esc_html(tln_auth_text('otp_back')) . '</button>'
        . '<button class="tln-passport-text" type="button" data-tln-auth-resend>' . esc_html(tln_auth_text('resend')) . '</button></p></form>';
    return tln_auth_panel('login', $state, $login)
        . tln_auth_panel('register', $state, $register . tln_auth_foot('have_account', 'login', 'login_now'))
        . tln_auth_panel('code', $state, tln_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . tln_auth_other('login', 'with_password') . tln_auth_foot('no_account', 'register', 'register_now'))
        . tln_auth_panel('lost', $state, tln_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . tln_auth_foot('remembered', 'login', 'login_now'))
        . tln_auth_panel('otp', $state, $code);
}

function tln_auth_brand(): string
{
    $brand = tln_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="tln-passport-brand">' . $brand . '</div>';
}

function tln_auth_close(string $mode): string
{
    return '<a class="tln-passport-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-tln-auth-close' : '') . ' aria-label="' . esc_attr(tln_auth_text('close')) . '">&times;</a>';
}

function tln_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = tln_auth_text($key);
    }
    $colors = '--tln-auth-c:' . tln_member_look('brand') . ';--tln-auth-h:' . tln_member_look('header') . ';--tln-auth-a:' . tln_member_look('accent');
    return '<div class="tln-passport tln-passport-mode-' . esc_attr($mode) . '" data-tln-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(TLN_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-tln-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="tln-passport-shade"' . ($mode === 'popup' ? ' data-tln-auth-close' : '') . '></div>'
        . tln_auth_frame($mode, tln_auth_panels($state))
        . '</div>';
}

function tln_auth_page(array $state): void
{
    if (tln_pretty_enabled()) {
        ob_start('tln_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(tln_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php tln_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(TLN_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(tln_member_asset('css/auth.css')); ?>">
</head>
<body class="tln-passport-page">
<?php echo tln_auth_card('page', $state); ?>
<script src="<?php echo esc_url(tln_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
