<?php

defined('ABSPATH') || exit;

function kqx_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kqx-doorway-' . str_replace(array('kqx_auth_', '_'), array('', '-'), $name);
    return '<div class="kqx-doorway-field"><label for="' . esc_attr($id) . '">' . esc_html(kqx_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kqx-doorway-eye" type="button" data-kqx-auth-eye aria-label="' . esc_attr(kqx_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kqx_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kqx-doorway-hint">' . esc_html(kqx_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kqx_auth_passwords(string $first, string $second): string
{
    return kqx_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kqx_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kqx_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kqx_auth_url($view)) . '" data-kqx-auth-go="' . esc_attr($view) . '">' . esc_html(kqx_auth_text($label)) . '</a>';
}

function kqx_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kqx-doorway-foot">' . esc_html(kqx_auth_text($text)) . ' ' . kqx_auth_go($view, $label) . '</p>';
}

function kqx_auth_other(string $view, string $label): string
{
    return '<p class="kqx-doorway-or"><span>' . esc_html(kqx_auth_text('or')) . '</span></p>' . kqx_auth_go($view, $label, 'kqx-doorway-ghost');
}

function kqx_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kqx_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kqx-doorway-agree"><input type="checkbox" name="kqx_auth_agree" value="1" required><span>' . esc_html(kqx_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kqx_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kqx_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kqx-doorway-form" method="post" action="' . esc_url(kqx_auth_url($view)) . '"' . ($otp !== '' ? ' data-kqx-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kqx_auth_nonce" value="' . esc_attr(wp_create_nonce('kqx_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kqx-doorway-btn" type="submit">' . esc_html(kqx_auth_text($button)) . '</button></form>';
}

function kqx_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kqx-doorway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kqx-doorway-panel" data-kqx-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kqx-doorway-title">' . esc_html(kqx_auth_text($view . '_title')) . '</h1>'
        . '<p class="kqx-doorway-lead">' . esc_html(kqx_auth_text($view . '_lead')) . '</p>'
        . '<div data-kqx-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kqx_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kqx_auth_panel('setpass', $state, kqx_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kqx_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kqx_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kqx-auth-email');
    $login = kqx_auth_form('login', $state, kqx_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kqx_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kqx-doorway-row"><label class="kqx-doorway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kqx_auth_text('remember')) . '</span></label>' . kqx_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kqx_auth_other('code', 'code_title')
        . kqx_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kqx_auth_form('register', $state, kqx_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kqx_auth_passwords('kqx_auth_pass', 'kqx_auth_pass2') . kqx_auth_agree(), 'register_button', 'register')
        : '<p class="kqx-doorway-alert">' . esc_html(kqx_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kqx-doorway-form" data-kqx-auth-code novalidate>'
        . '<p class="kqx-doorway-sent">' . esc_html(kqx_auth_text('otp_to')) . ' <b data-kqx-auth-to></b></p>'
        . '<input class="kqx-doorway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kqx_auth_text('otp_label')) . '">'
        . '<p class="kqx-doorway-note" data-kqx-auth-note role="status"></p>'
        . '<button class="kqx-doorway-btn" type="submit">' . esc_html(kqx_auth_text('otp_button')) . '</button>'
        . '<p class="kqx-doorway-row"><button class="kqx-doorway-text" type="button" data-kqx-auth-back>' . esc_html(kqx_auth_text('otp_back')) . '</button>'
        . '<button class="kqx-doorway-text" type="button" data-kqx-auth-resend>' . esc_html(kqx_auth_text('resend')) . '</button></p></form>';
    return kqx_auth_panel('login', $state, $login)
        . kqx_auth_panel('register', $state, $register . kqx_auth_foot('have_account', 'login', 'login_now'))
        . kqx_auth_panel('code', $state, kqx_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kqx_auth_other('login', 'with_password') . kqx_auth_foot('no_account', 'register', 'register_now'))
        . kqx_auth_panel('lost', $state, kqx_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kqx_auth_foot('remembered', 'login', 'login_now'))
        . kqx_auth_panel('otp', $state, $code);
}

function kqx_auth_brand(): string
{
    $brand = kqx_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kqx-doorway-brand">' . $brand . '</div>';
}

function kqx_auth_close(string $mode): string
{
    return '<a class="kqx-doorway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kqx-auth-close' : '') . ' aria-label="' . esc_attr(kqx_auth_text('close')) . '">&times;</a>';
}

function kqx_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kqx_auth_text($key);
    }
    $colors = '--kqx-auth-c:' . kqx_member_look('brand') . ';--kqx-auth-h:' . kqx_member_look('header') . ';--kqx-auth-a:' . kqx_member_look('accent');
    return '<div class="kqx-doorway kqx-doorway-mode-' . esc_attr($mode) . '" data-kqx-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KQX_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kqx-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kqx-doorway-shade"' . ($mode === 'popup' ? ' data-kqx-auth-close' : '') . '></div>'
        . kqx_auth_frame($mode, kqx_auth_panels($state))
        . '</div>';
}

function kqx_auth_page(array $state): void
{
    if (kqx_pretty_enabled()) {
        ob_start('kqx_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kqx_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kqx_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KQX_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kqx_member_asset('css/auth.css')); ?>">
</head>
<body class="kqx-doorway-page">
<?php echo kqx_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kqx_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
