<?php

defined('ABSPATH') || exit;

function kzcn_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kzcn-doorway-' . str_replace(array('kzcn_auth_', '_'), array('', '-'), $name);
    return '<div class="kzcn-doorway-field"><label for="' . esc_attr($id) . '">' . esc_html(kzcn_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kzcn-doorway-eye" type="button" data-kzcn-auth-eye aria-label="' . esc_attr(kzcn_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kzcn_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kzcn-doorway-hint">' . esc_html(kzcn_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kzcn_auth_passwords(string $first, string $second): string
{
    return kzcn_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kzcn_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kzcn_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kzcn_auth_url($view)) . '" data-kzcn-auth-go="' . esc_attr($view) . '">' . esc_html(kzcn_auth_text($label)) . '</a>';
}

function kzcn_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kzcn-doorway-foot">' . esc_html(kzcn_auth_text($text)) . ' ' . kzcn_auth_go($view, $label) . '</p>';
}

function kzcn_auth_other(string $view, string $label): string
{
    return '<p class="kzcn-doorway-or"><span>' . esc_html(kzcn_auth_text('or')) . '</span></p>' . kzcn_auth_go($view, $label, 'kzcn-doorway-ghost');
}

function kzcn_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kzcn_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kzcn-doorway-agree"><input type="checkbox" name="kzcn_auth_agree" value="1" required><span>' . esc_html(kzcn_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kzcn_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kzcn_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kzcn-doorway-form" method="post" action="' . esc_url(kzcn_auth_url($view)) . '"' . ($otp !== '' ? ' data-kzcn-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kzcn_auth_nonce" value="' . esc_attr(wp_create_nonce('kzcn_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kzcn-doorway-btn" type="submit">' . esc_html(kzcn_auth_text($button)) . '</button></form>';
}

function kzcn_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kzcn-doorway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kzcn-doorway-panel" data-kzcn-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kzcn-doorway-title">' . esc_html(kzcn_auth_text($view . '_title')) . '</h1>'
        . '<p class="kzcn-doorway-lead">' . esc_html(kzcn_auth_text($view . '_lead')) . '</p>'
        . '<div data-kzcn-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kzcn_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kzcn_auth_panel('setpass', $state, kzcn_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kzcn_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kzcn_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kzcn-auth-email');
    $login = kzcn_auth_form('login', $state, kzcn_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kzcn_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kzcn-doorway-row"><label class="kzcn-doorway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kzcn_auth_text('remember')) . '</span></label>' . kzcn_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kzcn_auth_other('code', 'code_title')
        . kzcn_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kzcn_auth_form('register', $state, kzcn_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kzcn_auth_passwords('kzcn_auth_pass', 'kzcn_auth_pass2') . kzcn_auth_agree(), 'register_button', 'register')
        : '<p class="kzcn-doorway-alert">' . esc_html(kzcn_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kzcn-doorway-form" data-kzcn-auth-code novalidate>'
        . '<p class="kzcn-doorway-sent">' . esc_html(kzcn_auth_text('otp_to')) . ' <b data-kzcn-auth-to></b></p>'
        . '<input class="kzcn-doorway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kzcn_auth_text('otp_label')) . '">'
        . '<p class="kzcn-doorway-note" data-kzcn-auth-note role="status"></p>'
        . '<button class="kzcn-doorway-btn" type="submit">' . esc_html(kzcn_auth_text('otp_button')) . '</button>'
        . '<p class="kzcn-doorway-row"><button class="kzcn-doorway-text" type="button" data-kzcn-auth-back>' . esc_html(kzcn_auth_text('otp_back')) . '</button>'
        . '<button class="kzcn-doorway-text" type="button" data-kzcn-auth-resend>' . esc_html(kzcn_auth_text('resend')) . '</button></p></form>';
    return kzcn_auth_panel('login', $state, $login)
        . kzcn_auth_panel('register', $state, $register . kzcn_auth_foot('have_account', 'login', 'login_now'))
        . kzcn_auth_panel('code', $state, kzcn_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kzcn_auth_other('login', 'with_password') . kzcn_auth_foot('no_account', 'register', 'register_now'))
        . kzcn_auth_panel('lost', $state, kzcn_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kzcn_auth_foot('remembered', 'login', 'login_now'))
        . kzcn_auth_panel('otp', $state, $code);
}

function kzcn_auth_brand(): string
{
    $brand = kzcn_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kzcn-doorway-brand">' . $brand . '</div>';
}

function kzcn_auth_close(string $mode): string
{
    return '<a class="kzcn-doorway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kzcn-auth-close' : '') . ' aria-label="' . esc_attr(kzcn_auth_text('close')) . '">&times;</a>';
}

function kzcn_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kzcn_auth_text($key);
    }
    $colors = '--kzcn-auth-c:' . kzcn_member_look('brand') . ';--kzcn-auth-h:' . kzcn_member_look('header') . ';--kzcn-auth-a:' . kzcn_member_look('accent');
    return '<div class="kzcn-doorway kzcn-doorway-mode-' . esc_attr($mode) . '" data-kzcn-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KZCN_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kzcn-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kzcn-doorway-shade"' . ($mode === 'popup' ? ' data-kzcn-auth-close' : '') . '></div>'
        . kzcn_auth_frame($mode, kzcn_auth_panels($state))
        . '</div>';
}

function kzcn_auth_page(array $state): void
{
    if (kzcn_pretty_enabled()) {
        ob_start('kzcn_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kzcn_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kzcn_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KZCN_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kzcn_member_asset('css/auth.css')); ?>">
</head>
<body class="kzcn-doorway-page">
<?php echo kzcn_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kzcn_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
