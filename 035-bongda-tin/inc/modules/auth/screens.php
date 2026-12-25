<?php

defined('ABSPATH') || exit;

function bdtn_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bdtn-portal-' . str_replace(array('bdtn_auth_', '_'), array('', '-'), $name);
    return '<div class="bdtn-portal-field"><label for="' . esc_attr($id) . '">' . esc_html(bdtn_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bdtn-portal-eye" type="button" data-bdtn-auth-eye aria-label="' . esc_attr(bdtn_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bdtn_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bdtn-portal-hint">' . esc_html(bdtn_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bdtn_auth_passwords(string $first, string $second): string
{
    return bdtn_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bdtn_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bdtn_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bdtn_auth_url($view)) . '" data-bdtn-auth-go="' . esc_attr($view) . '">' . esc_html(bdtn_auth_text($label)) . '</a>';
}

function bdtn_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bdtn-portal-foot">' . esc_html(bdtn_auth_text($text)) . ' ' . bdtn_auth_go($view, $label) . '</p>';
}

function bdtn_auth_other(string $view, string $label): string
{
    return '<p class="bdtn-portal-or"><span>' . esc_html(bdtn_auth_text('or')) . '</span></p>' . bdtn_auth_go($view, $label, 'bdtn-portal-ghost');
}

function bdtn_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bdtn_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bdtn-portal-agree"><input type="checkbox" name="bdtn_auth_agree" value="1" required><span>' . esc_html(bdtn_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bdtn_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bdtn_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bdtn-portal-form" method="post" action="' . esc_url(bdtn_auth_url($view)) . '"' . ($otp !== '' ? ' data-bdtn-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bdtn_auth_nonce" value="' . esc_attr(wp_create_nonce('bdtn_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bdtn-portal-btn" type="submit">' . esc_html(bdtn_auth_text($button)) . '</button></form>';
}

function bdtn_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bdtn-portal-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bdtn-portal-panel" data-bdtn-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bdtn-portal-title">' . esc_html(bdtn_auth_text($view . '_title')) . '</h1>'
        . '<p class="bdtn-portal-lead">' . esc_html(bdtn_auth_text($view . '_lead')) . '</p>'
        . '<div data-bdtn-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bdtn_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bdtn_auth_panel('setpass', $state, bdtn_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bdtn_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bdtn_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bdtn-auth-email');
    $login = bdtn_auth_form('login', $state, bdtn_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bdtn_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bdtn-portal-row"><label class="bdtn-portal-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bdtn_auth_text('remember')) . '</span></label>' . bdtn_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bdtn_auth_other('code', 'code_title')
        . bdtn_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bdtn_auth_form('register', $state, bdtn_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bdtn_auth_passwords('bdtn_auth_pass', 'bdtn_auth_pass2') . bdtn_auth_agree(), 'register_button', 'register')
        : '<p class="bdtn-portal-alert">' . esc_html(bdtn_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bdtn-portal-form" data-bdtn-auth-code novalidate>'
        . '<p class="bdtn-portal-sent">' . esc_html(bdtn_auth_text('otp_to')) . ' <b data-bdtn-auth-to></b></p>'
        . '<input class="bdtn-portal-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bdtn_auth_text('otp_label')) . '">'
        . '<p class="bdtn-portal-note" data-bdtn-auth-note role="status"></p>'
        . '<button class="bdtn-portal-btn" type="submit">' . esc_html(bdtn_auth_text('otp_button')) . '</button>'
        . '<p class="bdtn-portal-row"><button class="bdtn-portal-text" type="button" data-bdtn-auth-back>' . esc_html(bdtn_auth_text('otp_back')) . '</button>'
        . '<button class="bdtn-portal-text" type="button" data-bdtn-auth-resend>' . esc_html(bdtn_auth_text('resend')) . '</button></p></form>';
    return bdtn_auth_panel('login', $state, $login)
        . bdtn_auth_panel('register', $state, $register . bdtn_auth_foot('have_account', 'login', 'login_now'))
        . bdtn_auth_panel('code', $state, bdtn_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bdtn_auth_other('login', 'with_password') . bdtn_auth_foot('no_account', 'register', 'register_now'))
        . bdtn_auth_panel('lost', $state, bdtn_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bdtn_auth_foot('remembered', 'login', 'login_now'))
        . bdtn_auth_panel('otp', $state, $code);
}

function bdtn_auth_brand(): string
{
    $brand = bdtn_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bdtn-portal-brand">' . $brand . '</div>';
}

function bdtn_auth_close(string $mode): string
{
    return '<a class="bdtn-portal-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bdtn-auth-close' : '') . ' aria-label="' . esc_attr(bdtn_auth_text('close')) . '">&times;</a>';
}

function bdtn_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bdtn_auth_text($key);
    }
    $colors = '--bdtn-auth-c:' . bdtn_member_look('brand') . ';--bdtn-auth-h:' . bdtn_member_look('header') . ';--bdtn-auth-a:' . bdtn_member_look('accent');
    return '<div class="bdtn-portal bdtn-portal-mode-' . esc_attr($mode) . '" data-bdtn-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BDTN_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bdtn-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bdtn-portal-shade"' . ($mode === 'popup' ? ' data-bdtn-auth-close' : '') . '></div>'
        . bdtn_auth_frame($mode, bdtn_auth_panels($state))
        . '</div>';
}

function bdtn_auth_page(array $state): void
{
    if (bdtn_pretty_enabled()) {
        ob_start('bdtn_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bdtn_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bdtn_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BDTN_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bdtn_member_asset('css/auth.css')); ?>">
</head>
<body class="bdtn-portal-page">
<?php echo bdtn_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bdtn_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
