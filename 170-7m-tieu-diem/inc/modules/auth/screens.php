<?php

defined('ABSPATH') || exit;

function svtd_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'm7-turnstile-' . str_replace(array('svtd_auth_', '_'), array('', '-'), $name);
    return '<div class="m7-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(svtd_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="m7-turnstile-eye" type="button" data-m7-auth-eye aria-label="' . esc_attr(svtd_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(svtd_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="m7-turnstile-hint">' . esc_html(svtd_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function svtd_auth_passwords(string $first, string $second): string
{
    return svtd_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . svtd_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function svtd_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(svtd_auth_url($view)) . '" data-m7-auth-go="' . esc_attr($view) . '">' . esc_html(svtd_auth_text($label)) . '</a>';
}

function svtd_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="m7-turnstile-foot">' . esc_html(svtd_auth_text($text)) . ' ' . svtd_auth_go($view, $label) . '</p>';
}

function svtd_auth_other(string $view, string $label): string
{
    return '<p class="m7-turnstile-or"><span>' . esc_html(svtd_auth_text('or')) . '</span></p>' . svtd_auth_go($view, $label, 'm7-turnstile-ghost');
}

function svtd_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(svtd_auth_text($label)) . '</a>';
        }
    }
    return '<label class="m7-turnstile-agree"><input type="checkbox" name="svtd_auth_agree" value="1" required><span>' . esc_html(svtd_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(svtd_auth_text('and')) . ' ', $links) . '</span></label>';
}

function svtd_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="m7-turnstile-form" method="post" action="' . esc_url(svtd_auth_url($view)) . '"' . ($otp !== '' ? ' data-m7-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="svtd_auth_nonce" value="' . esc_attr(wp_create_nonce('svtd_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="m7-turnstile-btn" type="submit">' . esc_html(svtd_auth_text($button)) . '</button></form>';
}

function svtd_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="m7-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="m7-turnstile-panel" data-m7-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="m7-turnstile-title">' . esc_html(svtd_auth_text($view . '_title')) . '</h1>'
        . '<p class="m7-turnstile-lead">' . esc_html(svtd_auth_text($view . '_lead')) . '</p>'
        . '<div data-m7-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function svtd_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return svtd_auth_panel('setpass', $state, svtd_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . svtd_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => svtd_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-m7-auth-email');
    $login = svtd_auth_form('login', $state, svtd_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . svtd_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="m7-turnstile-row"><label class="m7-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(svtd_auth_text('remember')) . '</span></label>' . svtd_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . svtd_auth_other('code', 'code_title')
        . svtd_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? svtd_auth_form('register', $state, svtd_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . svtd_auth_passwords('svtd_auth_pass', 'svtd_auth_pass2') . svtd_auth_agree(), 'register_button', 'register')
        : '<p class="m7-turnstile-alert">' . esc_html(svtd_auth_text('registration_closed')) . '</p>';
    $code = '<form class="m7-turnstile-form" data-m7-auth-code novalidate>'
        . '<p class="m7-turnstile-sent">' . esc_html(svtd_auth_text('otp_to')) . ' <b data-m7-auth-to></b></p>'
        . '<input class="m7-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(svtd_auth_text('otp_label')) . '">'
        . '<p class="m7-turnstile-note" data-m7-auth-note role="status"></p>'
        . '<button class="m7-turnstile-btn" type="submit">' . esc_html(svtd_auth_text('otp_button')) . '</button>'
        . '<p class="m7-turnstile-row"><button class="m7-turnstile-text" type="button" data-m7-auth-back>' . esc_html(svtd_auth_text('otp_back')) . '</button>'
        . '<button class="m7-turnstile-text" type="button" data-m7-auth-resend>' . esc_html(svtd_auth_text('resend')) . '</button></p></form>';
    return svtd_auth_panel('login', $state, $login)
        . svtd_auth_panel('register', $state, $register . svtd_auth_foot('have_account', 'login', 'login_now'))
        . svtd_auth_panel('code', $state, svtd_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . svtd_auth_other('login', 'with_password') . svtd_auth_foot('no_account', 'register', 'register_now'))
        . svtd_auth_panel('lost', $state, svtd_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . svtd_auth_foot('remembered', 'login', 'login_now'))
        . svtd_auth_panel('otp', $state, $code);
}

function svtd_auth_brand(): string
{
    $brand = svtd_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="m7-turnstile-brand">' . $brand . '</div>';
}

function svtd_auth_close(string $mode): string
{
    return '<a class="m7-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . ' aria-label="' . esc_attr(svtd_auth_text('close')) . '">&times;</a>';
}

function svtd_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = svtd_auth_text($key);
    }
    $colors = '--m7-auth-c:' . svtd_member_look('brand') . ';--m7-auth-h:' . svtd_member_look('header') . ';--m7-auth-a:' . svtd_member_look('accent');
    return '<div class="m7-turnstile m7-turnstile-mode-' . esc_attr($mode) . '" data-m7-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SVTD_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-m7-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="m7-turnstile-shade"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . '></div>'
        . svtd_auth_frame($mode, svtd_auth_panels($state))
        . '</div>';
}

function svtd_auth_page(array $state): void
{
    if (svtd_pretty_enabled()) {
        ob_start('svtd_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(svtd_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php svtd_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SVTD_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(svtd_member_asset('css/auth.css')); ?>">
</head>
<body class="m7-turnstile-page">
<?php echo svtd_auth_card('page', $state); ?>
<script src="<?php echo esc_url(svtd_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
