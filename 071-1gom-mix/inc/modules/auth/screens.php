<?php

defined('ABSPATH') || exit;

function gomx_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'gomx-idcheck-' . str_replace(array('gomx_auth_', '_'), array('', '-'), $name);
    return '<div class="gomx-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(gomx_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="gomx-idcheck-eye" type="button" data-gomx-auth-eye aria-label="' . esc_attr(gomx_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(gomx_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="gomx-idcheck-hint">' . esc_html(gomx_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function gomx_auth_passwords(string $first, string $second): string
{
    return gomx_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . gomx_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function gomx_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(gomx_auth_url($view)) . '" data-gomx-auth-go="' . esc_attr($view) . '">' . esc_html(gomx_auth_text($label)) . '</a>';
}

function gomx_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="gomx-idcheck-foot">' . esc_html(gomx_auth_text($text)) . ' ' . gomx_auth_go($view, $label) . '</p>';
}

function gomx_auth_other(string $view, string $label): string
{
    return '<p class="gomx-idcheck-or"><span>' . esc_html(gomx_auth_text('or')) . '</span></p>' . gomx_auth_go($view, $label, 'gomx-idcheck-ghost');
}

function gomx_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(gomx_auth_text($label)) . '</a>';
        }
    }
    return '<label class="gomx-idcheck-agree"><input type="checkbox" name="gomx_auth_agree" value="1" required><span>' . esc_html(gomx_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(gomx_auth_text('and')) . ' ', $links) . '</span></label>';
}

function gomx_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="gomx-idcheck-form" method="post" action="' . esc_url(gomx_auth_url($view)) . '"' . ($otp !== '' ? ' data-gomx-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="gomx_auth_nonce" value="' . esc_attr(wp_create_nonce('gomx_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="gomx-idcheck-btn" type="submit">' . esc_html(gomx_auth_text($button)) . '</button></form>';
}

function gomx_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="gomx-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="gomx-idcheck-panel" data-gomx-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="gomx-idcheck-title">' . esc_html(gomx_auth_text($view . '_title')) . '</h1>'
        . '<p class="gomx-idcheck-lead">' . esc_html(gomx_auth_text($view . '_lead')) . '</p>'
        . '<div data-gomx-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function gomx_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return gomx_auth_panel('setpass', $state, gomx_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . gomx_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => gomx_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-gomx-auth-email');
    $login = gomx_auth_form('login', $state, gomx_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . gomx_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="gomx-idcheck-row"><label class="gomx-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(gomx_auth_text('remember')) . '</span></label>' . gomx_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . gomx_auth_other('code', 'code_title')
        . gomx_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? gomx_auth_form('register', $state, gomx_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . gomx_auth_passwords('gomx_auth_pass', 'gomx_auth_pass2') . gomx_auth_agree(), 'register_button', 'register')
        : '<p class="gomx-idcheck-alert">' . esc_html(gomx_auth_text('registration_closed')) . '</p>';
    $code = '<form class="gomx-idcheck-form" data-gomx-auth-code novalidate>'
        . '<p class="gomx-idcheck-sent">' . esc_html(gomx_auth_text('otp_to')) . ' <b data-gomx-auth-to></b></p>'
        . '<input class="gomx-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(gomx_auth_text('otp_label')) . '">'
        . '<p class="gomx-idcheck-note" data-gomx-auth-note role="status"></p>'
        . '<button class="gomx-idcheck-btn" type="submit">' . esc_html(gomx_auth_text('otp_button')) . '</button>'
        . '<p class="gomx-idcheck-row"><button class="gomx-idcheck-text" type="button" data-gomx-auth-back>' . esc_html(gomx_auth_text('otp_back')) . '</button>'
        . '<button class="gomx-idcheck-text" type="button" data-gomx-auth-resend>' . esc_html(gomx_auth_text('resend')) . '</button></p></form>';
    return gomx_auth_panel('login', $state, $login)
        . gomx_auth_panel('register', $state, $register . gomx_auth_foot('have_account', 'login', 'login_now'))
        . gomx_auth_panel('code', $state, gomx_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . gomx_auth_other('login', 'with_password') . gomx_auth_foot('no_account', 'register', 'register_now'))
        . gomx_auth_panel('lost', $state, gomx_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . gomx_auth_foot('remembered', 'login', 'login_now'))
        . gomx_auth_panel('otp', $state, $code);
}

function gomx_auth_brand(): string
{
    $brand = gomx_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="gomx-idcheck-brand">' . $brand . '</div>';
}

function gomx_auth_close(string $mode): string
{
    return '<a class="gomx-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-gomx-auth-close' : '') . ' aria-label="' . esc_attr(gomx_auth_text('close')) . '">&times;</a>';
}

function gomx_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = gomx_auth_text($key);
    }
    $colors = '--gomx-auth-c:' . gomx_member_look('brand') . ';--gomx-auth-h:' . gomx_member_look('header') . ';--gomx-auth-a:' . gomx_member_look('accent');
    return '<div class="gomx-idcheck gomx-idcheck-mode-' . esc_attr($mode) . '" data-gomx-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GOMX_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-gomx-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="gomx-idcheck-shade"' . ($mode === 'popup' ? ' data-gomx-auth-close' : '') . '></div>'
        . gomx_auth_frame($mode, gomx_auth_panels($state))
        . '</div>';
}

function gomx_auth_page(array $state): void
{
    if (gomx_pretty_enabled()) {
        ob_start('gomx_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(gomx_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php gomx_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GOMX_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(gomx_member_asset('css/auth.css')); ?>">
</head>
<body class="gomx-idcheck-page">
<?php echo gomx_auth_card('page', $state); ?>
<script src="<?php echo esc_url(gomx_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
