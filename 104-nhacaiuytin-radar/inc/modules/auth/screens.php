<?php

defined('ABSPATH') || exit;

function utra_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'utra-checkpoint-' . str_replace(array('utra_auth_', '_'), array('', '-'), $name);
    return '<div class="utra-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(utra_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="utra-checkpoint-eye" type="button" data-utra-auth-eye aria-label="' . esc_attr(utra_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(utra_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="utra-checkpoint-hint">' . esc_html(utra_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function utra_auth_passwords(string $first, string $second): string
{
    return utra_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . utra_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function utra_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(utra_auth_url($view)) . '" data-utra-auth-go="' . esc_attr($view) . '">' . esc_html(utra_auth_text($label)) . '</a>';
}

function utra_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="utra-checkpoint-foot">' . esc_html(utra_auth_text($text)) . ' ' . utra_auth_go($view, $label) . '</p>';
}

function utra_auth_other(string $view, string $label): string
{
    return '<p class="utra-checkpoint-or"><span>' . esc_html(utra_auth_text('or')) . '</span></p>' . utra_auth_go($view, $label, 'utra-checkpoint-ghost');
}

function utra_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(utra_auth_text($label)) . '</a>';
        }
    }
    return '<label class="utra-checkpoint-agree"><input type="checkbox" name="utra_auth_agree" value="1" required><span>' . esc_html(utra_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(utra_auth_text('and')) . ' ', $links) . '</span></label>';
}

function utra_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="utra-checkpoint-form" method="post" action="' . esc_url(utra_auth_url($view)) . '"' . ($otp !== '' ? ' data-utra-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="utra_auth_nonce" value="' . esc_attr(wp_create_nonce('utra_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="utra-checkpoint-btn" type="submit">' . esc_html(utra_auth_text($button)) . '</button></form>';
}

function utra_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="utra-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="utra-checkpoint-panel" data-utra-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="utra-checkpoint-title">' . esc_html(utra_auth_text($view . '_title')) . '</h1>'
        . '<p class="utra-checkpoint-lead">' . esc_html(utra_auth_text($view . '_lead')) . '</p>'
        . '<div data-utra-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function utra_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return utra_auth_panel('setpass', $state, utra_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . utra_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => utra_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-utra-auth-email');
    $login = utra_auth_form('login', $state, utra_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . utra_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="utra-checkpoint-row"><label class="utra-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(utra_auth_text('remember')) . '</span></label>' . utra_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . utra_auth_other('code', 'code_title')
        . utra_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? utra_auth_form('register', $state, utra_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . utra_auth_passwords('utra_auth_pass', 'utra_auth_pass2') . utra_auth_agree(), 'register_button', 'register')
        : '<p class="utra-checkpoint-alert">' . esc_html(utra_auth_text('registration_closed')) . '</p>';
    $code = '<form class="utra-checkpoint-form" data-utra-auth-code novalidate>'
        . '<p class="utra-checkpoint-sent">' . esc_html(utra_auth_text('otp_to')) . ' <b data-utra-auth-to></b></p>'
        . '<input class="utra-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(utra_auth_text('otp_label')) . '">'
        . '<p class="utra-checkpoint-note" data-utra-auth-note role="status"></p>'
        . '<button class="utra-checkpoint-btn" type="submit">' . esc_html(utra_auth_text('otp_button')) . '</button>'
        . '<p class="utra-checkpoint-row"><button class="utra-checkpoint-text" type="button" data-utra-auth-back>' . esc_html(utra_auth_text('otp_back')) . '</button>'
        . '<button class="utra-checkpoint-text" type="button" data-utra-auth-resend>' . esc_html(utra_auth_text('resend')) . '</button></p></form>';
    return utra_auth_panel('login', $state, $login)
        . utra_auth_panel('register', $state, $register . utra_auth_foot('have_account', 'login', 'login_now'))
        . utra_auth_panel('code', $state, utra_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . utra_auth_other('login', 'with_password') . utra_auth_foot('no_account', 'register', 'register_now'))
        . utra_auth_panel('lost', $state, utra_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . utra_auth_foot('remembered', 'login', 'login_now'))
        . utra_auth_panel('otp', $state, $code);
}

function utra_auth_brand(): string
{
    $brand = utra_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="utra-checkpoint-brand">' . $brand . '</div>';
}

function utra_auth_close(string $mode): string
{
    return '<a class="utra-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-utra-auth-close' : '') . ' aria-label="' . esc_attr(utra_auth_text('close')) . '">&times;</a>';
}

function utra_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = utra_auth_text($key);
    }
    $colors = '--utra-auth-c:' . utra_member_look('brand') . ';--utra-auth-h:' . utra_member_look('header') . ';--utra-auth-a:' . utra_member_look('accent');
    return '<div class="utra-checkpoint utra-checkpoint-mode-' . esc_attr($mode) . '" data-utra-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(UTRA_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-utra-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="utra-checkpoint-shade"' . ($mode === 'popup' ? ' data-utra-auth-close' : '') . '></div>'
        . utra_auth_frame($mode, utra_auth_panels($state))
        . '</div>';
}

function utra_auth_page(array $state): void
{
    if (utra_pretty_enabled()) {
        ob_start('utra_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(utra_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php utra_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(UTRA_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(utra_member_asset('css/auth.css')); ?>">
</head>
<body class="utra-checkpoint-page">
<?php echo utra_auth_card('page', $state); ?>
<script src="<?php echo esc_url(utra_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
