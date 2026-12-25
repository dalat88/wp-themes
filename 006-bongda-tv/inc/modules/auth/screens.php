<?php

defined('ABSPATH') || exit;

function bdtv_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bdtv-gateway-' . str_replace(array('bdtv_auth_', '_'), array('', '-'), $name);
    return '<div class="bdtv-gateway-field"><label for="' . esc_attr($id) . '">' . esc_html(bdtv_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bdtv-gateway-eye" type="button" data-bdtv-auth-eye aria-label="' . esc_attr(bdtv_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bdtv_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bdtv-gateway-hint">' . esc_html(bdtv_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bdtv_auth_passwords(string $first, string $second): string
{
    return bdtv_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bdtv_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bdtv_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bdtv_auth_url($view)) . '" data-bdtv-auth-go="' . esc_attr($view) . '">' . esc_html(bdtv_auth_text($label)) . '</a>';
}

function bdtv_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bdtv-gateway-foot">' . esc_html(bdtv_auth_text($text)) . ' ' . bdtv_auth_go($view, $label) . '</p>';
}

function bdtv_auth_other(string $view, string $label): string
{
    return '<p class="bdtv-gateway-or"><span>' . esc_html(bdtv_auth_text('or')) . '</span></p>' . bdtv_auth_go($view, $label, 'bdtv-gateway-ghost');
}

function bdtv_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bdtv_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bdtv-gateway-agree"><input type="checkbox" name="bdtv_auth_agree" value="1" required><span>' . esc_html(bdtv_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bdtv_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bdtv_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bdtv-gateway-form" method="post" action="' . esc_url(bdtv_auth_url($view)) . '"' . ($otp !== '' ? ' data-bdtv-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bdtv_auth_nonce" value="' . esc_attr(wp_create_nonce('bdtv_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bdtv-gateway-btn" type="submit">' . esc_html(bdtv_auth_text($button)) . '</button></form>';
}

function bdtv_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bdtv-gateway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bdtv-gateway-panel" data-bdtv-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bdtv-gateway-title">' . esc_html(bdtv_auth_text($view . '_title')) . '</h1>'
        . '<p class="bdtv-gateway-lead">' . esc_html(bdtv_auth_text($view . '_lead')) . '</p>'
        . '<div data-bdtv-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bdtv_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bdtv_auth_panel('setpass', $state, bdtv_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bdtv_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bdtv_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bdtv-auth-email');
    $login = bdtv_auth_form('login', $state, bdtv_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bdtv_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bdtv-gateway-row"><label class="bdtv-gateway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bdtv_auth_text('remember')) . '</span></label>' . bdtv_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bdtv_auth_other('code', 'code_title')
        . bdtv_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bdtv_auth_form('register', $state, bdtv_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bdtv_auth_passwords('bdtv_auth_pass', 'bdtv_auth_pass2') . bdtv_auth_agree(), 'register_button', 'register')
        : '<p class="bdtv-gateway-alert">' . esc_html(bdtv_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bdtv-gateway-form" data-bdtv-auth-code novalidate>'
        . '<p class="bdtv-gateway-sent">' . esc_html(bdtv_auth_text('otp_to')) . ' <b data-bdtv-auth-to></b></p>'
        . '<input class="bdtv-gateway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bdtv_auth_text('otp_label')) . '">'
        . '<p class="bdtv-gateway-note" data-bdtv-auth-note role="status"></p>'
        . '<button class="bdtv-gateway-btn" type="submit">' . esc_html(bdtv_auth_text('otp_button')) . '</button>'
        . '<p class="bdtv-gateway-row"><button class="bdtv-gateway-text" type="button" data-bdtv-auth-back>' . esc_html(bdtv_auth_text('otp_back')) . '</button>'
        . '<button class="bdtv-gateway-text" type="button" data-bdtv-auth-resend>' . esc_html(bdtv_auth_text('resend')) . '</button></p></form>';
    return bdtv_auth_panel('login', $state, $login)
        . bdtv_auth_panel('register', $state, $register . bdtv_auth_foot('have_account', 'login', 'login_now'))
        . bdtv_auth_panel('code', $state, bdtv_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bdtv_auth_other('login', 'with_password') . bdtv_auth_foot('no_account', 'register', 'register_now'))
        . bdtv_auth_panel('lost', $state, bdtv_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bdtv_auth_foot('remembered', 'login', 'login_now'))
        . bdtv_auth_panel('otp', $state, $code);
}

function bdtv_auth_brand(): string
{
    $brand = bdtv_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bdtv-gateway-brand">' . $brand . '</div>';
}

function bdtv_auth_close(string $mode): string
{
    return '<a class="bdtv-gateway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bdtv-auth-close' : '') . ' aria-label="' . esc_attr(bdtv_auth_text('close')) . '">&times;</a>';
}

function bdtv_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bdtv_auth_text($key);
    }
    $colors = '--bdtv-auth-c:' . bdtv_member_look('brand') . ';--bdtv-auth-h:' . bdtv_member_look('header') . ';--bdtv-auth-a:' . bdtv_member_look('accent');
    return '<div class="bdtv-gateway bdtv-gateway-mode-' . esc_attr($mode) . '" data-bdtv-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BDTV_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bdtv-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bdtv-gateway-shade"' . ($mode === 'popup' ? ' data-bdtv-auth-close' : '') . '></div>'
        . bdtv_auth_frame($mode, bdtv_auth_panels($state))
        . '</div>';
}

function bdtv_auth_page(array $state): void
{
    if (bdtv_pretty_enabled()) {
        ob_start('bdtv_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bdtv_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bdtv_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BDTV_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bdtv_member_asset('css/auth.css')); ?>">
</head>
<body class="bdtv-gateway-page">
<?php echo bdtv_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bdtv_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
