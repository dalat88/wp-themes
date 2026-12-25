<?php

defined('ABSPATH') || exit;

function kql_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kql-vestibule-' . str_replace(array('kql_auth_', '_'), array('', '-'), $name);
    return '<div class="kql-vestibule-field"><label for="' . esc_attr($id) . '">' . esc_html(kql_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kql-vestibule-eye" type="button" data-kql-auth-eye aria-label="' . esc_attr(kql_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kql_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kql-vestibule-hint">' . esc_html(kql_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kql_auth_passwords(string $first, string $second): string
{
    return kql_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kql_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kql_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kql_auth_url($view)) . '" data-kql-auth-go="' . esc_attr($view) . '">' . esc_html(kql_auth_text($label)) . '</a>';
}

function kql_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kql-vestibule-foot">' . esc_html(kql_auth_text($text)) . ' ' . kql_auth_go($view, $label) . '</p>';
}

function kql_auth_other(string $view, string $label): string
{
    return '<p class="kql-vestibule-or"><span>' . esc_html(kql_auth_text('or')) . '</span></p>' . kql_auth_go($view, $label, 'kql-vestibule-ghost');
}

function kql_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kql_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kql-vestibule-agree"><input type="checkbox" name="kql_auth_agree" value="1" required><span>' . esc_html(kql_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kql_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kql_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kql-vestibule-form" method="post" action="' . esc_url(kql_auth_url($view)) . '"' . ($otp !== '' ? ' data-kql-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kql_auth_nonce" value="' . esc_attr(wp_create_nonce('kql_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kql-vestibule-btn" type="submit">' . esc_html(kql_auth_text($button)) . '</button></form>';
}

function kql_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kql-vestibule-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kql-vestibule-panel" data-kql-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kql-vestibule-title">' . esc_html(kql_auth_text($view . '_title')) . '</h1>'
        . '<p class="kql-vestibule-lead">' . esc_html(kql_auth_text($view . '_lead')) . '</p>'
        . '<div data-kql-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kql_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kql_auth_panel('setpass', $state, kql_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kql_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kql_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kql-auth-email');
    $login = kql_auth_form('login', $state, kql_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kql_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kql-vestibule-row"><label class="kql-vestibule-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kql_auth_text('remember')) . '</span></label>' . kql_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kql_auth_other('code', 'code_title')
        . kql_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kql_auth_form('register', $state, kql_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kql_auth_passwords('kql_auth_pass', 'kql_auth_pass2') . kql_auth_agree(), 'register_button', 'register')
        : '<p class="kql-vestibule-alert">' . esc_html(kql_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kql-vestibule-form" data-kql-auth-code novalidate>'
        . '<p class="kql-vestibule-sent">' . esc_html(kql_auth_text('otp_to')) . ' <b data-kql-auth-to></b></p>'
        . '<input class="kql-vestibule-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kql_auth_text('otp_label')) . '">'
        . '<p class="kql-vestibule-note" data-kql-auth-note role="status"></p>'
        . '<button class="kql-vestibule-btn" type="submit">' . esc_html(kql_auth_text('otp_button')) . '</button>'
        . '<p class="kql-vestibule-row"><button class="kql-vestibule-text" type="button" data-kql-auth-back>' . esc_html(kql_auth_text('otp_back')) . '</button>'
        . '<button class="kql-vestibule-text" type="button" data-kql-auth-resend>' . esc_html(kql_auth_text('resend')) . '</button></p></form>';
    return kql_auth_panel('login', $state, $login)
        . kql_auth_panel('register', $state, $register . kql_auth_foot('have_account', 'login', 'login_now'))
        . kql_auth_panel('code', $state, kql_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kql_auth_other('login', 'with_password') . kql_auth_foot('no_account', 'register', 'register_now'))
        . kql_auth_panel('lost', $state, kql_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kql_auth_foot('remembered', 'login', 'login_now'))
        . kql_auth_panel('otp', $state, $code);
}

function kql_auth_brand(): string
{
    $brand = kql_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kql-vestibule-brand">' . $brand . '</div>';
}

function kql_auth_close(string $mode): string
{
    return '<a class="kql-vestibule-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kql-auth-close' : '') . ' aria-label="' . esc_attr(kql_auth_text('close')) . '">&times;</a>';
}

function kql_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kql_auth_text($key);
    }
    $colors = '--kql-auth-c:' . kql_member_look('brand') . ';--kql-auth-h:' . kql_member_look('header') . ';--kql-auth-a:' . kql_member_look('accent');
    return '<div class="kql-vestibule kql-vestibule-mode-' . esc_attr($mode) . '" data-kql-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KQL_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kql-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kql-vestibule-shade"' . ($mode === 'popup' ? ' data-kql-auth-close' : '') . '></div>'
        . kql_auth_frame($mode, kql_auth_panels($state))
        . '</div>';
}

function kql_auth_page(array $state): void
{
    if (kql_pretty_enabled()) {
        ob_start('kql_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kql_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kql_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KQL_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kql_member_asset('css/auth.css')); ?>">
</head>
<body class="kql-vestibule-page">
<?php echo kql_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kql_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
