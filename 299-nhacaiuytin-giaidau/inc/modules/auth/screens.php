<?php

defined('ABSPATH') || exit;

function utgd_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'utgd-idcheck-' . str_replace(array('utgd_auth_', '_'), array('', '-'), $name);
    return '<div class="utgd-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(utgd_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="utgd-idcheck-eye" type="button" data-utgd-auth-eye aria-label="' . esc_attr(utgd_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(utgd_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="utgd-idcheck-hint">' . esc_html(utgd_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function utgd_auth_passwords(string $first, string $second): string
{
    return utgd_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . utgd_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function utgd_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(utgd_auth_url($view)) . '" data-utgd-auth-go="' . esc_attr($view) . '">' . esc_html(utgd_auth_text($label)) . '</a>';
}

function utgd_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="utgd-idcheck-foot">' . esc_html(utgd_auth_text($text)) . ' ' . utgd_auth_go($view, $label) . '</p>';
}

function utgd_auth_other(string $view, string $label): string
{
    return '<p class="utgd-idcheck-or"><span>' . esc_html(utgd_auth_text('or')) . '</span></p>' . utgd_auth_go($view, $label, 'utgd-idcheck-ghost');
}

function utgd_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(utgd_auth_text($label)) . '</a>';
        }
    }
    return '<label class="utgd-idcheck-agree"><input type="checkbox" name="utgd_auth_agree" value="1" required><span>' . esc_html(utgd_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(utgd_auth_text('and')) . ' ', $links) . '</span></label>';
}

function utgd_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="utgd-idcheck-form" method="post" action="' . esc_url(utgd_auth_url($view)) . '"' . ($otp !== '' ? ' data-utgd-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="utgd_auth_nonce" value="' . esc_attr(wp_create_nonce('utgd_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="utgd-idcheck-btn" type="submit">' . esc_html(utgd_auth_text($button)) . '</button></form>';
}

function utgd_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="utgd-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="utgd-idcheck-panel" data-utgd-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="utgd-idcheck-title">' . esc_html(utgd_auth_text($view . '_title')) . '</h1>'
        . '<p class="utgd-idcheck-lead">' . esc_html(utgd_auth_text($view . '_lead')) . '</p>'
        . '<div data-utgd-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function utgd_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return utgd_auth_panel('setpass', $state, utgd_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . utgd_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => utgd_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-utgd-auth-email');
    $login = utgd_auth_form('login', $state, utgd_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . utgd_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="utgd-idcheck-row"><label class="utgd-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(utgd_auth_text('remember')) . '</span></label>' . utgd_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . utgd_auth_other('code', 'code_title')
        . utgd_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? utgd_auth_form('register', $state, utgd_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . utgd_auth_passwords('utgd_auth_pass', 'utgd_auth_pass2') . utgd_auth_agree(), 'register_button', 'register')
        : '<p class="utgd-idcheck-alert">' . esc_html(utgd_auth_text('registration_closed')) . '</p>';
    $code = '<form class="utgd-idcheck-form" data-utgd-auth-code novalidate>'
        . '<p class="utgd-idcheck-sent">' . esc_html(utgd_auth_text('otp_to')) . ' <b data-utgd-auth-to></b></p>'
        . '<input class="utgd-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(utgd_auth_text('otp_label')) . '">'
        . '<p class="utgd-idcheck-note" data-utgd-auth-note role="status"></p>'
        . '<button class="utgd-idcheck-btn" type="submit">' . esc_html(utgd_auth_text('otp_button')) . '</button>'
        . '<p class="utgd-idcheck-row"><button class="utgd-idcheck-text" type="button" data-utgd-auth-back>' . esc_html(utgd_auth_text('otp_back')) . '</button>'
        . '<button class="utgd-idcheck-text" type="button" data-utgd-auth-resend>' . esc_html(utgd_auth_text('resend')) . '</button></p></form>';
    return utgd_auth_panel('login', $state, $login)
        . utgd_auth_panel('register', $state, $register . utgd_auth_foot('have_account', 'login', 'login_now'))
        . utgd_auth_panel('code', $state, utgd_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . utgd_auth_other('login', 'with_password') . utgd_auth_foot('no_account', 'register', 'register_now'))
        . utgd_auth_panel('lost', $state, utgd_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . utgd_auth_foot('remembered', 'login', 'login_now'))
        . utgd_auth_panel('otp', $state, $code);
}

function utgd_auth_brand(): string
{
    $brand = utgd_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="utgd-idcheck-brand">' . $brand . '</div>';
}

function utgd_auth_close(string $mode): string
{
    return '<a class="utgd-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-utgd-auth-close' : '') . ' aria-label="' . esc_attr(utgd_auth_text('close')) . '">&times;</a>';
}

function utgd_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = utgd_auth_text($key);
    }
    $colors = '--utgd-auth-c:' . utgd_member_look('brand') . ';--utgd-auth-h:' . utgd_member_look('header') . ';--utgd-auth-a:' . utgd_member_look('accent');
    return '<div class="utgd-idcheck utgd-idcheck-mode-' . esc_attr($mode) . '" data-utgd-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(UTGD_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-utgd-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="utgd-idcheck-shade"' . ($mode === 'popup' ? ' data-utgd-auth-close' : '') . '></div>'
        . utgd_auth_frame($mode, utgd_auth_panels($state))
        . '</div>';
}

function utgd_auth_page(array $state): void
{
    if (utgd_pretty_enabled()) {
        ob_start('utgd_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(utgd_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php utgd_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(UTGD_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(utgd_member_asset('css/auth.css')); ?>">
</head>
<body class="utgd-idcheck-page">
<?php echo utgd_auth_card('page', $state); ?>
<script src="<?php echo esc_url(utgd_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
