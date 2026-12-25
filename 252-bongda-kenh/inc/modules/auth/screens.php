<?php

defined('ABSPATH') || exit;

function bzke_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bzke-access-' . str_replace(array('bzke_auth_', '_'), array('', '-'), $name);
    return '<div class="bzke-access-field"><label for="' . esc_attr($id) . '">' . esc_html(bzke_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bzke-access-eye" type="button" data-bzke-auth-eye aria-label="' . esc_attr(bzke_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bzke_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bzke-access-hint">' . esc_html(bzke_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bzke_auth_passwords(string $first, string $second): string
{
    return bzke_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bzke_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bzke_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bzke_auth_url($view)) . '" data-bzke-auth-go="' . esc_attr($view) . '">' . esc_html(bzke_auth_text($label)) . '</a>';
}

function bzke_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bzke-access-foot">' . esc_html(bzke_auth_text($text)) . ' ' . bzke_auth_go($view, $label) . '</p>';
}

function bzke_auth_other(string $view, string $label): string
{
    return '<p class="bzke-access-or"><span>' . esc_html(bzke_auth_text('or')) . '</span></p>' . bzke_auth_go($view, $label, 'bzke-access-ghost');
}

function bzke_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bzke_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bzke-access-agree"><input type="checkbox" name="bzke_auth_agree" value="1" required><span>' . esc_html(bzke_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bzke_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bzke_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bzke-access-form" method="post" action="' . esc_url(bzke_auth_url($view)) . '"' . ($otp !== '' ? ' data-bzke-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bzke_auth_nonce" value="' . esc_attr(wp_create_nonce('bzke_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bzke-access-btn" type="submit">' . esc_html(bzke_auth_text($button)) . '</button></form>';
}

function bzke_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bzke-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bzke-access-panel" data-bzke-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bzke-access-title">' . esc_html(bzke_auth_text($view . '_title')) . '</h1>'
        . '<p class="bzke-access-lead">' . esc_html(bzke_auth_text($view . '_lead')) . '</p>'
        . '<div data-bzke-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bzke_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bzke_auth_panel('setpass', $state, bzke_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bzke_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bzke_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bzke-auth-email');
    $login = bzke_auth_form('login', $state, bzke_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bzke_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bzke-access-row"><label class="bzke-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bzke_auth_text('remember')) . '</span></label>' . bzke_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bzke_auth_other('code', 'code_title')
        . bzke_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bzke_auth_form('register', $state, bzke_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bzke_auth_passwords('bzke_auth_pass', 'bzke_auth_pass2') . bzke_auth_agree(), 'register_button', 'register')
        : '<p class="bzke-access-alert">' . esc_html(bzke_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bzke-access-form" data-bzke-auth-code novalidate>'
        . '<p class="bzke-access-sent">' . esc_html(bzke_auth_text('otp_to')) . ' <b data-bzke-auth-to></b></p>'
        . '<input class="bzke-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bzke_auth_text('otp_label')) . '">'
        . '<p class="bzke-access-note" data-bzke-auth-note role="status"></p>'
        . '<button class="bzke-access-btn" type="submit">' . esc_html(bzke_auth_text('otp_button')) . '</button>'
        . '<p class="bzke-access-row"><button class="bzke-access-text" type="button" data-bzke-auth-back>' . esc_html(bzke_auth_text('otp_back')) . '</button>'
        . '<button class="bzke-access-text" type="button" data-bzke-auth-resend>' . esc_html(bzke_auth_text('resend')) . '</button></p></form>';
    return bzke_auth_panel('login', $state, $login)
        . bzke_auth_panel('register', $state, $register . bzke_auth_foot('have_account', 'login', 'login_now'))
        . bzke_auth_panel('code', $state, bzke_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bzke_auth_other('login', 'with_password') . bzke_auth_foot('no_account', 'register', 'register_now'))
        . bzke_auth_panel('lost', $state, bzke_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bzke_auth_foot('remembered', 'login', 'login_now'))
        . bzke_auth_panel('otp', $state, $code);
}

function bzke_auth_brand(): string
{
    $brand = bzke_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bzke-access-brand">' . $brand . '</div>';
}

function bzke_auth_close(string $mode): string
{
    return '<a class="bzke-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bzke-auth-close' : '') . ' aria-label="' . esc_attr(bzke_auth_text('close')) . '">&times;</a>';
}

function bzke_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bzke_auth_text($key);
    }
    $colors = '--bzke-auth-c:' . bzke_member_look('brand') . ';--bzke-auth-h:' . bzke_member_look('header') . ';--bzke-auth-a:' . bzke_member_look('accent');
    return '<div class="bzke-access bzke-access-mode-' . esc_attr($mode) . '" data-bzke-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BZKE_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bzke-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bzke-access-shade"' . ($mode === 'popup' ? ' data-bzke-auth-close' : '') . '></div>'
        . bzke_auth_frame($mode, bzke_auth_panels($state))
        . '</div>';
}

function bzke_auth_page(array $state): void
{
    if (bzke_pretty_enabled()) {
        ob_start('bzke_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bzke_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bzke_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BZKE_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bzke_member_asset('css/auth.css')); ?>">
</head>
<body class="bzke-access-page">
<?php echo bzke_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bzke_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
