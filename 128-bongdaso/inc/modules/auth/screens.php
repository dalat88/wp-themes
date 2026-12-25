<?php

defined('ABSPATH') || exit;

function bds_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bds-checkpoint-' . str_replace(array('bds_auth_', '_'), array('', '-'), $name);
    return '<div class="bds-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(bds_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bds-checkpoint-eye" type="button" data-bds-auth-eye aria-label="' . esc_attr(bds_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bds_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bds-checkpoint-hint">' . esc_html(bds_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bds_auth_passwords(string $first, string $second): string
{
    return bds_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bds_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bds_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bds_auth_url($view)) . '" data-bds-auth-go="' . esc_attr($view) . '">' . esc_html(bds_auth_text($label)) . '</a>';
}

function bds_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bds-checkpoint-foot">' . esc_html(bds_auth_text($text)) . ' ' . bds_auth_go($view, $label) . '</p>';
}

function bds_auth_other(string $view, string $label): string
{
    return '<p class="bds-checkpoint-or"><span>' . esc_html(bds_auth_text('or')) . '</span></p>' . bds_auth_go($view, $label, 'bds-checkpoint-ghost');
}

function bds_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bds_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bds-checkpoint-agree"><input type="checkbox" name="bds_auth_agree" value="1" required><span>' . esc_html(bds_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bds_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bds_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bds-checkpoint-form" method="post" action="' . esc_url(bds_auth_url($view)) . '"' . ($otp !== '' ? ' data-bds-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bds_auth_nonce" value="' . esc_attr(wp_create_nonce('bds_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bds-checkpoint-btn" type="submit">' . esc_html(bds_auth_text($button)) . '</button></form>';
}

function bds_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bds-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bds-checkpoint-panel" data-bds-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bds-checkpoint-title">' . esc_html(bds_auth_text($view . '_title')) . '</h1>'
        . '<p class="bds-checkpoint-lead">' . esc_html(bds_auth_text($view . '_lead')) . '</p>'
        . '<div data-bds-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bds_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bds_auth_panel('setpass', $state, bds_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bds_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bds_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bds-auth-email');
    $login = bds_auth_form('login', $state, bds_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bds_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bds-checkpoint-row"><label class="bds-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bds_auth_text('remember')) . '</span></label>' . bds_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bds_auth_other('code', 'code_title')
        . bds_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bds_auth_form('register', $state, bds_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bds_auth_passwords('bds_auth_pass', 'bds_auth_pass2') . bds_auth_agree(), 'register_button', 'register')
        : '<p class="bds-checkpoint-alert">' . esc_html(bds_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bds-checkpoint-form" data-bds-auth-code novalidate>'
        . '<p class="bds-checkpoint-sent">' . esc_html(bds_auth_text('otp_to')) . ' <b data-bds-auth-to></b></p>'
        . '<input class="bds-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bds_auth_text('otp_label')) . '">'
        . '<p class="bds-checkpoint-note" data-bds-auth-note role="status"></p>'
        . '<button class="bds-checkpoint-btn" type="submit">' . esc_html(bds_auth_text('otp_button')) . '</button>'
        . '<p class="bds-checkpoint-row"><button class="bds-checkpoint-text" type="button" data-bds-auth-back>' . esc_html(bds_auth_text('otp_back')) . '</button>'
        . '<button class="bds-checkpoint-text" type="button" data-bds-auth-resend>' . esc_html(bds_auth_text('resend')) . '</button></p></form>';
    return bds_auth_panel('login', $state, $login)
        . bds_auth_panel('register', $state, $register . bds_auth_foot('have_account', 'login', 'login_now'))
        . bds_auth_panel('code', $state, bds_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bds_auth_other('login', 'with_password') . bds_auth_foot('no_account', 'register', 'register_now'))
        . bds_auth_panel('lost', $state, bds_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bds_auth_foot('remembered', 'login', 'login_now'))
        . bds_auth_panel('otp', $state, $code);
}

function bds_auth_brand(): string
{
    $brand = bds_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bds-checkpoint-brand">' . $brand . '</div>';
}

function bds_auth_close(string $mode): string
{
    return '<a class="bds-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bds-auth-close' : '') . ' aria-label="' . esc_attr(bds_auth_text('close')) . '">&times;</a>';
}

function bds_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bds_auth_text($key);
    }
    $colors = '--bds-auth-c:' . bds_member_look('brand') . ';--bds-auth-h:' . bds_member_look('header') . ';--bds-auth-a:' . bds_member_look('accent');
    return '<div class="bds-checkpoint bds-checkpoint-mode-' . esc_attr($mode) . '" data-bds-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BDS_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bds-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bds-checkpoint-shade"' . ($mode === 'popup' ? ' data-bds-auth-close' : '') . '></div>'
        . bds_auth_frame($mode, bds_auth_panels($state))
        . '</div>';
}

function bds_auth_page(array $state): void
{
    if (bds_pretty_enabled()) {
        ob_start('bds_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bds_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bds_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BDS_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bds_member_asset('css/auth.css')); ?>">
</head>
<body class="bds-checkpoint-page">
<?php echo bds_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bds_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
