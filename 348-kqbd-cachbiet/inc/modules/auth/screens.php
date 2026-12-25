<?php

defined('ABSPATH') || exit;

function kzca_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kzca-vestibule-' . str_replace(array('kzca_auth_', '_'), array('', '-'), $name);
    return '<div class="kzca-vestibule-field"><label for="' . esc_attr($id) . '">' . esc_html(kzca_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kzca-vestibule-eye" type="button" data-kzca-auth-eye aria-label="' . esc_attr(kzca_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kzca_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kzca-vestibule-hint">' . esc_html(kzca_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kzca_auth_passwords(string $first, string $second): string
{
    return kzca_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kzca_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kzca_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kzca_auth_url($view)) . '" data-kzca-auth-go="' . esc_attr($view) . '">' . esc_html(kzca_auth_text($label)) . '</a>';
}

function kzca_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kzca-vestibule-foot">' . esc_html(kzca_auth_text($text)) . ' ' . kzca_auth_go($view, $label) . '</p>';
}

function kzca_auth_other(string $view, string $label): string
{
    return '<p class="kzca-vestibule-or"><span>' . esc_html(kzca_auth_text('or')) . '</span></p>' . kzca_auth_go($view, $label, 'kzca-vestibule-ghost');
}

function kzca_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kzca_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kzca-vestibule-agree"><input type="checkbox" name="kzca_auth_agree" value="1" required><span>' . esc_html(kzca_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kzca_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kzca_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kzca-vestibule-form" method="post" action="' . esc_url(kzca_auth_url($view)) . '"' . ($otp !== '' ? ' data-kzca-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kzca_auth_nonce" value="' . esc_attr(wp_create_nonce('kzca_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kzca-vestibule-btn" type="submit">' . esc_html(kzca_auth_text($button)) . '</button></form>';
}

function kzca_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kzca-vestibule-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kzca-vestibule-panel" data-kzca-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kzca-vestibule-title">' . esc_html(kzca_auth_text($view . '_title')) . '</h1>'
        . '<p class="kzca-vestibule-lead">' . esc_html(kzca_auth_text($view . '_lead')) . '</p>'
        . '<div data-kzca-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kzca_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kzca_auth_panel('setpass', $state, kzca_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kzca_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kzca_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kzca-auth-email');
    $login = kzca_auth_form('login', $state, kzca_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kzca_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kzca-vestibule-row"><label class="kzca-vestibule-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kzca_auth_text('remember')) . '</span></label>' . kzca_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kzca_auth_other('code', 'code_title')
        . kzca_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kzca_auth_form('register', $state, kzca_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kzca_auth_passwords('kzca_auth_pass', 'kzca_auth_pass2') . kzca_auth_agree(), 'register_button', 'register')
        : '<p class="kzca-vestibule-alert">' . esc_html(kzca_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kzca-vestibule-form" data-kzca-auth-code novalidate>'
        . '<p class="kzca-vestibule-sent">' . esc_html(kzca_auth_text('otp_to')) . ' <b data-kzca-auth-to></b></p>'
        . '<input class="kzca-vestibule-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kzca_auth_text('otp_label')) . '">'
        . '<p class="kzca-vestibule-note" data-kzca-auth-note role="status"></p>'
        . '<button class="kzca-vestibule-btn" type="submit">' . esc_html(kzca_auth_text('otp_button')) . '</button>'
        . '<p class="kzca-vestibule-row"><button class="kzca-vestibule-text" type="button" data-kzca-auth-back>' . esc_html(kzca_auth_text('otp_back')) . '</button>'
        . '<button class="kzca-vestibule-text" type="button" data-kzca-auth-resend>' . esc_html(kzca_auth_text('resend')) . '</button></p></form>';
    return kzca_auth_panel('login', $state, $login)
        . kzca_auth_panel('register', $state, $register . kzca_auth_foot('have_account', 'login', 'login_now'))
        . kzca_auth_panel('code', $state, kzca_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kzca_auth_other('login', 'with_password') . kzca_auth_foot('no_account', 'register', 'register_now'))
        . kzca_auth_panel('lost', $state, kzca_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kzca_auth_foot('remembered', 'login', 'login_now'))
        . kzca_auth_panel('otp', $state, $code);
}

function kzca_auth_brand(): string
{
    $brand = kzca_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kzca-vestibule-brand">' . $brand . '</div>';
}

function kzca_auth_close(string $mode): string
{
    return '<a class="kzca-vestibule-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kzca-auth-close' : '') . ' aria-label="' . esc_attr(kzca_auth_text('close')) . '">&times;</a>';
}

function kzca_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kzca_auth_text($key);
    }
    $colors = '--kzca-auth-c:' . kzca_member_look('brand') . ';--kzca-auth-h:' . kzca_member_look('header') . ';--kzca-auth-a:' . kzca_member_look('accent');
    return '<div class="kzca-vestibule kzca-vestibule-mode-' . esc_attr($mode) . '" data-kzca-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KZCA_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kzca-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kzca-vestibule-shade"' . ($mode === 'popup' ? ' data-kzca-auth-close' : '') . '></div>'
        . kzca_auth_frame($mode, kzca_auth_panels($state))
        . '</div>';
}

function kzca_auth_page(array $state): void
{
    if (kzca_pretty_enabled()) {
        ob_start('kzca_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kzca_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kzca_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KZCA_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kzca_member_asset('css/auth.css')); ?>">
</head>
<body class="kzca-vestibule-page">
<?php echo kzca_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kzca_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
