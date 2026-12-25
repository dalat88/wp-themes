<?php

defined('ABSPATH') || exit;

function ckst_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ckst-checkpoint-' . str_replace(array('ckst_auth_', '_'), array('', '-'), $name);
    return '<div class="ckst-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(ckst_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ckst-checkpoint-eye" type="button" data-ckst-auth-eye aria-label="' . esc_attr(ckst_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ckst_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ckst-checkpoint-hint">' . esc_html(ckst_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ckst_auth_passwords(string $first, string $second): string
{
    return ckst_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ckst_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ckst_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ckst_auth_url($view)) . '" data-ckst-auth-go="' . esc_attr($view) . '">' . esc_html(ckst_auth_text($label)) . '</a>';
}

function ckst_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ckst-checkpoint-foot">' . esc_html(ckst_auth_text($text)) . ' ' . ckst_auth_go($view, $label) . '</p>';
}

function ckst_auth_other(string $view, string $label): string
{
    return '<p class="ckst-checkpoint-or"><span>' . esc_html(ckst_auth_text('or')) . '</span></p>' . ckst_auth_go($view, $label, 'ckst-checkpoint-ghost');
}

function ckst_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ckst_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ckst-checkpoint-agree"><input type="checkbox" name="ckst_auth_agree" value="1" required><span>' . esc_html(ckst_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ckst_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ckst_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ckst-checkpoint-form" method="post" action="' . esc_url(ckst_auth_url($view)) . '"' . ($otp !== '' ? ' data-ckst-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ckst_auth_nonce" value="' . esc_attr(wp_create_nonce('ckst_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ckst-checkpoint-btn" type="submit">' . esc_html(ckst_auth_text($button)) . '</button></form>';
}

function ckst_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ckst-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ckst-checkpoint-panel" data-ckst-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ckst-checkpoint-title">' . esc_html(ckst_auth_text($view . '_title')) . '</h1>'
        . '<p class="ckst-checkpoint-lead">' . esc_html(ckst_auth_text($view . '_lead')) . '</p>'
        . '<div data-ckst-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ckst_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ckst_auth_panel('setpass', $state, ckst_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ckst_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ckst_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ckst-auth-email');
    $login = ckst_auth_form('login', $state, ckst_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ckst_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ckst-checkpoint-row"><label class="ckst-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ckst_auth_text('remember')) . '</span></label>' . ckst_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ckst_auth_other('code', 'code_title')
        . ckst_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ckst_auth_form('register', $state, ckst_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ckst_auth_passwords('ckst_auth_pass', 'ckst_auth_pass2') . ckst_auth_agree(), 'register_button', 'register')
        : '<p class="ckst-checkpoint-alert">' . esc_html(ckst_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ckst-checkpoint-form" data-ckst-auth-code novalidate>'
        . '<p class="ckst-checkpoint-sent">' . esc_html(ckst_auth_text('otp_to')) . ' <b data-ckst-auth-to></b></p>'
        . '<input class="ckst-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ckst_auth_text('otp_label')) . '">'
        . '<p class="ckst-checkpoint-note" data-ckst-auth-note role="status"></p>'
        . '<button class="ckst-checkpoint-btn" type="submit">' . esc_html(ckst_auth_text('otp_button')) . '</button>'
        . '<p class="ckst-checkpoint-row"><button class="ckst-checkpoint-text" type="button" data-ckst-auth-back>' . esc_html(ckst_auth_text('otp_back')) . '</button>'
        . '<button class="ckst-checkpoint-text" type="button" data-ckst-auth-resend>' . esc_html(ckst_auth_text('resend')) . '</button></p></form>';
    return ckst_auth_panel('login', $state, $login)
        . ckst_auth_panel('register', $state, $register . ckst_auth_foot('have_account', 'login', 'login_now'))
        . ckst_auth_panel('code', $state, ckst_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ckst_auth_other('login', 'with_password') . ckst_auth_foot('no_account', 'register', 'register_now'))
        . ckst_auth_panel('lost', $state, ckst_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ckst_auth_foot('remembered', 'login', 'login_now'))
        . ckst_auth_panel('otp', $state, $code);
}

function ckst_auth_brand(): string
{
    $brand = ckst_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ckst-checkpoint-brand">' . $brand . '</div>';
}

function ckst_auth_close(string $mode): string
{
    return '<a class="ckst-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ckst-auth-close' : '') . ' aria-label="' . esc_attr(ckst_auth_text('close')) . '">&times;</a>';
}

function ckst_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ckst_auth_text($key);
    }
    $colors = '--ckst-auth-c:' . ckst_member_look('brand') . ';--ckst-auth-h:' . ckst_member_look('header') . ';--ckst-auth-a:' . ckst_member_look('accent');
    return '<div class="ckst-checkpoint ckst-checkpoint-mode-' . esc_attr($mode) . '" data-ckst-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CKST_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ckst-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ckst-checkpoint-shade"' . ($mode === 'popup' ? ' data-ckst-auth-close' : '') . '></div>'
        . ckst_auth_frame($mode, ckst_auth_panels($state))
        . '</div>';
}

function ckst_auth_page(array $state): void
{
    if (ckst_pretty_enabled()) {
        ob_start('ckst_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ckst_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ckst_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CKST_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ckst_member_asset('css/auth.css')); ?>">
</head>
<body class="ckst-checkpoint-page">
<?php echo ckst_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ckst_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
