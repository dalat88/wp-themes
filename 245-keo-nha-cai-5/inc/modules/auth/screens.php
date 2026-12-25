<?php

defined('ABSPATH') || exit;

function kni_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'kni-checkpoint-' . str_replace(array('kni_auth_', '_'), array('', '-'), $name);
    return '<div class="kni-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(kni_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="kni-checkpoint-eye" type="button" data-kni-auth-eye aria-label="' . esc_attr(kni_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(kni_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="kni-checkpoint-hint">' . esc_html(kni_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function kni_auth_passwords(string $first, string $second): string
{
    return kni_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . kni_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function kni_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(kni_auth_url($view)) . '" data-kni-auth-go="' . esc_attr($view) . '">' . esc_html(kni_auth_text($label)) . '</a>';
}

function kni_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="kni-checkpoint-foot">' . esc_html(kni_auth_text($text)) . ' ' . kni_auth_go($view, $label) . '</p>';
}

function kni_auth_other(string $view, string $label): string
{
    return '<p class="kni-checkpoint-or"><span>' . esc_html(kni_auth_text('or')) . '</span></p>' . kni_auth_go($view, $label, 'kni-checkpoint-ghost');
}

function kni_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(kni_auth_text($label)) . '</a>';
        }
    }
    return '<label class="kni-checkpoint-agree"><input type="checkbox" name="kni_auth_agree" value="1" required><span>' . esc_html(kni_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(kni_auth_text('and')) . ' ', $links) . '</span></label>';
}

function kni_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="kni-checkpoint-form" method="post" action="' . esc_url(kni_auth_url($view)) . '"' . ($otp !== '' ? ' data-kni-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="kni_auth_nonce" value="' . esc_attr(wp_create_nonce('kni_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="kni-checkpoint-btn" type="submit">' . esc_html(kni_auth_text($button)) . '</button></form>';
}

function kni_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="kni-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="kni-checkpoint-panel" data-kni-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="kni-checkpoint-title">' . esc_html(kni_auth_text($view . '_title')) . '</h1>'
        . '<p class="kni-checkpoint-lead">' . esc_html(kni_auth_text($view . '_lead')) . '</p>'
        . '<div data-kni-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function kni_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return kni_auth_panel('setpass', $state, kni_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . kni_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => kni_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-kni-auth-email');
    $login = kni_auth_form('login', $state, kni_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . kni_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="kni-checkpoint-row"><label class="kni-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(kni_auth_text('remember')) . '</span></label>' . kni_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . kni_auth_other('code', 'code_title')
        . kni_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? kni_auth_form('register', $state, kni_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . kni_auth_passwords('kni_auth_pass', 'kni_auth_pass2') . kni_auth_agree(), 'register_button', 'register')
        : '<p class="kni-checkpoint-alert">' . esc_html(kni_auth_text('registration_closed')) . '</p>';
    $code = '<form class="kni-checkpoint-form" data-kni-auth-code novalidate>'
        . '<p class="kni-checkpoint-sent">' . esc_html(kni_auth_text('otp_to')) . ' <b data-kni-auth-to></b></p>'
        . '<input class="kni-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(kni_auth_text('otp_label')) . '">'
        . '<p class="kni-checkpoint-note" data-kni-auth-note role="status"></p>'
        . '<button class="kni-checkpoint-btn" type="submit">' . esc_html(kni_auth_text('otp_button')) . '</button>'
        . '<p class="kni-checkpoint-row"><button class="kni-checkpoint-text" type="button" data-kni-auth-back>' . esc_html(kni_auth_text('otp_back')) . '</button>'
        . '<button class="kni-checkpoint-text" type="button" data-kni-auth-resend>' . esc_html(kni_auth_text('resend')) . '</button></p></form>';
    return kni_auth_panel('login', $state, $login)
        . kni_auth_panel('register', $state, $register . kni_auth_foot('have_account', 'login', 'login_now'))
        . kni_auth_panel('code', $state, kni_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . kni_auth_other('login', 'with_password') . kni_auth_foot('no_account', 'register', 'register_now'))
        . kni_auth_panel('lost', $state, kni_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . kni_auth_foot('remembered', 'login', 'login_now'))
        . kni_auth_panel('otp', $state, $code);
}

function kni_auth_brand(): string
{
    $brand = kni_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="kni-checkpoint-brand">' . $brand . '</div>';
}

function kni_auth_close(string $mode): string
{
    return '<a class="kni-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-kni-auth-close' : '') . ' aria-label="' . esc_attr(kni_auth_text('close')) . '">&times;</a>';
}

function kni_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = kni_auth_text($key);
    }
    $colors = '--kni-auth-c:' . kni_member_look('brand') . ';--kni-auth-h:' . kni_member_look('header') . ';--kni-auth-a:' . kni_member_look('accent');
    return '<div class="kni-checkpoint kni-checkpoint-mode-' . esc_attr($mode) . '" data-kni-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(KNI_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-kni-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="kni-checkpoint-shade"' . ($mode === 'popup' ? ' data-kni-auth-close' : '') . '></div>'
        . kni_auth_frame($mode, kni_auth_panels($state))
        . '</div>';
}

function kni_auth_page(array $state): void
{
    if (kni_pretty_enabled()) {
        ob_start('kni_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(kni_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php kni_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(KNI_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(kni_member_asset('css/auth.css')); ?>">
</head>
<body class="kni-checkpoint-page">
<?php echo kni_auth_card('page', $state); ?>
<script src="<?php echo esc_url(kni_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
