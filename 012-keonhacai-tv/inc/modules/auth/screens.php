<?php

defined('ABSPATH') || exit;

function knt_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'knt-gate-' . str_replace(array('knt_auth_', '_'), array('', '-'), $name);
    return '<div class="knt-gate-field"><label for="' . esc_attr($id) . '">' . esc_html(knt_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="knt-gate-eye" type="button" data-knt-auth-eye aria-label="' . esc_attr(knt_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(knt_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="knt-gate-hint">' . esc_html(knt_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function knt_auth_passwords(string $first, string $second): string
{
    return knt_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . knt_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function knt_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(knt_auth_url($view)) . '" data-knt-auth-go="' . esc_attr($view) . '">' . esc_html(knt_auth_text($label)) . '</a>';
}

function knt_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="knt-gate-foot">' . esc_html(knt_auth_text($text)) . ' ' . knt_auth_go($view, $label) . '</p>';
}

function knt_auth_other(string $view, string $label): string
{
    return '<p class="knt-gate-or"><span>' . esc_html(knt_auth_text('or')) . '</span></p>' . knt_auth_go($view, $label, 'knt-gate-ghost');
}

function knt_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(knt_auth_text($label)) . '</a>';
        }
    }
    return '<label class="knt-gate-agree"><input type="checkbox" name="knt_auth_agree" value="1" required><span>' . esc_html(knt_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(knt_auth_text('and')) . ' ', $links) . '</span></label>';
}

function knt_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="knt-gate-form" method="post" action="' . esc_url(knt_auth_url($view)) . '"' . ($otp !== '' ? ' data-knt-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="knt_auth_nonce" value="' . esc_attr(wp_create_nonce('knt_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="knt-gate-btn" type="submit">' . esc_html(knt_auth_text($button)) . '</button></form>';
}

function knt_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="knt-gate-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="knt-gate-panel" data-knt-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="knt-gate-title">' . esc_html(knt_auth_text($view . '_title')) . '</h1>'
        . '<p class="knt-gate-lead">' . esc_html(knt_auth_text($view . '_lead')) . '</p>'
        . '<div data-knt-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function knt_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return knt_auth_panel('setpass', $state, knt_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . knt_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => knt_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-knt-auth-email');
    $login = knt_auth_form('login', $state, knt_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . knt_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="knt-gate-row"><label class="knt-gate-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(knt_auth_text('remember')) . '</span></label>' . knt_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . knt_auth_other('code', 'code_title')
        . knt_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? knt_auth_form('register', $state, knt_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . knt_auth_passwords('knt_auth_pass', 'knt_auth_pass2') . knt_auth_agree(), 'register_button', 'register')
        : '<p class="knt-gate-alert">' . esc_html(knt_auth_text('registration_closed')) . '</p>';
    $code = '<form class="knt-gate-form" data-knt-auth-code novalidate>'
        . '<p class="knt-gate-sent">' . esc_html(knt_auth_text('otp_to')) . ' <b data-knt-auth-to></b></p>'
        . '<input class="knt-gate-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(knt_auth_text('otp_label')) . '">'
        . '<p class="knt-gate-note" data-knt-auth-note role="status"></p>'
        . '<button class="knt-gate-btn" type="submit">' . esc_html(knt_auth_text('otp_button')) . '</button>'
        . '<p class="knt-gate-row"><button class="knt-gate-text" type="button" data-knt-auth-back>' . esc_html(knt_auth_text('otp_back')) . '</button>'
        . '<button class="knt-gate-text" type="button" data-knt-auth-resend>' . esc_html(knt_auth_text('resend')) . '</button></p></form>';
    return knt_auth_panel('login', $state, $login)
        . knt_auth_panel('register', $state, $register . knt_auth_foot('have_account', 'login', 'login_now'))
        . knt_auth_panel('code', $state, knt_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . knt_auth_other('login', 'with_password') . knt_auth_foot('no_account', 'register', 'register_now'))
        . knt_auth_panel('lost', $state, knt_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . knt_auth_foot('remembered', 'login', 'login_now'))
        . knt_auth_panel('otp', $state, $code);
}

function knt_auth_brand(): string
{
    $brand = knt_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="knt-gate-brand">' . $brand . '</div>';
}

function knt_auth_close(string $mode): string
{
    return '<a class="knt-gate-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-knt-auth-close' : '') . ' aria-label="' . esc_attr(knt_auth_text('close')) . '">&times;</a>';
}

function knt_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = knt_auth_text($key);
    }
    $colors = '--knt-auth-c:' . knt_member_look('brand') . ';--knt-auth-h:' . knt_member_look('header') . ';--knt-auth-a:' . knt_member_look('accent');
    return '<div class="knt-gate knt-gate-mode-' . esc_attr($mode) . '" data-knt-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNT_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-knt-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="knt-gate-shade"' . ($mode === 'popup' ? ' data-knt-auth-close' : '') . '></div>'
        . knt_auth_frame($mode, knt_auth_panels($state))
        . '</div>';
}

function knt_auth_page(array $state): void
{
    if (knt_pretty_enabled()) {
        ob_start('knt_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(knt_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php knt_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNT_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(knt_member_asset('css/auth.css')); ?>">
</head>
<body class="knt-gate-page">
<?php echo knt_auth_card('page', $state); ?>
<script src="<?php echo esc_url(knt_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
