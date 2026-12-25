<?php

defined('ABSPATH') || exit;

function skpr_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'skpr-access-' . str_replace(array('skpr_auth_', '_'), array('', '-'), $name);
    return '<div class="skpr-access-field"><label for="' . esc_attr($id) . '">' . esc_html(skpr_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="skpr-access-eye" type="button" data-skpr-auth-eye aria-label="' . esc_attr(skpr_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(skpr_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="skpr-access-hint">' . esc_html(skpr_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function skpr_auth_passwords(string $first, string $second): string
{
    return skpr_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . skpr_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function skpr_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(skpr_auth_url($view)) . '" data-skpr-auth-go="' . esc_attr($view) . '">' . esc_html(skpr_auth_text($label)) . '</a>';
}

function skpr_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="skpr-access-foot">' . esc_html(skpr_auth_text($text)) . ' ' . skpr_auth_go($view, $label) . '</p>';
}

function skpr_auth_other(string $view, string $label): string
{
    return '<p class="skpr-access-or"><span>' . esc_html(skpr_auth_text('or')) . '</span></p>' . skpr_auth_go($view, $label, 'skpr-access-ghost');
}

function skpr_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(skpr_auth_text($label)) . '</a>';
        }
    }
    return '<label class="skpr-access-agree"><input type="checkbox" name="skpr_auth_agree" value="1" required><span>' . esc_html(skpr_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(skpr_auth_text('and')) . ' ', $links) . '</span></label>';
}

function skpr_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="skpr-access-form" method="post" action="' . esc_url(skpr_auth_url($view)) . '"' . ($otp !== '' ? ' data-skpr-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="skpr_auth_nonce" value="' . esc_attr(wp_create_nonce('skpr_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="skpr-access-btn" type="submit">' . esc_html(skpr_auth_text($button)) . '</button></form>';
}

function skpr_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="skpr-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="skpr-access-panel" data-skpr-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="skpr-access-title">' . esc_html(skpr_auth_text($view . '_title')) . '</h1>'
        . '<p class="skpr-access-lead">' . esc_html(skpr_auth_text($view . '_lead')) . '</p>'
        . '<div data-skpr-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function skpr_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return skpr_auth_panel('setpass', $state, skpr_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . skpr_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => skpr_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-skpr-auth-email');
    $login = skpr_auth_form('login', $state, skpr_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . skpr_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="skpr-access-row"><label class="skpr-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(skpr_auth_text('remember')) . '</span></label>' . skpr_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . skpr_auth_other('code', 'code_title')
        . skpr_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? skpr_auth_form('register', $state, skpr_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . skpr_auth_passwords('skpr_auth_pass', 'skpr_auth_pass2') . skpr_auth_agree(), 'register_button', 'register')
        : '<p class="skpr-access-alert">' . esc_html(skpr_auth_text('registration_closed')) . '</p>';
    $code = '<form class="skpr-access-form" data-skpr-auth-code novalidate>'
        . '<p class="skpr-access-sent">' . esc_html(skpr_auth_text('otp_to')) . ' <b data-skpr-auth-to></b></p>'
        . '<input class="skpr-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(skpr_auth_text('otp_label')) . '">'
        . '<p class="skpr-access-note" data-skpr-auth-note role="status"></p>'
        . '<button class="skpr-access-btn" type="submit">' . esc_html(skpr_auth_text('otp_button')) . '</button>'
        . '<p class="skpr-access-row"><button class="skpr-access-text" type="button" data-skpr-auth-back>' . esc_html(skpr_auth_text('otp_back')) . '</button>'
        . '<button class="skpr-access-text" type="button" data-skpr-auth-resend>' . esc_html(skpr_auth_text('resend')) . '</button></p></form>';
    return skpr_auth_panel('login', $state, $login)
        . skpr_auth_panel('register', $state, $register . skpr_auth_foot('have_account', 'login', 'login_now'))
        . skpr_auth_panel('code', $state, skpr_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . skpr_auth_other('login', 'with_password') . skpr_auth_foot('no_account', 'register', 'register_now'))
        . skpr_auth_panel('lost', $state, skpr_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . skpr_auth_foot('remembered', 'login', 'login_now'))
        . skpr_auth_panel('otp', $state, $code);
}

function skpr_auth_brand(): string
{
    $brand = skpr_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="skpr-access-brand">' . $brand . '</div>';
}

function skpr_auth_close(string $mode): string
{
    return '<a class="skpr-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-skpr-auth-close' : '') . ' aria-label="' . esc_attr(skpr_auth_text('close')) . '">&times;</a>';
}

function skpr_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = skpr_auth_text($key);
    }
    $colors = '--skpr-auth-c:' . skpr_member_look('brand') . ';--skpr-auth-h:' . skpr_member_look('header') . ';--skpr-auth-a:' . skpr_member_look('accent');
    return '<div class="skpr-access skpr-access-mode-' . esc_attr($mode) . '" data-skpr-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SKPR_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-skpr-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="skpr-access-shade"' . ($mode === 'popup' ? ' data-skpr-auth-close' : '') . '></div>'
        . skpr_auth_frame($mode, skpr_auth_panels($state))
        . '</div>';
}

function skpr_auth_page(array $state): void
{
    if (skpr_pretty_enabled()) {
        ob_start('skpr_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(skpr_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php skpr_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SKPR_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(skpr_member_asset('css/auth.css')); ?>">
</head>
<body class="skpr-access-page">
<?php echo skpr_auth_card('page', $state); ?>
<script src="<?php echo esc_url(skpr_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
