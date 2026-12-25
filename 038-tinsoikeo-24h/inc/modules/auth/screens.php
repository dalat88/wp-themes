<?php

defined('ABSPATH') || exit;

function tsh_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'tsh-access-' . str_replace(array('tsh_auth_', '_'), array('', '-'), $name);
    return '<div class="tsh-access-field"><label for="' . esc_attr($id) . '">' . esc_html(tsh_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="tsh-access-eye" type="button" data-tsh-auth-eye aria-label="' . esc_attr(tsh_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(tsh_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="tsh-access-hint">' . esc_html(tsh_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function tsh_auth_passwords(string $first, string $second): string
{
    return tsh_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . tsh_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function tsh_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(tsh_auth_url($view)) . '" data-tsh-auth-go="' . esc_attr($view) . '">' . esc_html(tsh_auth_text($label)) . '</a>';
}

function tsh_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="tsh-access-foot">' . esc_html(tsh_auth_text($text)) . ' ' . tsh_auth_go($view, $label) . '</p>';
}

function tsh_auth_other(string $view, string $label): string
{
    return '<p class="tsh-access-or"><span>' . esc_html(tsh_auth_text('or')) . '</span></p>' . tsh_auth_go($view, $label, 'tsh-access-ghost');
}

function tsh_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(tsh_auth_text($label)) . '</a>';
        }
    }
    return '<label class="tsh-access-agree"><input type="checkbox" name="tsh_auth_agree" value="1" required><span>' . esc_html(tsh_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(tsh_auth_text('and')) . ' ', $links) . '</span></label>';
}

function tsh_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="tsh-access-form" method="post" action="' . esc_url(tsh_auth_url($view)) . '"' . ($otp !== '' ? ' data-tsh-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="tsh_auth_nonce" value="' . esc_attr(wp_create_nonce('tsh_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="tsh-access-btn" type="submit">' . esc_html(tsh_auth_text($button)) . '</button></form>';
}

function tsh_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="tsh-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="tsh-access-panel" data-tsh-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="tsh-access-title">' . esc_html(tsh_auth_text($view . '_title')) . '</h1>'
        . '<p class="tsh-access-lead">' . esc_html(tsh_auth_text($view . '_lead')) . '</p>'
        . '<div data-tsh-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function tsh_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return tsh_auth_panel('setpass', $state, tsh_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . tsh_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => tsh_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-tsh-auth-email');
    $login = tsh_auth_form('login', $state, tsh_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . tsh_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="tsh-access-row"><label class="tsh-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(tsh_auth_text('remember')) . '</span></label>' . tsh_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . tsh_auth_other('code', 'code_title')
        . tsh_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? tsh_auth_form('register', $state, tsh_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . tsh_auth_passwords('tsh_auth_pass', 'tsh_auth_pass2') . tsh_auth_agree(), 'register_button', 'register')
        : '<p class="tsh-access-alert">' . esc_html(tsh_auth_text('registration_closed')) . '</p>';
    $code = '<form class="tsh-access-form" data-tsh-auth-code novalidate>'
        . '<p class="tsh-access-sent">' . esc_html(tsh_auth_text('otp_to')) . ' <b data-tsh-auth-to></b></p>'
        . '<input class="tsh-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(tsh_auth_text('otp_label')) . '">'
        . '<p class="tsh-access-note" data-tsh-auth-note role="status"></p>'
        . '<button class="tsh-access-btn" type="submit">' . esc_html(tsh_auth_text('otp_button')) . '</button>'
        . '<p class="tsh-access-row"><button class="tsh-access-text" type="button" data-tsh-auth-back>' . esc_html(tsh_auth_text('otp_back')) . '</button>'
        . '<button class="tsh-access-text" type="button" data-tsh-auth-resend>' . esc_html(tsh_auth_text('resend')) . '</button></p></form>';
    return tsh_auth_panel('login', $state, $login)
        . tsh_auth_panel('register', $state, $register . tsh_auth_foot('have_account', 'login', 'login_now'))
        . tsh_auth_panel('code', $state, tsh_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . tsh_auth_other('login', 'with_password') . tsh_auth_foot('no_account', 'register', 'register_now'))
        . tsh_auth_panel('lost', $state, tsh_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . tsh_auth_foot('remembered', 'login', 'login_now'))
        . tsh_auth_panel('otp', $state, $code);
}

function tsh_auth_brand(): string
{
    $brand = tsh_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="tsh-access-brand">' . $brand . '</div>';
}

function tsh_auth_close(string $mode): string
{
    return '<a class="tsh-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-tsh-auth-close' : '') . ' aria-label="' . esc_attr(tsh_auth_text('close')) . '">&times;</a>';
}

function tsh_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = tsh_auth_text($key);
    }
    $colors = '--tsh-auth-c:' . tsh_member_look('brand') . ';--tsh-auth-h:' . tsh_member_look('header') . ';--tsh-auth-a:' . tsh_member_look('accent');
    return '<div class="tsh-access tsh-access-mode-' . esc_attr($mode) . '" data-tsh-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(TSH_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-tsh-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="tsh-access-shade"' . ($mode === 'popup' ? ' data-tsh-auth-close' : '') . '></div>'
        . tsh_auth_frame($mode, tsh_auth_panels($state))
        . '</div>';
}

function tsh_auth_page(array $state): void
{
    if (tsh_pretty_enabled()) {
        ob_start('tsh_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(tsh_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php tsh_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(TSH_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(tsh_member_asset('css/auth.css')); ?>">
</head>
<body class="tsh-access-page">
<?php echo tsh_auth_card('page', $state); ?>
<script src="<?php echo esc_url(tsh_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
