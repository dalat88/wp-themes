<?php

defined('ABSPATH') || exit;

function sklv_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'sklv-gateway-' . str_replace(array('sklv_auth_', '_'), array('', '-'), $name);
    return '<div class="sklv-gateway-field"><label for="' . esc_attr($id) . '">' . esc_html(sklv_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="sklv-gateway-eye" type="button" data-sklv-auth-eye aria-label="' . esc_attr(sklv_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(sklv_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="sklv-gateway-hint">' . esc_html(sklv_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function sklv_auth_passwords(string $first, string $second): string
{
    return sklv_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . sklv_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function sklv_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(sklv_auth_url($view)) . '" data-sklv-auth-go="' . esc_attr($view) . '">' . esc_html(sklv_auth_text($label)) . '</a>';
}

function sklv_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="sklv-gateway-foot">' . esc_html(sklv_auth_text($text)) . ' ' . sklv_auth_go($view, $label) . '</p>';
}

function sklv_auth_other(string $view, string $label): string
{
    return '<p class="sklv-gateway-or"><span>' . esc_html(sklv_auth_text('or')) . '</span></p>' . sklv_auth_go($view, $label, 'sklv-gateway-ghost');
}

function sklv_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(sklv_auth_text($label)) . '</a>';
        }
    }
    return '<label class="sklv-gateway-agree"><input type="checkbox" name="sklv_auth_agree" value="1" required><span>' . esc_html(sklv_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(sklv_auth_text('and')) . ' ', $links) . '</span></label>';
}

function sklv_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="sklv-gateway-form" method="post" action="' . esc_url(sklv_auth_url($view)) . '"' . ($otp !== '' ? ' data-sklv-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="sklv_auth_nonce" value="' . esc_attr(wp_create_nonce('sklv_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="sklv-gateway-btn" type="submit">' . esc_html(sklv_auth_text($button)) . '</button></form>';
}

function sklv_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="sklv-gateway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="sklv-gateway-panel" data-sklv-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="sklv-gateway-title">' . esc_html(sklv_auth_text($view . '_title')) . '</h1>'
        . '<p class="sklv-gateway-lead">' . esc_html(sklv_auth_text($view . '_lead')) . '</p>'
        . '<div data-sklv-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function sklv_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return sklv_auth_panel('setpass', $state, sklv_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . sklv_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => sklv_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-sklv-auth-email');
    $login = sklv_auth_form('login', $state, sklv_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . sklv_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="sklv-gateway-row"><label class="sklv-gateway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(sklv_auth_text('remember')) . '</span></label>' . sklv_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . sklv_auth_other('code', 'code_title')
        . sklv_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? sklv_auth_form('register', $state, sklv_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . sklv_auth_passwords('sklv_auth_pass', 'sklv_auth_pass2') . sklv_auth_agree(), 'register_button', 'register')
        : '<p class="sklv-gateway-alert">' . esc_html(sklv_auth_text('registration_closed')) . '</p>';
    $code = '<form class="sklv-gateway-form" data-sklv-auth-code novalidate>'
        . '<p class="sklv-gateway-sent">' . esc_html(sklv_auth_text('otp_to')) . ' <b data-sklv-auth-to></b></p>'
        . '<input class="sklv-gateway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(sklv_auth_text('otp_label')) . '">'
        . '<p class="sklv-gateway-note" data-sklv-auth-note role="status"></p>'
        . '<button class="sklv-gateway-btn" type="submit">' . esc_html(sklv_auth_text('otp_button')) . '</button>'
        . '<p class="sklv-gateway-row"><button class="sklv-gateway-text" type="button" data-sklv-auth-back>' . esc_html(sklv_auth_text('otp_back')) . '</button>'
        . '<button class="sklv-gateway-text" type="button" data-sklv-auth-resend>' . esc_html(sklv_auth_text('resend')) . '</button></p></form>';
    return sklv_auth_panel('login', $state, $login)
        . sklv_auth_panel('register', $state, $register . sklv_auth_foot('have_account', 'login', 'login_now'))
        . sklv_auth_panel('code', $state, sklv_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . sklv_auth_other('login', 'with_password') . sklv_auth_foot('no_account', 'register', 'register_now'))
        . sklv_auth_panel('lost', $state, sklv_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . sklv_auth_foot('remembered', 'login', 'login_now'))
        . sklv_auth_panel('otp', $state, $code);
}

function sklv_auth_brand(): string
{
    $brand = sklv_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="sklv-gateway-brand">' . $brand . '</div>';
}

function sklv_auth_close(string $mode): string
{
    return '<a class="sklv-gateway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-sklv-auth-close' : '') . ' aria-label="' . esc_attr(sklv_auth_text('close')) . '">&times;</a>';
}

function sklv_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = sklv_auth_text($key);
    }
    $colors = '--sklv-auth-c:' . sklv_member_look('brand') . ';--sklv-auth-h:' . sklv_member_look('header') . ';--sklv-auth-a:' . sklv_member_look('accent');
    return '<div class="sklv-gateway sklv-gateway-mode-' . esc_attr($mode) . '" data-sklv-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SKLV_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-sklv-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="sklv-gateway-shade"' . ($mode === 'popup' ? ' data-sklv-auth-close' : '') . '></div>'
        . sklv_auth_frame($mode, sklv_auth_panels($state))
        . '</div>';
}

function sklv_auth_page(array $state): void
{
    if (sklv_pretty_enabled()) {
        ob_start('sklv_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(sklv_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php sklv_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SKLV_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(sklv_member_asset('css/auth.css')); ?>">
</head>
<body class="sklv-gateway-page">
<?php echo sklv_auth_card('page', $state); ?>
<script src="<?php echo esc_url(sklv_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
