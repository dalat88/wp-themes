<?php

defined('ABSPATH') || exit;

function skgd_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'skgd-turnstile-' . str_replace(array('skgd_auth_', '_'), array('', '-'), $name);
    return '<div class="skgd-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(skgd_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="skgd-turnstile-eye" type="button" data-skgd-auth-eye aria-label="' . esc_attr(skgd_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(skgd_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="skgd-turnstile-hint">' . esc_html(skgd_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function skgd_auth_passwords(string $first, string $second): string
{
    return skgd_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . skgd_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function skgd_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(skgd_auth_url($view)) . '" data-skgd-auth-go="' . esc_attr($view) . '">' . esc_html(skgd_auth_text($label)) . '</a>';
}

function skgd_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="skgd-turnstile-foot">' . esc_html(skgd_auth_text($text)) . ' ' . skgd_auth_go($view, $label) . '</p>';
}

function skgd_auth_other(string $view, string $label): string
{
    return '<p class="skgd-turnstile-or"><span>' . esc_html(skgd_auth_text('or')) . '</span></p>' . skgd_auth_go($view, $label, 'skgd-turnstile-ghost');
}

function skgd_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(skgd_auth_text($label)) . '</a>';
        }
    }
    return '<label class="skgd-turnstile-agree"><input type="checkbox" name="skgd_auth_agree" value="1" required><span>' . esc_html(skgd_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(skgd_auth_text('and')) . ' ', $links) . '</span></label>';
}

function skgd_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="skgd-turnstile-form" method="post" action="' . esc_url(skgd_auth_url($view)) . '"' . ($otp !== '' ? ' data-skgd-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="skgd_auth_nonce" value="' . esc_attr(wp_create_nonce('skgd_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="skgd-turnstile-btn" type="submit">' . esc_html(skgd_auth_text($button)) . '</button></form>';
}

function skgd_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="skgd-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="skgd-turnstile-panel" data-skgd-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="skgd-turnstile-title">' . esc_html(skgd_auth_text($view . '_title')) . '</h1>'
        . '<p class="skgd-turnstile-lead">' . esc_html(skgd_auth_text($view . '_lead')) . '</p>'
        . '<div data-skgd-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function skgd_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return skgd_auth_panel('setpass', $state, skgd_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . skgd_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => skgd_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-skgd-auth-email');
    $login = skgd_auth_form('login', $state, skgd_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . skgd_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="skgd-turnstile-row"><label class="skgd-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(skgd_auth_text('remember')) . '</span></label>' . skgd_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . skgd_auth_other('code', 'code_title')
        . skgd_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? skgd_auth_form('register', $state, skgd_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . skgd_auth_passwords('skgd_auth_pass', 'skgd_auth_pass2') . skgd_auth_agree(), 'register_button', 'register')
        : '<p class="skgd-turnstile-alert">' . esc_html(skgd_auth_text('registration_closed')) . '</p>';
    $code = '<form class="skgd-turnstile-form" data-skgd-auth-code novalidate>'
        . '<p class="skgd-turnstile-sent">' . esc_html(skgd_auth_text('otp_to')) . ' <b data-skgd-auth-to></b></p>'
        . '<input class="skgd-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(skgd_auth_text('otp_label')) . '">'
        . '<p class="skgd-turnstile-note" data-skgd-auth-note role="status"></p>'
        . '<button class="skgd-turnstile-btn" type="submit">' . esc_html(skgd_auth_text('otp_button')) . '</button>'
        . '<p class="skgd-turnstile-row"><button class="skgd-turnstile-text" type="button" data-skgd-auth-back>' . esc_html(skgd_auth_text('otp_back')) . '</button>'
        . '<button class="skgd-turnstile-text" type="button" data-skgd-auth-resend>' . esc_html(skgd_auth_text('resend')) . '</button></p></form>';
    return skgd_auth_panel('login', $state, $login)
        . skgd_auth_panel('register', $state, $register . skgd_auth_foot('have_account', 'login', 'login_now'))
        . skgd_auth_panel('code', $state, skgd_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . skgd_auth_other('login', 'with_password') . skgd_auth_foot('no_account', 'register', 'register_now'))
        . skgd_auth_panel('lost', $state, skgd_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . skgd_auth_foot('remembered', 'login', 'login_now'))
        . skgd_auth_panel('otp', $state, $code);
}

function skgd_auth_brand(): string
{
    $brand = skgd_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="skgd-turnstile-brand">' . $brand . '</div>';
}

function skgd_auth_close(string $mode): string
{
    return '<a class="skgd-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-skgd-auth-close' : '') . ' aria-label="' . esc_attr(skgd_auth_text('close')) . '">&times;</a>';
}

function skgd_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = skgd_auth_text($key);
    }
    $colors = '--skgd-auth-c:' . skgd_member_look('brand') . ';--skgd-auth-h:' . skgd_member_look('header') . ';--skgd-auth-a:' . skgd_member_look('accent');
    return '<div class="skgd-turnstile skgd-turnstile-mode-' . esc_attr($mode) . '" data-skgd-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SKGD_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-skgd-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="skgd-turnstile-shade"' . ($mode === 'popup' ? ' data-skgd-auth-close' : '') . '></div>'
        . skgd_auth_frame($mode, skgd_auth_panels($state))
        . '</div>';
}

function skgd_auth_page(array $state): void
{
    if (skgd_pretty_enabled()) {
        ob_start('skgd_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(skgd_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php skgd_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SKGD_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(skgd_member_asset('css/auth.css')); ?>">
</head>
<body class="skgd-turnstile-page">
<?php echo skgd_auth_card('page', $state); ?>
<script src="<?php echo esc_url(skgd_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
