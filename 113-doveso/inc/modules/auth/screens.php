<?php

defined('ABSPATH') || exit;

function dvs_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'dvs-lockbox-' . str_replace(array('dvs_auth_', '_'), array('', '-'), $name);
    return '<div class="dvs-lockbox-field"><label for="' . esc_attr($id) . '">' . esc_html(dvs_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="dvs-lockbox-eye" type="button" data-dvs-auth-eye aria-label="' . esc_attr(dvs_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(dvs_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="dvs-lockbox-hint">' . esc_html(dvs_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function dvs_auth_passwords(string $first, string $second): string
{
    return dvs_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . dvs_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function dvs_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(dvs_auth_url($view)) . '" data-dvs-auth-go="' . esc_attr($view) . '">' . esc_html(dvs_auth_text($label)) . '</a>';
}

function dvs_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="dvs-lockbox-foot">' . esc_html(dvs_auth_text($text)) . ' ' . dvs_auth_go($view, $label) . '</p>';
}

function dvs_auth_other(string $view, string $label): string
{
    return '<p class="dvs-lockbox-or"><span>' . esc_html(dvs_auth_text('or')) . '</span></p>' . dvs_auth_go($view, $label, 'dvs-lockbox-ghost');
}

function dvs_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(dvs_auth_text($label)) . '</a>';
        }
    }
    return '<label class="dvs-lockbox-agree"><input type="checkbox" name="dvs_auth_agree" value="1" required><span>' . esc_html(dvs_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(dvs_auth_text('and')) . ' ', $links) . '</span></label>';
}

function dvs_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="dvs-lockbox-form" method="post" action="' . esc_url(dvs_auth_url($view)) . '"' . ($otp !== '' ? ' data-dvs-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="dvs_auth_nonce" value="' . esc_attr(wp_create_nonce('dvs_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="dvs-lockbox-btn" type="submit">' . esc_html(dvs_auth_text($button)) . '</button></form>';
}

function dvs_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="dvs-lockbox-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="dvs-lockbox-panel" data-dvs-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="dvs-lockbox-title">' . esc_html(dvs_auth_text($view . '_title')) . '</h1>'
        . '<p class="dvs-lockbox-lead">' . esc_html(dvs_auth_text($view . '_lead')) . '</p>'
        . '<div data-dvs-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function dvs_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return dvs_auth_panel('setpass', $state, dvs_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . dvs_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => dvs_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-dvs-auth-email');
    $login = dvs_auth_form('login', $state, dvs_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . dvs_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="dvs-lockbox-row"><label class="dvs-lockbox-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(dvs_auth_text('remember')) . '</span></label>' . dvs_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . dvs_auth_other('code', 'code_title')
        . dvs_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? dvs_auth_form('register', $state, dvs_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . dvs_auth_passwords('dvs_auth_pass', 'dvs_auth_pass2') . dvs_auth_agree(), 'register_button', 'register')
        : '<p class="dvs-lockbox-alert">' . esc_html(dvs_auth_text('registration_closed')) . '</p>';
    $code = '<form class="dvs-lockbox-form" data-dvs-auth-code novalidate>'
        . '<p class="dvs-lockbox-sent">' . esc_html(dvs_auth_text('otp_to')) . ' <b data-dvs-auth-to></b></p>'
        . '<input class="dvs-lockbox-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(dvs_auth_text('otp_label')) . '">'
        . '<p class="dvs-lockbox-note" data-dvs-auth-note role="status"></p>'
        . '<button class="dvs-lockbox-btn" type="submit">' . esc_html(dvs_auth_text('otp_button')) . '</button>'
        . '<p class="dvs-lockbox-row"><button class="dvs-lockbox-text" type="button" data-dvs-auth-back>' . esc_html(dvs_auth_text('otp_back')) . '</button>'
        . '<button class="dvs-lockbox-text" type="button" data-dvs-auth-resend>' . esc_html(dvs_auth_text('resend')) . '</button></p></form>';
    return dvs_auth_panel('login', $state, $login)
        . dvs_auth_panel('register', $state, $register . dvs_auth_foot('have_account', 'login', 'login_now'))
        . dvs_auth_panel('code', $state, dvs_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . dvs_auth_other('login', 'with_password') . dvs_auth_foot('no_account', 'register', 'register_now'))
        . dvs_auth_panel('lost', $state, dvs_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . dvs_auth_foot('remembered', 'login', 'login_now'))
        . dvs_auth_panel('otp', $state, $code);
}

function dvs_auth_brand(): string
{
    $brand = dvs_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="dvs-lockbox-brand">' . $brand . '</div>';
}

function dvs_auth_close(string $mode): string
{
    return '<a class="dvs-lockbox-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-dvs-auth-close' : '') . ' aria-label="' . esc_attr(dvs_auth_text('close')) . '">&times;</a>';
}

function dvs_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = dvs_auth_text($key);
    }
    $colors = '--dvs-auth-c:' . dvs_member_look('brand') . ';--dvs-auth-h:' . dvs_member_look('header') . ';--dvs-auth-a:' . dvs_member_look('accent');
    return '<div class="dvs-lockbox dvs-lockbox-mode-' . esc_attr($mode) . '" data-dvs-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(DVS_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-dvs-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="dvs-lockbox-shade"' . ($mode === 'popup' ? ' data-dvs-auth-close' : '') . '></div>'
        . dvs_auth_frame($mode, dvs_auth_panels($state))
        . '</div>';
}

function dvs_auth_page(array $state): void
{
    if (dvs_pretty_enabled()) {
        ob_start('dvs_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(dvs_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php dvs_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(DVS_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(dvs_member_asset('css/auth.css')); ?>">
</head>
<body class="dvs-lockbox-page">
<?php echo dvs_auth_card('page', $state); ?>
<script src="<?php echo esc_url(dvs_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
