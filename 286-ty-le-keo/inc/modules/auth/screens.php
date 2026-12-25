<?php

defined('ABSPATH') || exit;

function tyl_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'tyl-passport-' . str_replace(array('tyl_auth_', '_'), array('', '-'), $name);
    return '<div class="tyl-passport-field"><label for="' . esc_attr($id) . '">' . esc_html(tyl_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="tyl-passport-eye" type="button" data-tyl-auth-eye aria-label="' . esc_attr(tyl_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(tyl_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="tyl-passport-hint">' . esc_html(tyl_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function tyl_auth_passwords(string $first, string $second): string
{
    return tyl_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . tyl_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function tyl_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(tyl_auth_url($view)) . '" data-tyl-auth-go="' . esc_attr($view) . '">' . esc_html(tyl_auth_text($label)) . '</a>';
}

function tyl_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="tyl-passport-foot">' . esc_html(tyl_auth_text($text)) . ' ' . tyl_auth_go($view, $label) . '</p>';
}

function tyl_auth_other(string $view, string $label): string
{
    return '<p class="tyl-passport-or"><span>' . esc_html(tyl_auth_text('or')) . '</span></p>' . tyl_auth_go($view, $label, 'tyl-passport-ghost');
}

function tyl_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(tyl_auth_text($label)) . '</a>';
        }
    }
    return '<label class="tyl-passport-agree"><input type="checkbox" name="tyl_auth_agree" value="1" required><span>' . esc_html(tyl_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(tyl_auth_text('and')) . ' ', $links) . '</span></label>';
}

function tyl_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="tyl-passport-form" method="post" action="' . esc_url(tyl_auth_url($view)) . '"' . ($otp !== '' ? ' data-tyl-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="tyl_auth_nonce" value="' . esc_attr(wp_create_nonce('tyl_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="tyl-passport-btn" type="submit">' . esc_html(tyl_auth_text($button)) . '</button></form>';
}

function tyl_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="tyl-passport-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="tyl-passport-panel" data-tyl-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="tyl-passport-title">' . esc_html(tyl_auth_text($view . '_title')) . '</h1>'
        . '<p class="tyl-passport-lead">' . esc_html(tyl_auth_text($view . '_lead')) . '</p>'
        . '<div data-tyl-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function tyl_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return tyl_auth_panel('setpass', $state, tyl_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . tyl_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => tyl_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-tyl-auth-email');
    $login = tyl_auth_form('login', $state, tyl_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . tyl_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="tyl-passport-row"><label class="tyl-passport-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(tyl_auth_text('remember')) . '</span></label>' . tyl_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . tyl_auth_other('code', 'code_title')
        . tyl_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? tyl_auth_form('register', $state, tyl_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . tyl_auth_passwords('tyl_auth_pass', 'tyl_auth_pass2') . tyl_auth_agree(), 'register_button', 'register')
        : '<p class="tyl-passport-alert">' . esc_html(tyl_auth_text('registration_closed')) . '</p>';
    $code = '<form class="tyl-passport-form" data-tyl-auth-code novalidate>'
        . '<p class="tyl-passport-sent">' . esc_html(tyl_auth_text('otp_to')) . ' <b data-tyl-auth-to></b></p>'
        . '<input class="tyl-passport-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(tyl_auth_text('otp_label')) . '">'
        . '<p class="tyl-passport-note" data-tyl-auth-note role="status"></p>'
        . '<button class="tyl-passport-btn" type="submit">' . esc_html(tyl_auth_text('otp_button')) . '</button>'
        . '<p class="tyl-passport-row"><button class="tyl-passport-text" type="button" data-tyl-auth-back>' . esc_html(tyl_auth_text('otp_back')) . '</button>'
        . '<button class="tyl-passport-text" type="button" data-tyl-auth-resend>' . esc_html(tyl_auth_text('resend')) . '</button></p></form>';
    return tyl_auth_panel('login', $state, $login)
        . tyl_auth_panel('register', $state, $register . tyl_auth_foot('have_account', 'login', 'login_now'))
        . tyl_auth_panel('code', $state, tyl_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . tyl_auth_other('login', 'with_password') . tyl_auth_foot('no_account', 'register', 'register_now'))
        . tyl_auth_panel('lost', $state, tyl_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . tyl_auth_foot('remembered', 'login', 'login_now'))
        . tyl_auth_panel('otp', $state, $code);
}

function tyl_auth_brand(): string
{
    $brand = tyl_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="tyl-passport-brand">' . $brand . '</div>';
}

function tyl_auth_close(string $mode): string
{
    return '<a class="tyl-passport-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-tyl-auth-close' : '') . ' aria-label="' . esc_attr(tyl_auth_text('close')) . '">&times;</a>';
}

function tyl_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = tyl_auth_text($key);
    }
    $colors = '--tyl-auth-c:' . tyl_member_look('brand') . ';--tyl-auth-h:' . tyl_member_look('header') . ';--tyl-auth-a:' . tyl_member_look('accent');
    return '<div class="tyl-passport tyl-passport-mode-' . esc_attr($mode) . '" data-tyl-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(TYL_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-tyl-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="tyl-passport-shade"' . ($mode === 'popup' ? ' data-tyl-auth-close' : '') . '></div>'
        . tyl_auth_frame($mode, tyl_auth_panels($state))
        . '</div>';
}

function tyl_auth_page(array $state): void
{
    if (tyl_pretty_enabled()) {
        ob_start('tyl_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(tyl_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php tyl_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(TYL_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(tyl_member_asset('css/auth.css')); ?>">
</head>
<body class="tyl-passport-page">
<?php echo tyl_auth_card('page', $state); ?>
<script src="<?php echo esc_url(tyl_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
