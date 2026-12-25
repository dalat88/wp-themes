<?php

defined('ABSPATH') || exit;

function svnt_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'm7-access-' . str_replace(array('svnt_auth_', '_'), array('', '-'), $name);
    return '<div class="m7-access-field"><label for="' . esc_attr($id) . '">' . esc_html(svnt_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="m7-access-eye" type="button" data-m7-auth-eye aria-label="' . esc_attr(svnt_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(svnt_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="m7-access-hint">' . esc_html(svnt_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function svnt_auth_passwords(string $first, string $second): string
{
    return svnt_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . svnt_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function svnt_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(svnt_auth_url($view)) . '" data-m7-auth-go="' . esc_attr($view) . '">' . esc_html(svnt_auth_text($label)) . '</a>';
}

function svnt_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="m7-access-foot">' . esc_html(svnt_auth_text($text)) . ' ' . svnt_auth_go($view, $label) . '</p>';
}

function svnt_auth_other(string $view, string $label): string
{
    return '<p class="m7-access-or"><span>' . esc_html(svnt_auth_text('or')) . '</span></p>' . svnt_auth_go($view, $label, 'm7-access-ghost');
}

function svnt_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(svnt_auth_text($label)) . '</a>';
        }
    }
    return '<label class="m7-access-agree"><input type="checkbox" name="svnt_auth_agree" value="1" required><span>' . esc_html(svnt_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(svnt_auth_text('and')) . ' ', $links) . '</span></label>';
}

function svnt_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="m7-access-form" method="post" action="' . esc_url(svnt_auth_url($view)) . '"' . ($otp !== '' ? ' data-m7-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="svnt_auth_nonce" value="' . esc_attr(wp_create_nonce('svnt_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="m7-access-btn" type="submit">' . esc_html(svnt_auth_text($button)) . '</button></form>';
}

function svnt_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="m7-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="m7-access-panel" data-m7-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="m7-access-title">' . esc_html(svnt_auth_text($view . '_title')) . '</h1>'
        . '<p class="m7-access-lead">' . esc_html(svnt_auth_text($view . '_lead')) . '</p>'
        . '<div data-m7-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function svnt_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return svnt_auth_panel('setpass', $state, svnt_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . svnt_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => svnt_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-m7-auth-email');
    $login = svnt_auth_form('login', $state, svnt_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . svnt_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="m7-access-row"><label class="m7-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(svnt_auth_text('remember')) . '</span></label>' . svnt_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . svnt_auth_other('code', 'code_title')
        . svnt_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? svnt_auth_form('register', $state, svnt_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . svnt_auth_passwords('svnt_auth_pass', 'svnt_auth_pass2') . svnt_auth_agree(), 'register_button', 'register')
        : '<p class="m7-access-alert">' . esc_html(svnt_auth_text('registration_closed')) . '</p>';
    $code = '<form class="m7-access-form" data-m7-auth-code novalidate>'
        . '<p class="m7-access-sent">' . esc_html(svnt_auth_text('otp_to')) . ' <b data-m7-auth-to></b></p>'
        . '<input class="m7-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(svnt_auth_text('otp_label')) . '">'
        . '<p class="m7-access-note" data-m7-auth-note role="status"></p>'
        . '<button class="m7-access-btn" type="submit">' . esc_html(svnt_auth_text('otp_button')) . '</button>'
        . '<p class="m7-access-row"><button class="m7-access-text" type="button" data-m7-auth-back>' . esc_html(svnt_auth_text('otp_back')) . '</button>'
        . '<button class="m7-access-text" type="button" data-m7-auth-resend>' . esc_html(svnt_auth_text('resend')) . '</button></p></form>';
    return svnt_auth_panel('login', $state, $login)
        . svnt_auth_panel('register', $state, $register . svnt_auth_foot('have_account', 'login', 'login_now'))
        . svnt_auth_panel('code', $state, svnt_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . svnt_auth_other('login', 'with_password') . svnt_auth_foot('no_account', 'register', 'register_now'))
        . svnt_auth_panel('lost', $state, svnt_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . svnt_auth_foot('remembered', 'login', 'login_now'))
        . svnt_auth_panel('otp', $state, $code);
}

function svnt_auth_brand(): string
{
    $brand = svnt_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="m7-access-brand">' . $brand . '</div>';
}

function svnt_auth_close(string $mode): string
{
    return '<a class="m7-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . ' aria-label="' . esc_attr(svnt_auth_text('close')) . '">&times;</a>';
}

function svnt_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = svnt_auth_text($key);
    }
    $colors = '--m7-auth-c:' . svnt_member_look('brand') . ';--m7-auth-h:' . svnt_member_look('header') . ';--m7-auth-a:' . svnt_member_look('accent');
    return '<div class="m7-access m7-access-mode-' . esc_attr($mode) . '" data-m7-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SVNT_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-m7-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="m7-access-shade"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . '></div>'
        . svnt_auth_frame($mode, svnt_auth_panels($state))
        . '</div>';
}

function svnt_auth_page(array $state): void
{
    if (svnt_pretty_enabled()) {
        ob_start('svnt_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(svnt_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php svnt_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SVNT_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(svnt_member_asset('css/auth.css')); ?>">
</head>
<body class="m7-access-page">
<?php echo svnt_auth_card('page', $state); ?>
<script src="<?php echo esc_url(svnt_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
