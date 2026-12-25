<?php

defined('ABSPATH') || exit;

function bdl_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bdl-lockbox-' . str_replace(array('bdl_auth_', '_'), array('', '-'), $name);
    return '<div class="bdl-lockbox-field"><label for="' . esc_attr($id) . '">' . esc_html(bdl_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bdl-lockbox-eye" type="button" data-bdl-auth-eye aria-label="' . esc_attr(bdl_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bdl_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bdl-lockbox-hint">' . esc_html(bdl_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bdl_auth_passwords(string $first, string $second): string
{
    return bdl_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bdl_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bdl_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bdl_auth_url($view)) . '" data-bdl-auth-go="' . esc_attr($view) . '">' . esc_html(bdl_auth_text($label)) . '</a>';
}

function bdl_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bdl-lockbox-foot">' . esc_html(bdl_auth_text($text)) . ' ' . bdl_auth_go($view, $label) . '</p>';
}

function bdl_auth_other(string $view, string $label): string
{
    return '<p class="bdl-lockbox-or"><span>' . esc_html(bdl_auth_text('or')) . '</span></p>' . bdl_auth_go($view, $label, 'bdl-lockbox-ghost');
}

function bdl_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bdl_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bdl-lockbox-agree"><input type="checkbox" name="bdl_auth_agree" value="1" required><span>' . esc_html(bdl_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bdl_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bdl_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bdl-lockbox-form" method="post" action="' . esc_url(bdl_auth_url($view)) . '"' . ($otp !== '' ? ' data-bdl-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bdl_auth_nonce" value="' . esc_attr(wp_create_nonce('bdl_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bdl-lockbox-btn" type="submit">' . esc_html(bdl_auth_text($button)) . '</button></form>';
}

function bdl_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bdl-lockbox-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bdl-lockbox-panel" data-bdl-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bdl-lockbox-title">' . esc_html(bdl_auth_text($view . '_title')) . '</h1>'
        . '<p class="bdl-lockbox-lead">' . esc_html(bdl_auth_text($view . '_lead')) . '</p>'
        . '<div data-bdl-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bdl_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bdl_auth_panel('setpass', $state, bdl_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bdl_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bdl_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bdl-auth-email');
    $login = bdl_auth_form('login', $state, bdl_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bdl_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bdl-lockbox-row"><label class="bdl-lockbox-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bdl_auth_text('remember')) . '</span></label>' . bdl_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bdl_auth_other('code', 'code_title')
        . bdl_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bdl_auth_form('register', $state, bdl_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bdl_auth_passwords('bdl_auth_pass', 'bdl_auth_pass2') . bdl_auth_agree(), 'register_button', 'register')
        : '<p class="bdl-lockbox-alert">' . esc_html(bdl_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bdl-lockbox-form" data-bdl-auth-code novalidate>'
        . '<p class="bdl-lockbox-sent">' . esc_html(bdl_auth_text('otp_to')) . ' <b data-bdl-auth-to></b></p>'
        . '<input class="bdl-lockbox-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bdl_auth_text('otp_label')) . '">'
        . '<p class="bdl-lockbox-note" data-bdl-auth-note role="status"></p>'
        . '<button class="bdl-lockbox-btn" type="submit">' . esc_html(bdl_auth_text('otp_button')) . '</button>'
        . '<p class="bdl-lockbox-row"><button class="bdl-lockbox-text" type="button" data-bdl-auth-back>' . esc_html(bdl_auth_text('otp_back')) . '</button>'
        . '<button class="bdl-lockbox-text" type="button" data-bdl-auth-resend>' . esc_html(bdl_auth_text('resend')) . '</button></p></form>';
    return bdl_auth_panel('login', $state, $login)
        . bdl_auth_panel('register', $state, $register . bdl_auth_foot('have_account', 'login', 'login_now'))
        . bdl_auth_panel('code', $state, bdl_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bdl_auth_other('login', 'with_password') . bdl_auth_foot('no_account', 'register', 'register_now'))
        . bdl_auth_panel('lost', $state, bdl_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bdl_auth_foot('remembered', 'login', 'login_now'))
        . bdl_auth_panel('otp', $state, $code);
}

function bdl_auth_brand(): string
{
    $brand = bdl_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bdl-lockbox-brand">' . $brand . '</div>';
}

function bdl_auth_close(string $mode): string
{
    return '<a class="bdl-lockbox-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bdl-auth-close' : '') . ' aria-label="' . esc_attr(bdl_auth_text('close')) . '">&times;</a>';
}

function bdl_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bdl_auth_text($key);
    }
    $colors = '--bdl-auth-c:' . bdl_member_look('brand') . ';--bdl-auth-h:' . bdl_member_look('header') . ';--bdl-auth-a:' . bdl_member_look('accent');
    return '<div class="bdl-lockbox bdl-lockbox-mode-' . esc_attr($mode) . '" data-bdl-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BDL_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bdl-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bdl-lockbox-shade"' . ($mode === 'popup' ? ' data-bdl-auth-close' : '') . '></div>'
        . bdl_auth_frame($mode, bdl_auth_panels($state))
        . '</div>';
}

function bdl_auth_page(array $state): void
{
    if (bdl_pretty_enabled()) {
        ob_start('bdl_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bdl_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bdl_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BDL_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bdl_member_asset('css/auth.css')); ?>">
</head>
<body class="bdl-lockbox-page">
<?php echo bdl_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bdl_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
