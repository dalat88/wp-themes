<?php

defined('ABSPATH') || exit;

function goli_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'goli-doorway-' . str_replace(array('goli_auth_', '_'), array('', '-'), $name);
    return '<div class="goli-doorway-field"><label for="' . esc_attr($id) . '">' . esc_html(goli_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="goli-doorway-eye" type="button" data-goli-auth-eye aria-label="' . esc_attr(goli_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(goli_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="goli-doorway-hint">' . esc_html(goli_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function goli_auth_passwords(string $first, string $second): string
{
    return goli_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . goli_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function goli_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(goli_auth_url($view)) . '" data-goli-auth-go="' . esc_attr($view) . '">' . esc_html(goli_auth_text($label)) . '</a>';
}

function goli_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="goli-doorway-foot">' . esc_html(goli_auth_text($text)) . ' ' . goli_auth_go($view, $label) . '</p>';
}

function goli_auth_other(string $view, string $label): string
{
    return '<p class="goli-doorway-or"><span>' . esc_html(goli_auth_text('or')) . '</span></p>' . goli_auth_go($view, $label, 'goli-doorway-ghost');
}

function goli_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(goli_auth_text($label)) . '</a>';
        }
    }
    return '<label class="goli-doorway-agree"><input type="checkbox" name="goli_auth_agree" value="1" required><span>' . esc_html(goli_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(goli_auth_text('and')) . ' ', $links) . '</span></label>';
}

function goli_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="goli-doorway-form" method="post" action="' . esc_url(goli_auth_url($view)) . '"' . ($otp !== '' ? ' data-goli-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="goli_auth_nonce" value="' . esc_attr(wp_create_nonce('goli_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="goli-doorway-btn" type="submit">' . esc_html(goli_auth_text($button)) . '</button></form>';
}

function goli_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="goli-doorway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="goli-doorway-panel" data-goli-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="goli-doorway-title">' . esc_html(goli_auth_text($view . '_title')) . '</h1>'
        . '<p class="goli-doorway-lead">' . esc_html(goli_auth_text($view . '_lead')) . '</p>'
        . '<div data-goli-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function goli_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return goli_auth_panel('setpass', $state, goli_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . goli_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => goli_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-goli-auth-email');
    $login = goli_auth_form('login', $state, goli_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . goli_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="goli-doorway-row"><label class="goli-doorway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(goli_auth_text('remember')) . '</span></label>' . goli_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . goli_auth_other('code', 'code_title')
        . goli_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? goli_auth_form('register', $state, goli_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . goli_auth_passwords('goli_auth_pass', 'goli_auth_pass2') . goli_auth_agree(), 'register_button', 'register')
        : '<p class="goli-doorway-alert">' . esc_html(goli_auth_text('registration_closed')) . '</p>';
    $code = '<form class="goli-doorway-form" data-goli-auth-code novalidate>'
        . '<p class="goli-doorway-sent">' . esc_html(goli_auth_text('otp_to')) . ' <b data-goli-auth-to></b></p>'
        . '<input class="goli-doorway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(goli_auth_text('otp_label')) . '">'
        . '<p class="goli-doorway-note" data-goli-auth-note role="status"></p>'
        . '<button class="goli-doorway-btn" type="submit">' . esc_html(goli_auth_text('otp_button')) . '</button>'
        . '<p class="goli-doorway-row"><button class="goli-doorway-text" type="button" data-goli-auth-back>' . esc_html(goli_auth_text('otp_back')) . '</button>'
        . '<button class="goli-doorway-text" type="button" data-goli-auth-resend>' . esc_html(goli_auth_text('resend')) . '</button></p></form>';
    return goli_auth_panel('login', $state, $login)
        . goli_auth_panel('register', $state, $register . goli_auth_foot('have_account', 'login', 'login_now'))
        . goli_auth_panel('code', $state, goli_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . goli_auth_other('login', 'with_password') . goli_auth_foot('no_account', 'register', 'register_now'))
        . goli_auth_panel('lost', $state, goli_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . goli_auth_foot('remembered', 'login', 'login_now'))
        . goli_auth_panel('otp', $state, $code);
}

function goli_auth_brand(): string
{
    $brand = goli_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="goli-doorway-brand">' . $brand . '</div>';
}

function goli_auth_close(string $mode): string
{
    return '<a class="goli-doorway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-goli-auth-close' : '') . ' aria-label="' . esc_attr(goli_auth_text('close')) . '">&times;</a>';
}

function goli_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = goli_auth_text($key);
    }
    $colors = '--goli-auth-c:' . goli_member_look('brand') . ';--goli-auth-h:' . goli_member_look('header') . ';--goli-auth-a:' . goli_member_look('accent');
    return '<div class="goli-doorway goli-doorway-mode-' . esc_attr($mode) . '" data-goli-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GOLI_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-goli-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="goli-doorway-shade"' . ($mode === 'popup' ? ' data-goli-auth-close' : '') . '></div>'
        . goli_auth_frame($mode, goli_auth_panels($state))
        . '</div>';
}

function goli_auth_page(array $state): void
{
    if (goli_pretty_enabled()) {
        ob_start('goli_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(goli_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php goli_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GOLI_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(goli_member_asset('css/auth.css')); ?>">
</head>
<body class="goli-doorway-page">
<?php echo goli_auth_card('page', $state); ?>
<script src="<?php echo esc_url(goli_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
