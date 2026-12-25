<?php

defined('ABSPATH') || exit;

function xlc_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'xlc-checkpoint-' . str_replace(array('xlc_auth_', '_'), array('', '-'), $name);
    return '<div class="xlc-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(xlc_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="xlc-checkpoint-eye" type="button" data-xlc-auth-eye aria-label="' . esc_attr(xlc_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(xlc_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="xlc-checkpoint-hint">' . esc_html(xlc_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function xlc_auth_passwords(string $first, string $second): string
{
    return xlc_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . xlc_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function xlc_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(xlc_auth_url($view)) . '" data-xlc-auth-go="' . esc_attr($view) . '">' . esc_html(xlc_auth_text($label)) . '</a>';
}

function xlc_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="xlc-checkpoint-foot">' . esc_html(xlc_auth_text($text)) . ' ' . xlc_auth_go($view, $label) . '</p>';
}

function xlc_auth_other(string $view, string $label): string
{
    return '<p class="xlc-checkpoint-or"><span>' . esc_html(xlc_auth_text('or')) . '</span></p>' . xlc_auth_go($view, $label, 'xlc-checkpoint-ghost');
}

function xlc_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(xlc_auth_text($label)) . '</a>';
        }
    }
    return '<label class="xlc-checkpoint-agree"><input type="checkbox" name="xlc_auth_agree" value="1" required><span>' . esc_html(xlc_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(xlc_auth_text('and')) . ' ', $links) . '</span></label>';
}

function xlc_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="xlc-checkpoint-form" method="post" action="' . esc_url(xlc_auth_url($view)) . '"' . ($otp !== '' ? ' data-xlc-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="xlc_auth_nonce" value="' . esc_attr(wp_create_nonce('xlc_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="xlc-checkpoint-btn" type="submit">' . esc_html(xlc_auth_text($button)) . '</button></form>';
}

function xlc_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="xlc-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="xlc-checkpoint-panel" data-xlc-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="xlc-checkpoint-title">' . esc_html(xlc_auth_text($view . '_title')) . '</h1>'
        . '<p class="xlc-checkpoint-lead">' . esc_html(xlc_auth_text($view . '_lead')) . '</p>'
        . '<div data-xlc-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function xlc_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return xlc_auth_panel('setpass', $state, xlc_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . xlc_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => xlc_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-xlc-auth-email');
    $login = xlc_auth_form('login', $state, xlc_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . xlc_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="xlc-checkpoint-row"><label class="xlc-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(xlc_auth_text('remember')) . '</span></label>' . xlc_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . xlc_auth_other('code', 'code_title')
        . xlc_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? xlc_auth_form('register', $state, xlc_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . xlc_auth_passwords('xlc_auth_pass', 'xlc_auth_pass2') . xlc_auth_agree(), 'register_button', 'register')
        : '<p class="xlc-checkpoint-alert">' . esc_html(xlc_auth_text('registration_closed')) . '</p>';
    $code = '<form class="xlc-checkpoint-form" data-xlc-auth-code novalidate>'
        . '<p class="xlc-checkpoint-sent">' . esc_html(xlc_auth_text('otp_to')) . ' <b data-xlc-auth-to></b></p>'
        . '<input class="xlc-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(xlc_auth_text('otp_label')) . '">'
        . '<p class="xlc-checkpoint-note" data-xlc-auth-note role="status"></p>'
        . '<button class="xlc-checkpoint-btn" type="submit">' . esc_html(xlc_auth_text('otp_button')) . '</button>'
        . '<p class="xlc-checkpoint-row"><button class="xlc-checkpoint-text" type="button" data-xlc-auth-back>' . esc_html(xlc_auth_text('otp_back')) . '</button>'
        . '<button class="xlc-checkpoint-text" type="button" data-xlc-auth-resend>' . esc_html(xlc_auth_text('resend')) . '</button></p></form>';
    return xlc_auth_panel('login', $state, $login)
        . xlc_auth_panel('register', $state, $register . xlc_auth_foot('have_account', 'login', 'login_now'))
        . xlc_auth_panel('code', $state, xlc_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . xlc_auth_other('login', 'with_password') . xlc_auth_foot('no_account', 'register', 'register_now'))
        . xlc_auth_panel('lost', $state, xlc_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . xlc_auth_foot('remembered', 'login', 'login_now'))
        . xlc_auth_panel('otp', $state, $code);
}

function xlc_auth_brand(): string
{
    $brand = xlc_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="xlc-checkpoint-brand">' . $brand . '</div>';
}

function xlc_auth_close(string $mode): string
{
    return '<a class="xlc-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-xlc-auth-close' : '') . ' aria-label="' . esc_attr(xlc_auth_text('close')) . '">&times;</a>';
}

function xlc_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = xlc_auth_text($key);
    }
    $colors = '--xlc-auth-c:' . xlc_member_look('brand') . ';--xlc-auth-h:' . xlc_member_look('header') . ';--xlc-auth-a:' . xlc_member_look('accent');
    return '<div class="xlc-checkpoint xlc-checkpoint-mode-' . esc_attr($mode) . '" data-xlc-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(XLC_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-xlc-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="xlc-checkpoint-shade"' . ($mode === 'popup' ? ' data-xlc-auth-close' : '') . '></div>'
        . xlc_auth_frame($mode, xlc_auth_panels($state))
        . '</div>';
}

function xlc_auth_page(array $state): void
{
    if (xlc_pretty_enabled()) {
        ob_start('xlc_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(xlc_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php xlc_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(XLC_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(xlc_member_asset('css/auth.css')); ?>">
</head>
<body class="xlc-checkpoint-page">
<?php echo xlc_auth_card('page', $state); ?>
<script src="<?php echo esc_url(xlc_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
