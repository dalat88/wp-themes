<?php

defined('ABSPATH') || exit;

function mcn_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'mcn-passport-' . str_replace(array('mcn_auth_', '_'), array('', '-'), $name);
    return '<div class="mcn-passport-field"><label for="' . esc_attr($id) . '">' . esc_html(mcn_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="mcn-passport-eye" type="button" data-mcn-auth-eye aria-label="' . esc_attr(mcn_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(mcn_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="mcn-passport-hint">' . esc_html(mcn_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function mcn_auth_passwords(string $first, string $second): string
{
    return mcn_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . mcn_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function mcn_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(mcn_auth_url($view)) . '" data-mcn-auth-go="' . esc_attr($view) . '">' . esc_html(mcn_auth_text($label)) . '</a>';
}

function mcn_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="mcn-passport-foot">' . esc_html(mcn_auth_text($text)) . ' ' . mcn_auth_go($view, $label) . '</p>';
}

function mcn_auth_other(string $view, string $label): string
{
    return '<p class="mcn-passport-or"><span>' . esc_html(mcn_auth_text('or')) . '</span></p>' . mcn_auth_go($view, $label, 'mcn-passport-ghost');
}

function mcn_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(mcn_auth_text($label)) . '</a>';
        }
    }
    return '<label class="mcn-passport-agree"><input type="checkbox" name="mcn_auth_agree" value="1" required><span>' . esc_html(mcn_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(mcn_auth_text('and')) . ' ', $links) . '</span></label>';
}

function mcn_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="mcn-passport-form" method="post" action="' . esc_url(mcn_auth_url($view)) . '"' . ($otp !== '' ? ' data-mcn-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="mcn_auth_nonce" value="' . esc_attr(wp_create_nonce('mcn_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="mcn-passport-btn" type="submit">' . esc_html(mcn_auth_text($button)) . '</button></form>';
}

function mcn_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="mcn-passport-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="mcn-passport-panel" data-mcn-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="mcn-passport-title">' . esc_html(mcn_auth_text($view . '_title')) . '</h1>'
        . '<p class="mcn-passport-lead">' . esc_html(mcn_auth_text($view . '_lead')) . '</p>'
        . '<div data-mcn-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function mcn_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return mcn_auth_panel('setpass', $state, mcn_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . mcn_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => mcn_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-mcn-auth-email');
    $login = mcn_auth_form('login', $state, mcn_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . mcn_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="mcn-passport-row"><label class="mcn-passport-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(mcn_auth_text('remember')) . '</span></label>' . mcn_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . mcn_auth_other('code', 'code_title')
        . mcn_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? mcn_auth_form('register', $state, mcn_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . mcn_auth_passwords('mcn_auth_pass', 'mcn_auth_pass2') . mcn_auth_agree(), 'register_button', 'register')
        : '<p class="mcn-passport-alert">' . esc_html(mcn_auth_text('registration_closed')) . '</p>';
    $code = '<form class="mcn-passport-form" data-mcn-auth-code novalidate>'
        . '<p class="mcn-passport-sent">' . esc_html(mcn_auth_text('otp_to')) . ' <b data-mcn-auth-to></b></p>'
        . '<input class="mcn-passport-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(mcn_auth_text('otp_label')) . '">'
        . '<p class="mcn-passport-note" data-mcn-auth-note role="status"></p>'
        . '<button class="mcn-passport-btn" type="submit">' . esc_html(mcn_auth_text('otp_button')) . '</button>'
        . '<p class="mcn-passport-row"><button class="mcn-passport-text" type="button" data-mcn-auth-back>' . esc_html(mcn_auth_text('otp_back')) . '</button>'
        . '<button class="mcn-passport-text" type="button" data-mcn-auth-resend>' . esc_html(mcn_auth_text('resend')) . '</button></p></form>';
    return mcn_auth_panel('login', $state, $login)
        . mcn_auth_panel('register', $state, $register . mcn_auth_foot('have_account', 'login', 'login_now'))
        . mcn_auth_panel('code', $state, mcn_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . mcn_auth_other('login', 'with_password') . mcn_auth_foot('no_account', 'register', 'register_now'))
        . mcn_auth_panel('lost', $state, mcn_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . mcn_auth_foot('remembered', 'login', 'login_now'))
        . mcn_auth_panel('otp', $state, $code);
}

function mcn_auth_brand(): string
{
    $brand = mcn_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="mcn-passport-brand">' . $brand . '</div>';
}

function mcn_auth_close(string $mode): string
{
    return '<a class="mcn-passport-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-mcn-auth-close' : '') . ' aria-label="' . esc_attr(mcn_auth_text('close')) . '">&times;</a>';
}

function mcn_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = mcn_auth_text($key);
    }
    $colors = '--mcn-auth-c:' . mcn_member_look('brand') . ';--mcn-auth-h:' . mcn_member_look('header') . ';--mcn-auth-a:' . mcn_member_look('accent');
    return '<div class="mcn-passport mcn-passport-mode-' . esc_attr($mode) . '" data-mcn-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(MCN_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-mcn-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="mcn-passport-shade"' . ($mode === 'popup' ? ' data-mcn-auth-close' : '') . '></div>'
        . mcn_auth_frame($mode, mcn_auth_panels($state))
        . '</div>';
}

function mcn_auth_page(array $state): void
{
    if (mcn_pretty_enabled()) {
        ob_start('mcn_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(mcn_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php mcn_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(MCN_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(mcn_member_asset('css/auth.css')); ?>">
</head>
<body class="mcn-passport-page">
<?php echo mcn_auth_card('page', $state); ?>
<script src="<?php echo esc_url(mcn_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
