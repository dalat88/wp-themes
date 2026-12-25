<?php

defined('ABSPATH') || exit;

function bzcl_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bzcl-doorway-' . str_replace(array('bzcl_auth_', '_'), array('', '-'), $name);
    return '<div class="bzcl-doorway-field"><label for="' . esc_attr($id) . '">' . esc_html(bzcl_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bzcl-doorway-eye" type="button" data-bzcl-auth-eye aria-label="' . esc_attr(bzcl_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bzcl_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bzcl-doorway-hint">' . esc_html(bzcl_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bzcl_auth_passwords(string $first, string $second): string
{
    return bzcl_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bzcl_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bzcl_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bzcl_auth_url($view)) . '" data-bzcl-auth-go="' . esc_attr($view) . '">' . esc_html(bzcl_auth_text($label)) . '</a>';
}

function bzcl_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bzcl-doorway-foot">' . esc_html(bzcl_auth_text($text)) . ' ' . bzcl_auth_go($view, $label) . '</p>';
}

function bzcl_auth_other(string $view, string $label): string
{
    return '<p class="bzcl-doorway-or"><span>' . esc_html(bzcl_auth_text('or')) . '</span></p>' . bzcl_auth_go($view, $label, 'bzcl-doorway-ghost');
}

function bzcl_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bzcl_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bzcl-doorway-agree"><input type="checkbox" name="bzcl_auth_agree" value="1" required><span>' . esc_html(bzcl_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bzcl_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bzcl_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bzcl-doorway-form" method="post" action="' . esc_url(bzcl_auth_url($view)) . '"' . ($otp !== '' ? ' data-bzcl-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bzcl_auth_nonce" value="' . esc_attr(wp_create_nonce('bzcl_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bzcl-doorway-btn" type="submit">' . esc_html(bzcl_auth_text($button)) . '</button></form>';
}

function bzcl_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bzcl-doorway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bzcl-doorway-panel" data-bzcl-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bzcl-doorway-title">' . esc_html(bzcl_auth_text($view . '_title')) . '</h1>'
        . '<p class="bzcl-doorway-lead">' . esc_html(bzcl_auth_text($view . '_lead')) . '</p>'
        . '<div data-bzcl-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bzcl_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bzcl_auth_panel('setpass', $state, bzcl_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bzcl_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bzcl_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bzcl-auth-email');
    $login = bzcl_auth_form('login', $state, bzcl_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bzcl_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bzcl-doorway-row"><label class="bzcl-doorway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bzcl_auth_text('remember')) . '</span></label>' . bzcl_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bzcl_auth_other('code', 'code_title')
        . bzcl_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bzcl_auth_form('register', $state, bzcl_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bzcl_auth_passwords('bzcl_auth_pass', 'bzcl_auth_pass2') . bzcl_auth_agree(), 'register_button', 'register')
        : '<p class="bzcl-doorway-alert">' . esc_html(bzcl_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bzcl-doorway-form" data-bzcl-auth-code novalidate>'
        . '<p class="bzcl-doorway-sent">' . esc_html(bzcl_auth_text('otp_to')) . ' <b data-bzcl-auth-to></b></p>'
        . '<input class="bzcl-doorway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bzcl_auth_text('otp_label')) . '">'
        . '<p class="bzcl-doorway-note" data-bzcl-auth-note role="status"></p>'
        . '<button class="bzcl-doorway-btn" type="submit">' . esc_html(bzcl_auth_text('otp_button')) . '</button>'
        . '<p class="bzcl-doorway-row"><button class="bzcl-doorway-text" type="button" data-bzcl-auth-back>' . esc_html(bzcl_auth_text('otp_back')) . '</button>'
        . '<button class="bzcl-doorway-text" type="button" data-bzcl-auth-resend>' . esc_html(bzcl_auth_text('resend')) . '</button></p></form>';
    return bzcl_auth_panel('login', $state, $login)
        . bzcl_auth_panel('register', $state, $register . bzcl_auth_foot('have_account', 'login', 'login_now'))
        . bzcl_auth_panel('code', $state, bzcl_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bzcl_auth_other('login', 'with_password') . bzcl_auth_foot('no_account', 'register', 'register_now'))
        . bzcl_auth_panel('lost', $state, bzcl_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bzcl_auth_foot('remembered', 'login', 'login_now'))
        . bzcl_auth_panel('otp', $state, $code);
}

function bzcl_auth_brand(): string
{
    $brand = bzcl_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bzcl-doorway-brand">' . $brand . '</div>';
}

function bzcl_auth_close(string $mode): string
{
    return '<a class="bzcl-doorway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bzcl-auth-close' : '') . ' aria-label="' . esc_attr(bzcl_auth_text('close')) . '">&times;</a>';
}

function bzcl_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bzcl_auth_text($key);
    }
    $colors = '--bzcl-auth-c:' . bzcl_member_look('brand') . ';--bzcl-auth-h:' . bzcl_member_look('header') . ';--bzcl-auth-a:' . bzcl_member_look('accent');
    return '<div class="bzcl-doorway bzcl-doorway-mode-' . esc_attr($mode) . '" data-bzcl-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BZCL_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bzcl-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bzcl-doorway-shade"' . ($mode === 'popup' ? ' data-bzcl-auth-close' : '') . '></div>'
        . bzcl_auth_frame($mode, bzcl_auth_panels($state))
        . '</div>';
}

function bzcl_auth_page(array $state): void
{
    if (bzcl_pretty_enabled()) {
        ob_start('bzcl_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bzcl_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bzcl_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BZCL_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bzcl_member_asset('css/auth.css')); ?>">
</head>
<body class="bzcl-doorway-page">
<?php echo bzcl_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bzcl_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
