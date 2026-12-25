<?php

defined('ABSPATH') || exit;

function tsk_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'tsk-access-' . str_replace(array('tsk_auth_', '_'), array('', '-'), $name);
    return '<div class="tsk-access-field"><label for="' . esc_attr($id) . '">' . esc_html(tsk_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="tsk-access-eye" type="button" data-tsk-auth-eye aria-label="' . esc_attr(tsk_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(tsk_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="tsk-access-hint">' . esc_html(tsk_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function tsk_auth_passwords(string $first, string $second): string
{
    return tsk_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . tsk_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function tsk_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(tsk_auth_url($view)) . '" data-tsk-auth-go="' . esc_attr($view) . '">' . esc_html(tsk_auth_text($label)) . '</a>';
}

function tsk_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="tsk-access-foot">' . esc_html(tsk_auth_text($text)) . ' ' . tsk_auth_go($view, $label) . '</p>';
}

function tsk_auth_other(string $view, string $label): string
{
    return '<p class="tsk-access-or"><span>' . esc_html(tsk_auth_text('or')) . '</span></p>' . tsk_auth_go($view, $label, 'tsk-access-ghost');
}

function tsk_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(tsk_auth_text($label)) . '</a>';
        }
    }
    return '<label class="tsk-access-agree"><input type="checkbox" name="tsk_auth_agree" value="1" required><span>' . esc_html(tsk_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(tsk_auth_text('and')) . ' ', $links) . '</span></label>';
}

function tsk_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="tsk-access-form" method="post" action="' . esc_url(tsk_auth_url($view)) . '"' . ($otp !== '' ? ' data-tsk-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="tsk_auth_nonce" value="' . esc_attr(wp_create_nonce('tsk_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="tsk-access-btn" type="submit">' . esc_html(tsk_auth_text($button)) . '</button></form>';
}

function tsk_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="tsk-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="tsk-access-panel" data-tsk-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="tsk-access-title">' . esc_html(tsk_auth_text($view . '_title')) . '</h1>'
        . '<p class="tsk-access-lead">' . esc_html(tsk_auth_text($view . '_lead')) . '</p>'
        . '<div data-tsk-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function tsk_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return tsk_auth_panel('setpass', $state, tsk_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . tsk_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => tsk_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-tsk-auth-email');
    $login = tsk_auth_form('login', $state, tsk_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . tsk_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="tsk-access-row"><label class="tsk-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(tsk_auth_text('remember')) . '</span></label>' . tsk_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . tsk_auth_other('code', 'code_title')
        . tsk_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? tsk_auth_form('register', $state, tsk_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . tsk_auth_passwords('tsk_auth_pass', 'tsk_auth_pass2') . tsk_auth_agree(), 'register_button', 'register')
        : '<p class="tsk-access-alert">' . esc_html(tsk_auth_text('registration_closed')) . '</p>';
    $code = '<form class="tsk-access-form" data-tsk-auth-code novalidate>'
        . '<p class="tsk-access-sent">' . esc_html(tsk_auth_text('otp_to')) . ' <b data-tsk-auth-to></b></p>'
        . '<input class="tsk-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(tsk_auth_text('otp_label')) . '">'
        . '<p class="tsk-access-note" data-tsk-auth-note role="status"></p>'
        . '<button class="tsk-access-btn" type="submit">' . esc_html(tsk_auth_text('otp_button')) . '</button>'
        . '<p class="tsk-access-row"><button class="tsk-access-text" type="button" data-tsk-auth-back>' . esc_html(tsk_auth_text('otp_back')) . '</button>'
        . '<button class="tsk-access-text" type="button" data-tsk-auth-resend>' . esc_html(tsk_auth_text('resend')) . '</button></p></form>';
    return tsk_auth_panel('login', $state, $login)
        . tsk_auth_panel('register', $state, $register . tsk_auth_foot('have_account', 'login', 'login_now'))
        . tsk_auth_panel('code', $state, tsk_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . tsk_auth_other('login', 'with_password') . tsk_auth_foot('no_account', 'register', 'register_now'))
        . tsk_auth_panel('lost', $state, tsk_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . tsk_auth_foot('remembered', 'login', 'login_now'))
        . tsk_auth_panel('otp', $state, $code);
}

function tsk_auth_brand(): string
{
    $brand = tsk_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="tsk-access-brand">' . $brand . '</div>';
}

function tsk_auth_close(string $mode): string
{
    return '<a class="tsk-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-tsk-auth-close' : '') . ' aria-label="' . esc_attr(tsk_auth_text('close')) . '">&times;</a>';
}

function tsk_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = tsk_auth_text($key);
    }
    $colors = '--tsk-auth-c:' . tsk_member_look('brand') . ';--tsk-auth-h:' . tsk_member_look('header') . ';--tsk-auth-a:' . tsk_member_look('accent');
    return '<div class="tsk-access tsk-access-mode-' . esc_attr($mode) . '" data-tsk-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(TSK_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-tsk-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="tsk-access-shade"' . ($mode === 'popup' ? ' data-tsk-auth-close' : '') . '></div>'
        . tsk_auth_frame($mode, tsk_auth_panels($state))
        . '</div>';
}

function tsk_auth_page(array $state): void
{
    if (tsk_pretty_enabled()) {
        ob_start('tsk_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(tsk_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php tsk_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(TSK_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(tsk_member_asset('css/auth.css')); ?>">
</head>
<body class="tsk-access-page">
<?php echo tsk_auth_card('page', $state); ?>
<script src="<?php echo esc_url(tsk_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
