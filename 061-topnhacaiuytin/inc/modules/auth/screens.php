<?php

defined('ABSPATH') || exit;

function tnu_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'tnu-access-' . str_replace(array('tnu_auth_', '_'), array('', '-'), $name);
    return '<div class="tnu-access-field"><label for="' . esc_attr($id) . '">' . esc_html(tnu_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="tnu-access-eye" type="button" data-tnu-auth-eye aria-label="' . esc_attr(tnu_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(tnu_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="tnu-access-hint">' . esc_html(tnu_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function tnu_auth_passwords(string $first, string $second): string
{
    return tnu_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . tnu_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function tnu_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(tnu_auth_url($view)) . '" data-tnu-auth-go="' . esc_attr($view) . '">' . esc_html(tnu_auth_text($label)) . '</a>';
}

function tnu_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="tnu-access-foot">' . esc_html(tnu_auth_text($text)) . ' ' . tnu_auth_go($view, $label) . '</p>';
}

function tnu_auth_other(string $view, string $label): string
{
    return '<p class="tnu-access-or"><span>' . esc_html(tnu_auth_text('or')) . '</span></p>' . tnu_auth_go($view, $label, 'tnu-access-ghost');
}

function tnu_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(tnu_auth_text($label)) . '</a>';
        }
    }
    return '<label class="tnu-access-agree"><input type="checkbox" name="tnu_auth_agree" value="1" required><span>' . esc_html(tnu_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(tnu_auth_text('and')) . ' ', $links) . '</span></label>';
}

function tnu_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="tnu-access-form" method="post" action="' . esc_url(tnu_auth_url($view)) . '"' . ($otp !== '' ? ' data-tnu-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="tnu_auth_nonce" value="' . esc_attr(wp_create_nonce('tnu_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="tnu-access-btn" type="submit">' . esc_html(tnu_auth_text($button)) . '</button></form>';
}

function tnu_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="tnu-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="tnu-access-panel" data-tnu-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="tnu-access-title">' . esc_html(tnu_auth_text($view . '_title')) . '</h1>'
        . '<p class="tnu-access-lead">' . esc_html(tnu_auth_text($view . '_lead')) . '</p>'
        . '<div data-tnu-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function tnu_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return tnu_auth_panel('setpass', $state, tnu_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . tnu_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => tnu_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-tnu-auth-email');
    $login = tnu_auth_form('login', $state, tnu_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . tnu_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="tnu-access-row"><label class="tnu-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(tnu_auth_text('remember')) . '</span></label>' . tnu_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . tnu_auth_other('code', 'code_title')
        . tnu_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? tnu_auth_form('register', $state, tnu_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . tnu_auth_passwords('tnu_auth_pass', 'tnu_auth_pass2') . tnu_auth_agree(), 'register_button', 'register')
        : '<p class="tnu-access-alert">' . esc_html(tnu_auth_text('registration_closed')) . '</p>';
    $code = '<form class="tnu-access-form" data-tnu-auth-code novalidate>'
        . '<p class="tnu-access-sent">' . esc_html(tnu_auth_text('otp_to')) . ' <b data-tnu-auth-to></b></p>'
        . '<input class="tnu-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(tnu_auth_text('otp_label')) . '">'
        . '<p class="tnu-access-note" data-tnu-auth-note role="status"></p>'
        . '<button class="tnu-access-btn" type="submit">' . esc_html(tnu_auth_text('otp_button')) . '</button>'
        . '<p class="tnu-access-row"><button class="tnu-access-text" type="button" data-tnu-auth-back>' . esc_html(tnu_auth_text('otp_back')) . '</button>'
        . '<button class="tnu-access-text" type="button" data-tnu-auth-resend>' . esc_html(tnu_auth_text('resend')) . '</button></p></form>';
    return tnu_auth_panel('login', $state, $login)
        . tnu_auth_panel('register', $state, $register . tnu_auth_foot('have_account', 'login', 'login_now'))
        . tnu_auth_panel('code', $state, tnu_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . tnu_auth_other('login', 'with_password') . tnu_auth_foot('no_account', 'register', 'register_now'))
        . tnu_auth_panel('lost', $state, tnu_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . tnu_auth_foot('remembered', 'login', 'login_now'))
        . tnu_auth_panel('otp', $state, $code);
}

function tnu_auth_brand(): string
{
    $brand = tnu_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="tnu-access-brand">' . $brand . '</div>';
}

function tnu_auth_close(string $mode): string
{
    return '<a class="tnu-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-tnu-auth-close' : '') . ' aria-label="' . esc_attr(tnu_auth_text('close')) . '">&times;</a>';
}

function tnu_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = tnu_auth_text($key);
    }
    $colors = '--tnu-auth-c:' . tnu_member_look('brand') . ';--tnu-auth-h:' . tnu_member_look('header') . ';--tnu-auth-a:' . tnu_member_look('accent');
    return '<div class="tnu-access tnu-access-mode-' . esc_attr($mode) . '" data-tnu-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(TNU_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-tnu-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="tnu-access-shade"' . ($mode === 'popup' ? ' data-tnu-auth-close' : '') . '></div>'
        . tnu_auth_frame($mode, tnu_auth_panels($state))
        . '</div>';
}

function tnu_auth_page(array $state): void
{
    if (tnu_pretty_enabled()) {
        ob_start('tnu_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(tnu_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php tnu_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(TNU_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(tnu_member_asset('css/auth.css')); ?>">
</head>
<body class="tnu-access-page">
<?php echo tnu_auth_card('page', $state); ?>
<script src="<?php echo esc_url(tnu_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
