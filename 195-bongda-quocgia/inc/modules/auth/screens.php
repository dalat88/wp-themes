<?php

defined('ABSPATH') || exit;

function bzqg_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bzqg-doorway-' . str_replace(array('bzqg_auth_', '_'), array('', '-'), $name);
    return '<div class="bzqg-doorway-field"><label for="' . esc_attr($id) . '">' . esc_html(bzqg_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bzqg-doorway-eye" type="button" data-bzqg-auth-eye aria-label="' . esc_attr(bzqg_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bzqg_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bzqg-doorway-hint">' . esc_html(bzqg_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bzqg_auth_passwords(string $first, string $second): string
{
    return bzqg_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bzqg_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bzqg_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bzqg_auth_url($view)) . '" data-bzqg-auth-go="' . esc_attr($view) . '">' . esc_html(bzqg_auth_text($label)) . '</a>';
}

function bzqg_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bzqg-doorway-foot">' . esc_html(bzqg_auth_text($text)) . ' ' . bzqg_auth_go($view, $label) . '</p>';
}

function bzqg_auth_other(string $view, string $label): string
{
    return '<p class="bzqg-doorway-or"><span>' . esc_html(bzqg_auth_text('or')) . '</span></p>' . bzqg_auth_go($view, $label, 'bzqg-doorway-ghost');
}

function bzqg_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bzqg_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bzqg-doorway-agree"><input type="checkbox" name="bzqg_auth_agree" value="1" required><span>' . esc_html(bzqg_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bzqg_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bzqg_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bzqg-doorway-form" method="post" action="' . esc_url(bzqg_auth_url($view)) . '"' . ($otp !== '' ? ' data-bzqg-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bzqg_auth_nonce" value="' . esc_attr(wp_create_nonce('bzqg_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bzqg-doorway-btn" type="submit">' . esc_html(bzqg_auth_text($button)) . '</button></form>';
}

function bzqg_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bzqg-doorway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bzqg-doorway-panel" data-bzqg-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bzqg-doorway-title">' . esc_html(bzqg_auth_text($view . '_title')) . '</h1>'
        . '<p class="bzqg-doorway-lead">' . esc_html(bzqg_auth_text($view . '_lead')) . '</p>'
        . '<div data-bzqg-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bzqg_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bzqg_auth_panel('setpass', $state, bzqg_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bzqg_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bzqg_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bzqg-auth-email');
    $login = bzqg_auth_form('login', $state, bzqg_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bzqg_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bzqg-doorway-row"><label class="bzqg-doorway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bzqg_auth_text('remember')) . '</span></label>' . bzqg_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bzqg_auth_other('code', 'code_title')
        . bzqg_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bzqg_auth_form('register', $state, bzqg_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bzqg_auth_passwords('bzqg_auth_pass', 'bzqg_auth_pass2') . bzqg_auth_agree(), 'register_button', 'register')
        : '<p class="bzqg-doorway-alert">' . esc_html(bzqg_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bzqg-doorway-form" data-bzqg-auth-code novalidate>'
        . '<p class="bzqg-doorway-sent">' . esc_html(bzqg_auth_text('otp_to')) . ' <b data-bzqg-auth-to></b></p>'
        . '<input class="bzqg-doorway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bzqg_auth_text('otp_label')) . '">'
        . '<p class="bzqg-doorway-note" data-bzqg-auth-note role="status"></p>'
        . '<button class="bzqg-doorway-btn" type="submit">' . esc_html(bzqg_auth_text('otp_button')) . '</button>'
        . '<p class="bzqg-doorway-row"><button class="bzqg-doorway-text" type="button" data-bzqg-auth-back>' . esc_html(bzqg_auth_text('otp_back')) . '</button>'
        . '<button class="bzqg-doorway-text" type="button" data-bzqg-auth-resend>' . esc_html(bzqg_auth_text('resend')) . '</button></p></form>';
    return bzqg_auth_panel('login', $state, $login)
        . bzqg_auth_panel('register', $state, $register . bzqg_auth_foot('have_account', 'login', 'login_now'))
        . bzqg_auth_panel('code', $state, bzqg_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bzqg_auth_other('login', 'with_password') . bzqg_auth_foot('no_account', 'register', 'register_now'))
        . bzqg_auth_panel('lost', $state, bzqg_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bzqg_auth_foot('remembered', 'login', 'login_now'))
        . bzqg_auth_panel('otp', $state, $code);
}

function bzqg_auth_brand(): string
{
    $brand = bzqg_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bzqg-doorway-brand">' . $brand . '</div>';
}

function bzqg_auth_close(string $mode): string
{
    return '<a class="bzqg-doorway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bzqg-auth-close' : '') . ' aria-label="' . esc_attr(bzqg_auth_text('close')) . '">&times;</a>';
}

function bzqg_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bzqg_auth_text($key);
    }
    $colors = '--bzqg-auth-c:' . bzqg_member_look('brand') . ';--bzqg-auth-h:' . bzqg_member_look('header') . ';--bzqg-auth-a:' . bzqg_member_look('accent');
    return '<div class="bzqg-doorway bzqg-doorway-mode-' . esc_attr($mode) . '" data-bzqg-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BZQG_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bzqg-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bzqg-doorway-shade"' . ($mode === 'popup' ? ' data-bzqg-auth-close' : '') . '></div>'
        . bzqg_auth_frame($mode, bzqg_auth_panels($state))
        . '</div>';
}

function bzqg_auth_page(array $state): void
{
    if (bzqg_pretty_enabled()) {
        ob_start('bzqg_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bzqg_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bzqg_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BZQG_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bzqg_member_asset('css/auth.css')); ?>">
</head>
<body class="bzqg-doorway-page">
<?php echo bzqg_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bzqg_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
