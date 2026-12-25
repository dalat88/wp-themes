<?php

defined('ABSPATH') || exit;

function tlk_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'tlk-checkpoint-' . str_replace(array('tlk_auth_', '_'), array('', '-'), $name);
    return '<div class="tlk-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(tlk_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="tlk-checkpoint-eye" type="button" data-tlk-auth-eye aria-label="' . esc_attr(tlk_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(tlk_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="tlk-checkpoint-hint">' . esc_html(tlk_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function tlk_auth_passwords(string $first, string $second): string
{
    return tlk_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . tlk_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function tlk_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(tlk_auth_url($view)) . '" data-tlk-auth-go="' . esc_attr($view) . '">' . esc_html(tlk_auth_text($label)) . '</a>';
}

function tlk_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="tlk-checkpoint-foot">' . esc_html(tlk_auth_text($text)) . ' ' . tlk_auth_go($view, $label) . '</p>';
}

function tlk_auth_other(string $view, string $label): string
{
    return '<p class="tlk-checkpoint-or"><span>' . esc_html(tlk_auth_text('or')) . '</span></p>' . tlk_auth_go($view, $label, 'tlk-checkpoint-ghost');
}

function tlk_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(tlk_auth_text($label)) . '</a>';
        }
    }
    return '<label class="tlk-checkpoint-agree"><input type="checkbox" name="tlk_auth_agree" value="1" required><span>' . esc_html(tlk_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(tlk_auth_text('and')) . ' ', $links) . '</span></label>';
}

function tlk_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="tlk-checkpoint-form" method="post" action="' . esc_url(tlk_auth_url($view)) . '"' . ($otp !== '' ? ' data-tlk-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="tlk_auth_nonce" value="' . esc_attr(wp_create_nonce('tlk_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="tlk-checkpoint-btn" type="submit">' . esc_html(tlk_auth_text($button)) . '</button></form>';
}

function tlk_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="tlk-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="tlk-checkpoint-panel" data-tlk-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="tlk-checkpoint-title">' . esc_html(tlk_auth_text($view . '_title')) . '</h1>'
        . '<p class="tlk-checkpoint-lead">' . esc_html(tlk_auth_text($view . '_lead')) . '</p>'
        . '<div data-tlk-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function tlk_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return tlk_auth_panel('setpass', $state, tlk_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . tlk_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => tlk_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-tlk-auth-email');
    $login = tlk_auth_form('login', $state, tlk_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . tlk_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="tlk-checkpoint-row"><label class="tlk-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(tlk_auth_text('remember')) . '</span></label>' . tlk_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . tlk_auth_other('code', 'code_title')
        . tlk_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? tlk_auth_form('register', $state, tlk_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . tlk_auth_passwords('tlk_auth_pass', 'tlk_auth_pass2') . tlk_auth_agree(), 'register_button', 'register')
        : '<p class="tlk-checkpoint-alert">' . esc_html(tlk_auth_text('registration_closed')) . '</p>';
    $code = '<form class="tlk-checkpoint-form" data-tlk-auth-code novalidate>'
        . '<p class="tlk-checkpoint-sent">' . esc_html(tlk_auth_text('otp_to')) . ' <b data-tlk-auth-to></b></p>'
        . '<input class="tlk-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(tlk_auth_text('otp_label')) . '">'
        . '<p class="tlk-checkpoint-note" data-tlk-auth-note role="status"></p>'
        . '<button class="tlk-checkpoint-btn" type="submit">' . esc_html(tlk_auth_text('otp_button')) . '</button>'
        . '<p class="tlk-checkpoint-row"><button class="tlk-checkpoint-text" type="button" data-tlk-auth-back>' . esc_html(tlk_auth_text('otp_back')) . '</button>'
        . '<button class="tlk-checkpoint-text" type="button" data-tlk-auth-resend>' . esc_html(tlk_auth_text('resend')) . '</button></p></form>';
    return tlk_auth_panel('login', $state, $login)
        . tlk_auth_panel('register', $state, $register . tlk_auth_foot('have_account', 'login', 'login_now'))
        . tlk_auth_panel('code', $state, tlk_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . tlk_auth_other('login', 'with_password') . tlk_auth_foot('no_account', 'register', 'register_now'))
        . tlk_auth_panel('lost', $state, tlk_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . tlk_auth_foot('remembered', 'login', 'login_now'))
        . tlk_auth_panel('otp', $state, $code);
}

function tlk_auth_brand(): string
{
    $brand = tlk_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="tlk-checkpoint-brand">' . $brand . '</div>';
}

function tlk_auth_close(string $mode): string
{
    return '<a class="tlk-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-tlk-auth-close' : '') . ' aria-label="' . esc_attr(tlk_auth_text('close')) . '">&times;</a>';
}

function tlk_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = tlk_auth_text($key);
    }
    $colors = '--tlk-auth-c:' . tlk_member_look('brand') . ';--tlk-auth-h:' . tlk_member_look('header') . ';--tlk-auth-a:' . tlk_member_look('accent');
    return '<div class="tlk-checkpoint tlk-checkpoint-mode-' . esc_attr($mode) . '" data-tlk-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(TLK_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-tlk-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="tlk-checkpoint-shade"' . ($mode === 'popup' ? ' data-tlk-auth-close' : '') . '></div>'
        . tlk_auth_frame($mode, tlk_auth_panels($state))
        . '</div>';
}

function tlk_auth_page(array $state): void
{
    if (tlk_pretty_enabled()) {
        ob_start('tlk_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(tlk_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php tlk_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(TLK_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(tlk_member_asset('css/auth.css')); ?>">
</head>
<body class="tlk-checkpoint-page">
<?php echo tlk_auth_card('page', $state); ?>
<script src="<?php echo esc_url(tlk_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
