<?php

defined('ABSPATH') || exit;

function kngd_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kngd-vestibule-' . str_replace(array('kngd_auth_', '_'), array('', '-'), $name);
    return '<div class="kngd-vestibule-field"><label for="' . esc_attr($id) . '">' . esc_html(kngd_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kngd-vestibule-eye" type="button" data-kngd-auth-eye aria-label="' . esc_attr(kngd_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kngd_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kngd-vestibule-hint">' . esc_html(kngd_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kngd_auth_passwords(string $first, string $second): string
{
    return kngd_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kngd_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kngd_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kngd_auth_url($view)) . '" data-kngd-auth-go="' . esc_attr($view) . '">' . esc_html(kngd_auth_text($label)) . '</a>';
}

function kngd_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kngd-vestibule-foot">' . esc_html(kngd_auth_text($text)) . ' ' . kngd_auth_go($view, $label) . '</p>';
}

function kngd_auth_other(string $view, string $label): string
{
    return '<p class="kngd-vestibule-or"><span>' . esc_html(kngd_auth_text('or')) . '</span></p>' . kngd_auth_go($view, $label, 'kngd-vestibule-ghost');
}

function kngd_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kngd_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kngd-vestibule-agree"><input type="checkbox" name="kngd_auth_agree" value="1" required><span>' . esc_html(kngd_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kngd_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kngd_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kngd-vestibule-form" method="post" action="' . esc_url(kngd_auth_url($view)) . '"' . ($otp !== '' ? ' data-kngd-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kngd_auth_nonce" value="' . esc_attr(wp_create_nonce('kngd_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kngd-vestibule-btn" type="submit">' . esc_html(kngd_auth_text($button)) . '</button></form>';
}

function kngd_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kngd-vestibule-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kngd-vestibule-panel" data-kngd-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kngd-vestibule-title">' . esc_html(kngd_auth_text($view . '_title')) . '</h1>'
        . '<p class="kngd-vestibule-lead">' . esc_html(kngd_auth_text($view . '_lead')) . '</p>'
        . '<div data-kngd-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kngd_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kngd_auth_panel('setpass', $state, kngd_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kngd_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kngd_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kngd-auth-email');
    $login = kngd_auth_form('login', $state, kngd_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kngd_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kngd-vestibule-row"><label class="kngd-vestibule-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kngd_auth_text('remember')) . '</span></label>' . kngd_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kngd_auth_other('code', 'code_title')
        . kngd_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kngd_auth_form('register', $state, kngd_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kngd_auth_passwords('kngd_auth_pass', 'kngd_auth_pass2') . kngd_auth_agree(), 'register_button', 'register')
        : '<p class="kngd-vestibule-alert">' . esc_html(kngd_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kngd-vestibule-form" data-kngd-auth-code novalidate>'
        . '<p class="kngd-vestibule-sent">' . esc_html(kngd_auth_text('otp_to')) . ' <b data-kngd-auth-to></b></p>'
        . '<input class="kngd-vestibule-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kngd_auth_text('otp_label')) . '">'
        . '<p class="kngd-vestibule-note" data-kngd-auth-note role="status"></p>'
        . '<button class="kngd-vestibule-btn" type="submit">' . esc_html(kngd_auth_text('otp_button')) . '</button>'
        . '<p class="kngd-vestibule-row"><button class="kngd-vestibule-text" type="button" data-kngd-auth-back>' . esc_html(kngd_auth_text('otp_back')) . '</button>'
        . '<button class="kngd-vestibule-text" type="button" data-kngd-auth-resend>' . esc_html(kngd_auth_text('resend')) . '</button></p></form>';
    return kngd_auth_panel('login', $state, $login)
        . kngd_auth_panel('register', $state, $register . kngd_auth_foot('have_account', 'login', 'login_now'))
        . kngd_auth_panel('code', $state, kngd_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kngd_auth_other('login', 'with_password') . kngd_auth_foot('no_account', 'register', 'register_now'))
        . kngd_auth_panel('lost', $state, kngd_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kngd_auth_foot('remembered', 'login', 'login_now'))
        . kngd_auth_panel('otp', $state, $code);
}

function kngd_auth_brand(): string
{
    $brand = kngd_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kngd-vestibule-brand">' . $brand . '</div>';
}

function kngd_auth_close(string $mode): string
{
    return '<a class="kngd-vestibule-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kngd-auth-close' : '') . ' aria-label="' . esc_attr(kngd_auth_text('close')) . '">&times;</a>';
}

function kngd_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kngd_auth_text($key);
    }
    $colors = '--kngd-auth-c:' . kngd_member_look('brand') . ';--kngd-auth-h:' . kngd_member_look('header') . ';--kngd-auth-a:' . kngd_member_look('accent');
    return '<div class="kngd-vestibule kngd-vestibule-mode-' . esc_attr($mode) . '" data-kngd-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNGD_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kngd-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kngd-vestibule-shade"' . ($mode === 'popup' ? ' data-kngd-auth-close' : '') . '></div>'
        . kngd_auth_frame($mode, kngd_auth_panels($state))
        . '</div>';
}

function kngd_auth_page(array $state): void
{
    if (kngd_pretty_enabled()) {
        ob_start('kngd_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kngd_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kngd_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNGD_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kngd_member_asset('css/auth.css')); ?>">
</head>
<body class="kngd-vestibule-page">
<?php echo kngd_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kngd_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
