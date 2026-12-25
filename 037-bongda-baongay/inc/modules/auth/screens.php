<?php

defined('ABSPATH') || exit;

function bzba_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bzba-idcheck-' . str_replace(array('bzba_auth_', '_'), array('', '-'), $name);
    return '<div class="bzba-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(bzba_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bzba-idcheck-eye" type="button" data-bzba-auth-eye aria-label="' . esc_attr(bzba_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bzba_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bzba-idcheck-hint">' . esc_html(bzba_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bzba_auth_passwords(string $first, string $second): string
{
    return bzba_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bzba_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bzba_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bzba_auth_url($view)) . '" data-bzba-auth-go="' . esc_attr($view) . '">' . esc_html(bzba_auth_text($label)) . '</a>';
}

function bzba_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bzba-idcheck-foot">' . esc_html(bzba_auth_text($text)) . ' ' . bzba_auth_go($view, $label) . '</p>';
}

function bzba_auth_other(string $view, string $label): string
{
    return '<p class="bzba-idcheck-or"><span>' . esc_html(bzba_auth_text('or')) . '</span></p>' . bzba_auth_go($view, $label, 'bzba-idcheck-ghost');
}

function bzba_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bzba_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bzba-idcheck-agree"><input type="checkbox" name="bzba_auth_agree" value="1" required><span>' . esc_html(bzba_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bzba_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bzba_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bzba-idcheck-form" method="post" action="' . esc_url(bzba_auth_url($view)) . '"' . ($otp !== '' ? ' data-bzba-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bzba_auth_nonce" value="' . esc_attr(wp_create_nonce('bzba_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bzba-idcheck-btn" type="submit">' . esc_html(bzba_auth_text($button)) . '</button></form>';
}

function bzba_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bzba-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bzba-idcheck-panel" data-bzba-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bzba-idcheck-title">' . esc_html(bzba_auth_text($view . '_title')) . '</h1>'
        . '<p class="bzba-idcheck-lead">' . esc_html(bzba_auth_text($view . '_lead')) . '</p>'
        . '<div data-bzba-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bzba_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bzba_auth_panel('setpass', $state, bzba_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bzba_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bzba_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bzba-auth-email');
    $login = bzba_auth_form('login', $state, bzba_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bzba_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bzba-idcheck-row"><label class="bzba-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bzba_auth_text('remember')) . '</span></label>' . bzba_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bzba_auth_other('code', 'code_title')
        . bzba_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bzba_auth_form('register', $state, bzba_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bzba_auth_passwords('bzba_auth_pass', 'bzba_auth_pass2') . bzba_auth_agree(), 'register_button', 'register')
        : '<p class="bzba-idcheck-alert">' . esc_html(bzba_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bzba-idcheck-form" data-bzba-auth-code novalidate>'
        . '<p class="bzba-idcheck-sent">' . esc_html(bzba_auth_text('otp_to')) . ' <b data-bzba-auth-to></b></p>'
        . '<input class="bzba-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bzba_auth_text('otp_label')) . '">'
        . '<p class="bzba-idcheck-note" data-bzba-auth-note role="status"></p>'
        . '<button class="bzba-idcheck-btn" type="submit">' . esc_html(bzba_auth_text('otp_button')) . '</button>'
        . '<p class="bzba-idcheck-row"><button class="bzba-idcheck-text" type="button" data-bzba-auth-back>' . esc_html(bzba_auth_text('otp_back')) . '</button>'
        . '<button class="bzba-idcheck-text" type="button" data-bzba-auth-resend>' . esc_html(bzba_auth_text('resend')) . '</button></p></form>';
    return bzba_auth_panel('login', $state, $login)
        . bzba_auth_panel('register', $state, $register . bzba_auth_foot('have_account', 'login', 'login_now'))
        . bzba_auth_panel('code', $state, bzba_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bzba_auth_other('login', 'with_password') . bzba_auth_foot('no_account', 'register', 'register_now'))
        . bzba_auth_panel('lost', $state, bzba_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bzba_auth_foot('remembered', 'login', 'login_now'))
        . bzba_auth_panel('otp', $state, $code);
}

function bzba_auth_brand(): string
{
    $brand = bzba_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bzba-idcheck-brand">' . $brand . '</div>';
}

function bzba_auth_close(string $mode): string
{
    return '<a class="bzba-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bzba-auth-close' : '') . ' aria-label="' . esc_attr(bzba_auth_text('close')) . '">&times;</a>';
}

function bzba_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bzba_auth_text($key);
    }
    $colors = '--bzba-auth-c:' . bzba_member_look('brand') . ';--bzba-auth-h:' . bzba_member_look('header') . ';--bzba-auth-a:' . bzba_member_look('accent');
    return '<div class="bzba-idcheck bzba-idcheck-mode-' . esc_attr($mode) . '" data-bzba-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BZBA_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bzba-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bzba-idcheck-shade"' . ($mode === 'popup' ? ' data-bzba-auth-close' : '') . '></div>'
        . bzba_auth_frame($mode, bzba_auth_panels($state))
        . '</div>';
}

function bzba_auth_page(array $state): void
{
    if (bzba_pretty_enabled()) {
        ob_start('bzba_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bzba_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bzba_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BZBA_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bzba_member_asset('css/auth.css')); ?>">
</head>
<body class="bzba-idcheck-page">
<?php echo bzba_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bzba_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
