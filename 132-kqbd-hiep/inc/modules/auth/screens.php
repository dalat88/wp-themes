<?php

defined('ABSPATH') || exit;

function kzhi_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kzhi-checkpoint-' . str_replace(array('kzhi_auth_', '_'), array('', '-'), $name);
    return '<div class="kzhi-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(kzhi_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kzhi-checkpoint-eye" type="button" data-kzhi-auth-eye aria-label="' . esc_attr(kzhi_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kzhi_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kzhi-checkpoint-hint">' . esc_html(kzhi_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kzhi_auth_passwords(string $first, string $second): string
{
    return kzhi_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kzhi_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kzhi_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kzhi_auth_url($view)) . '" data-kzhi-auth-go="' . esc_attr($view) . '">' . esc_html(kzhi_auth_text($label)) . '</a>';
}

function kzhi_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kzhi-checkpoint-foot">' . esc_html(kzhi_auth_text($text)) . ' ' . kzhi_auth_go($view, $label) . '</p>';
}

function kzhi_auth_other(string $view, string $label): string
{
    return '<p class="kzhi-checkpoint-or"><span>' . esc_html(kzhi_auth_text('or')) . '</span></p>' . kzhi_auth_go($view, $label, 'kzhi-checkpoint-ghost');
}

function kzhi_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kzhi_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kzhi-checkpoint-agree"><input type="checkbox" name="kzhi_auth_agree" value="1" required><span>' . esc_html(kzhi_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kzhi_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kzhi_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kzhi-checkpoint-form" method="post" action="' . esc_url(kzhi_auth_url($view)) . '"' . ($otp !== '' ? ' data-kzhi-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kzhi_auth_nonce" value="' . esc_attr(wp_create_nonce('kzhi_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kzhi-checkpoint-btn" type="submit">' . esc_html(kzhi_auth_text($button)) . '</button></form>';
}

function kzhi_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kzhi-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kzhi-checkpoint-panel" data-kzhi-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kzhi-checkpoint-title">' . esc_html(kzhi_auth_text($view . '_title')) . '</h1>'
        . '<p class="kzhi-checkpoint-lead">' . esc_html(kzhi_auth_text($view . '_lead')) . '</p>'
        . '<div data-kzhi-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kzhi_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kzhi_auth_panel('setpass', $state, kzhi_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kzhi_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kzhi_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kzhi-auth-email');
    $login = kzhi_auth_form('login', $state, kzhi_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kzhi_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kzhi-checkpoint-row"><label class="kzhi-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kzhi_auth_text('remember')) . '</span></label>' . kzhi_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kzhi_auth_other('code', 'code_title')
        . kzhi_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kzhi_auth_form('register', $state, kzhi_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kzhi_auth_passwords('kzhi_auth_pass', 'kzhi_auth_pass2') . kzhi_auth_agree(), 'register_button', 'register')
        : '<p class="kzhi-checkpoint-alert">' . esc_html(kzhi_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kzhi-checkpoint-form" data-kzhi-auth-code novalidate>'
        . '<p class="kzhi-checkpoint-sent">' . esc_html(kzhi_auth_text('otp_to')) . ' <b data-kzhi-auth-to></b></p>'
        . '<input class="kzhi-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kzhi_auth_text('otp_label')) . '">'
        . '<p class="kzhi-checkpoint-note" data-kzhi-auth-note role="status"></p>'
        . '<button class="kzhi-checkpoint-btn" type="submit">' . esc_html(kzhi_auth_text('otp_button')) . '</button>'
        . '<p class="kzhi-checkpoint-row"><button class="kzhi-checkpoint-text" type="button" data-kzhi-auth-back>' . esc_html(kzhi_auth_text('otp_back')) . '</button>'
        . '<button class="kzhi-checkpoint-text" type="button" data-kzhi-auth-resend>' . esc_html(kzhi_auth_text('resend')) . '</button></p></form>';
    return kzhi_auth_panel('login', $state, $login)
        . kzhi_auth_panel('register', $state, $register . kzhi_auth_foot('have_account', 'login', 'login_now'))
        . kzhi_auth_panel('code', $state, kzhi_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kzhi_auth_other('login', 'with_password') . kzhi_auth_foot('no_account', 'register', 'register_now'))
        . kzhi_auth_panel('lost', $state, kzhi_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kzhi_auth_foot('remembered', 'login', 'login_now'))
        . kzhi_auth_panel('otp', $state, $code);
}

function kzhi_auth_brand(): string
{
    $brand = kzhi_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kzhi-checkpoint-brand">' . $brand . '</div>';
}

function kzhi_auth_close(string $mode): string
{
    return '<a class="kzhi-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kzhi-auth-close' : '') . ' aria-label="' . esc_attr(kzhi_auth_text('close')) . '">&times;</a>';
}

function kzhi_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kzhi_auth_text($key);
    }
    $colors = '--kzhi-auth-c:' . kzhi_member_look('brand') . ';--kzhi-auth-h:' . kzhi_member_look('header') . ';--kzhi-auth-a:' . kzhi_member_look('accent');
    return '<div class="kzhi-checkpoint kzhi-checkpoint-mode-' . esc_attr($mode) . '" data-kzhi-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KZHI_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kzhi-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kzhi-checkpoint-shade"' . ($mode === 'popup' ? ' data-kzhi-auth-close' : '') . '></div>'
        . kzhi_auth_frame($mode, kzhi_auth_panels($state))
        . '</div>';
}

function kzhi_auth_page(array $state): void
{
    if (kzhi_pretty_enabled()) {
        ob_start('kzhi_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kzhi_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kzhi_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KZHI_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kzhi_member_asset('css/auth.css')); ?>">
</head>
<body class="kzhi-checkpoint-page">
<?php echo kzhi_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kzhi_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
