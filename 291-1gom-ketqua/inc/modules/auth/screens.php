<?php

defined('ABSPATH') || exit;

function gokq_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'gokq-turnstile-' . str_replace(array('gokq_auth_', '_'), array('', '-'), $name);
    return '<div class="gokq-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(gokq_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="gokq-turnstile-eye" type="button" data-gokq-auth-eye aria-label="' . esc_attr(gokq_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(gokq_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="gokq-turnstile-hint">' . esc_html(gokq_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function gokq_auth_passwords(string $first, string $second): string
{
    return gokq_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . gokq_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function gokq_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(gokq_auth_url($view)) . '" data-gokq-auth-go="' . esc_attr($view) . '">' . esc_html(gokq_auth_text($label)) . '</a>';
}

function gokq_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="gokq-turnstile-foot">' . esc_html(gokq_auth_text($text)) . ' ' . gokq_auth_go($view, $label) . '</p>';
}

function gokq_auth_other(string $view, string $label): string
{
    return '<p class="gokq-turnstile-or"><span>' . esc_html(gokq_auth_text('or')) . '</span></p>' . gokq_auth_go($view, $label, 'gokq-turnstile-ghost');
}

function gokq_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(gokq_auth_text($label)) . '</a>';
        }
    }
    return '<label class="gokq-turnstile-agree"><input type="checkbox" name="gokq_auth_agree" value="1" required><span>' . esc_html(gokq_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(gokq_auth_text('and')) . ' ', $links) . '</span></label>';
}

function gokq_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="gokq-turnstile-form" method="post" action="' . esc_url(gokq_auth_url($view)) . '"' . ($otp !== '' ? ' data-gokq-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="gokq_auth_nonce" value="' . esc_attr(wp_create_nonce('gokq_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="gokq-turnstile-btn" type="submit">' . esc_html(gokq_auth_text($button)) . '</button></form>';
}

function gokq_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="gokq-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="gokq-turnstile-panel" data-gokq-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="gokq-turnstile-title">' . esc_html(gokq_auth_text($view . '_title')) . '</h1>'
        . '<p class="gokq-turnstile-lead">' . esc_html(gokq_auth_text($view . '_lead')) . '</p>'
        . '<div data-gokq-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function gokq_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return gokq_auth_panel('setpass', $state, gokq_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . gokq_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => gokq_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-gokq-auth-email');
    $login = gokq_auth_form('login', $state, gokq_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . gokq_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="gokq-turnstile-row"><label class="gokq-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(gokq_auth_text('remember')) . '</span></label>' . gokq_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . gokq_auth_other('code', 'code_title')
        . gokq_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? gokq_auth_form('register', $state, gokq_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . gokq_auth_passwords('gokq_auth_pass', 'gokq_auth_pass2') . gokq_auth_agree(), 'register_button', 'register')
        : '<p class="gokq-turnstile-alert">' . esc_html(gokq_auth_text('registration_closed')) . '</p>';
    $code = '<form class="gokq-turnstile-form" data-gokq-auth-code novalidate>'
        . '<p class="gokq-turnstile-sent">' . esc_html(gokq_auth_text('otp_to')) . ' <b data-gokq-auth-to></b></p>'
        . '<input class="gokq-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(gokq_auth_text('otp_label')) . '">'
        . '<p class="gokq-turnstile-note" data-gokq-auth-note role="status"></p>'
        . '<button class="gokq-turnstile-btn" type="submit">' . esc_html(gokq_auth_text('otp_button')) . '</button>'
        . '<p class="gokq-turnstile-row"><button class="gokq-turnstile-text" type="button" data-gokq-auth-back>' . esc_html(gokq_auth_text('otp_back')) . '</button>'
        . '<button class="gokq-turnstile-text" type="button" data-gokq-auth-resend>' . esc_html(gokq_auth_text('resend')) . '</button></p></form>';
    return gokq_auth_panel('login', $state, $login)
        . gokq_auth_panel('register', $state, $register . gokq_auth_foot('have_account', 'login', 'login_now'))
        . gokq_auth_panel('code', $state, gokq_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . gokq_auth_other('login', 'with_password') . gokq_auth_foot('no_account', 'register', 'register_now'))
        . gokq_auth_panel('lost', $state, gokq_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . gokq_auth_foot('remembered', 'login', 'login_now'))
        . gokq_auth_panel('otp', $state, $code);
}

function gokq_auth_brand(): string
{
    $brand = gokq_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="gokq-turnstile-brand">' . $brand . '</div>';
}

function gokq_auth_close(string $mode): string
{
    return '<a class="gokq-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-gokq-auth-close' : '') . ' aria-label="' . esc_attr(gokq_auth_text('close')) . '">&times;</a>';
}

function gokq_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = gokq_auth_text($key);
    }
    $colors = '--gokq-auth-c:' . gokq_member_look('brand') . ';--gokq-auth-h:' . gokq_member_look('header') . ';--gokq-auth-a:' . gokq_member_look('accent');
    return '<div class="gokq-turnstile gokq-turnstile-mode-' . esc_attr($mode) . '" data-gokq-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GOKQ_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-gokq-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="gokq-turnstile-shade"' . ($mode === 'popup' ? ' data-gokq-auth-close' : '') . '></div>'
        . gokq_auth_frame($mode, gokq_auth_panels($state))
        . '</div>';
}

function gokq_auth_page(array $state): void
{
    if (gokq_pretty_enabled()) {
        ob_start('gokq_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(gokq_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php gokq_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GOKQ_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(gokq_member_asset('css/auth.css')); ?>">
</head>
<body class="gokq-turnstile-page">
<?php echo gokq_auth_card('page', $state); ?>
<script src="<?php echo esc_url(gokq_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
