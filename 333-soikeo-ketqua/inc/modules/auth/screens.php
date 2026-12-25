<?php

defined('ABSPATH') || exit;

function skkq_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'skkq-gate-' . str_replace(array('skkq_auth_', '_'), array('', '-'), $name);
    return '<div class="skkq-gate-field"><label for="' . esc_attr($id) . '">' . esc_html(skkq_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="skkq-gate-eye" type="button" data-skkq-auth-eye aria-label="' . esc_attr(skkq_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(skkq_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="skkq-gate-hint">' . esc_html(skkq_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function skkq_auth_passwords(string $first, string $second): string
{
    return skkq_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . skkq_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function skkq_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(skkq_auth_url($view)) . '" data-skkq-auth-go="' . esc_attr($view) . '">' . esc_html(skkq_auth_text($label)) . '</a>';
}

function skkq_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="skkq-gate-foot">' . esc_html(skkq_auth_text($text)) . ' ' . skkq_auth_go($view, $label) . '</p>';
}

function skkq_auth_other(string $view, string $label): string
{
    return '<p class="skkq-gate-or"><span>' . esc_html(skkq_auth_text('or')) . '</span></p>' . skkq_auth_go($view, $label, 'skkq-gate-ghost');
}

function skkq_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(skkq_auth_text($label)) . '</a>';
        }
    }
    return '<label class="skkq-gate-agree"><input type="checkbox" name="skkq_auth_agree" value="1" required><span>' . esc_html(skkq_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(skkq_auth_text('and')) . ' ', $links) . '</span></label>';
}

function skkq_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="skkq-gate-form" method="post" action="' . esc_url(skkq_auth_url($view)) . '"' . ($otp !== '' ? ' data-skkq-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="skkq_auth_nonce" value="' . esc_attr(wp_create_nonce('skkq_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="skkq-gate-btn" type="submit">' . esc_html(skkq_auth_text($button)) . '</button></form>';
}

function skkq_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="skkq-gate-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="skkq-gate-panel" data-skkq-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="skkq-gate-title">' . esc_html(skkq_auth_text($view . '_title')) . '</h1>'
        . '<p class="skkq-gate-lead">' . esc_html(skkq_auth_text($view . '_lead')) . '</p>'
        . '<div data-skkq-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function skkq_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return skkq_auth_panel('setpass', $state, skkq_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . skkq_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => skkq_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-skkq-auth-email');
    $login = skkq_auth_form('login', $state, skkq_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . skkq_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="skkq-gate-row"><label class="skkq-gate-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(skkq_auth_text('remember')) . '</span></label>' . skkq_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . skkq_auth_other('code', 'code_title')
        . skkq_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? skkq_auth_form('register', $state, skkq_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . skkq_auth_passwords('skkq_auth_pass', 'skkq_auth_pass2') . skkq_auth_agree(), 'register_button', 'register')
        : '<p class="skkq-gate-alert">' . esc_html(skkq_auth_text('registration_closed')) . '</p>';
    $code = '<form class="skkq-gate-form" data-skkq-auth-code novalidate>'
        . '<p class="skkq-gate-sent">' . esc_html(skkq_auth_text('otp_to')) . ' <b data-skkq-auth-to></b></p>'
        . '<input class="skkq-gate-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(skkq_auth_text('otp_label')) . '">'
        . '<p class="skkq-gate-note" data-skkq-auth-note role="status"></p>'
        . '<button class="skkq-gate-btn" type="submit">' . esc_html(skkq_auth_text('otp_button')) . '</button>'
        . '<p class="skkq-gate-row"><button class="skkq-gate-text" type="button" data-skkq-auth-back>' . esc_html(skkq_auth_text('otp_back')) . '</button>'
        . '<button class="skkq-gate-text" type="button" data-skkq-auth-resend>' . esc_html(skkq_auth_text('resend')) . '</button></p></form>';
    return skkq_auth_panel('login', $state, $login)
        . skkq_auth_panel('register', $state, $register . skkq_auth_foot('have_account', 'login', 'login_now'))
        . skkq_auth_panel('code', $state, skkq_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . skkq_auth_other('login', 'with_password') . skkq_auth_foot('no_account', 'register', 'register_now'))
        . skkq_auth_panel('lost', $state, skkq_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . skkq_auth_foot('remembered', 'login', 'login_now'))
        . skkq_auth_panel('otp', $state, $code);
}

function skkq_auth_brand(): string
{
    $brand = skkq_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="skkq-gate-brand">' . $brand . '</div>';
}

function skkq_auth_close(string $mode): string
{
    return '<a class="skkq-gate-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-skkq-auth-close' : '') . ' aria-label="' . esc_attr(skkq_auth_text('close')) . '">&times;</a>';
}

function skkq_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = skkq_auth_text($key);
    }
    $colors = '--skkq-auth-c:' . skkq_member_look('brand') . ';--skkq-auth-h:' . skkq_member_look('header') . ';--skkq-auth-a:' . skkq_member_look('accent');
    return '<div class="skkq-gate skkq-gate-mode-' . esc_attr($mode) . '" data-skkq-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SKKQ_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-skkq-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="skkq-gate-shade"' . ($mode === 'popup' ? ' data-skkq-auth-close' : '') . '></div>'
        . skkq_auth_frame($mode, skkq_auth_panels($state))
        . '</div>';
}

function skkq_auth_page(array $state): void
{
    if (skkq_pretty_enabled()) {
        ob_start('skkq_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(skkq_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php skkq_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SKKQ_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(skkq_member_asset('css/auth.css')); ?>">
</head>
<body class="skkq-gate-page">
<?php echo skkq_auth_card('page', $state); ?>
<script src="<?php echo esc_url(skkq_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
