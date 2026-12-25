<?php

defined('ABSPATH') || exit;

function bdlv_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bdlv-idcheck-' . str_replace(array('bdlv_auth_', '_'), array('', '-'), $name);
    return '<div class="bdlv-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(bdlv_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bdlv-idcheck-eye" type="button" data-bdlv-auth-eye aria-label="' . esc_attr(bdlv_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bdlv_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bdlv-idcheck-hint">' . esc_html(bdlv_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bdlv_auth_passwords(string $first, string $second): string
{
    return bdlv_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bdlv_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bdlv_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bdlv_auth_url($view)) . '" data-bdlv-auth-go="' . esc_attr($view) . '">' . esc_html(bdlv_auth_text($label)) . '</a>';
}

function bdlv_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bdlv-idcheck-foot">' . esc_html(bdlv_auth_text($text)) . ' ' . bdlv_auth_go($view, $label) . '</p>';
}

function bdlv_auth_other(string $view, string $label): string
{
    return '<p class="bdlv-idcheck-or"><span>' . esc_html(bdlv_auth_text('or')) . '</span></p>' . bdlv_auth_go($view, $label, 'bdlv-idcheck-ghost');
}

function bdlv_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bdlv_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bdlv-idcheck-agree"><input type="checkbox" name="bdlv_auth_agree" value="1" required><span>' . esc_html(bdlv_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bdlv_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bdlv_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bdlv-idcheck-form" method="post" action="' . esc_url(bdlv_auth_url($view)) . '"' . ($otp !== '' ? ' data-bdlv-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bdlv_auth_nonce" value="' . esc_attr(wp_create_nonce('bdlv_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bdlv-idcheck-btn" type="submit">' . esc_html(bdlv_auth_text($button)) . '</button></form>';
}

function bdlv_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bdlv-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bdlv-idcheck-panel" data-bdlv-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bdlv-idcheck-title">' . esc_html(bdlv_auth_text($view . '_title')) . '</h1>'
        . '<p class="bdlv-idcheck-lead">' . esc_html(bdlv_auth_text($view . '_lead')) . '</p>'
        . '<div data-bdlv-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bdlv_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bdlv_auth_panel('setpass', $state, bdlv_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bdlv_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bdlv_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bdlv-auth-email');
    $login = bdlv_auth_form('login', $state, bdlv_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bdlv_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bdlv-idcheck-row"><label class="bdlv-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bdlv_auth_text('remember')) . '</span></label>' . bdlv_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bdlv_auth_other('code', 'code_title')
        . bdlv_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bdlv_auth_form('register', $state, bdlv_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bdlv_auth_passwords('bdlv_auth_pass', 'bdlv_auth_pass2') . bdlv_auth_agree(), 'register_button', 'register')
        : '<p class="bdlv-idcheck-alert">' . esc_html(bdlv_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bdlv-idcheck-form" data-bdlv-auth-code novalidate>'
        . '<p class="bdlv-idcheck-sent">' . esc_html(bdlv_auth_text('otp_to')) . ' <b data-bdlv-auth-to></b></p>'
        . '<input class="bdlv-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bdlv_auth_text('otp_label')) . '">'
        . '<p class="bdlv-idcheck-note" data-bdlv-auth-note role="status"></p>'
        . '<button class="bdlv-idcheck-btn" type="submit">' . esc_html(bdlv_auth_text('otp_button')) . '</button>'
        . '<p class="bdlv-idcheck-row"><button class="bdlv-idcheck-text" type="button" data-bdlv-auth-back>' . esc_html(bdlv_auth_text('otp_back')) . '</button>'
        . '<button class="bdlv-idcheck-text" type="button" data-bdlv-auth-resend>' . esc_html(bdlv_auth_text('resend')) . '</button></p></form>';
    return bdlv_auth_panel('login', $state, $login)
        . bdlv_auth_panel('register', $state, $register . bdlv_auth_foot('have_account', 'login', 'login_now'))
        . bdlv_auth_panel('code', $state, bdlv_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bdlv_auth_other('login', 'with_password') . bdlv_auth_foot('no_account', 'register', 'register_now'))
        . bdlv_auth_panel('lost', $state, bdlv_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bdlv_auth_foot('remembered', 'login', 'login_now'))
        . bdlv_auth_panel('otp', $state, $code);
}

function bdlv_auth_brand(): string
{
    $brand = bdlv_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bdlv-idcheck-brand">' . $brand . '</div>';
}

function bdlv_auth_close(string $mode): string
{
    return '<a class="bdlv-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bdlv-auth-close' : '') . ' aria-label="' . esc_attr(bdlv_auth_text('close')) . '">&times;</a>';
}

function bdlv_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bdlv_auth_text($key);
    }
    $colors = '--bdlv-auth-c:' . bdlv_member_look('brand') . ';--bdlv-auth-h:' . bdlv_member_look('header') . ';--bdlv-auth-a:' . bdlv_member_look('accent');
    return '<div class="bdlv-idcheck bdlv-idcheck-mode-' . esc_attr($mode) . '" data-bdlv-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BDLV_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bdlv-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bdlv-idcheck-shade"' . ($mode === 'popup' ? ' data-bdlv-auth-close' : '') . '></div>'
        . bdlv_auth_frame($mode, bdlv_auth_panels($state))
        . '</div>';
}

function bdlv_auth_page(array $state): void
{
    if (bdlv_pretty_enabled()) {
        ob_start('bdlv_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bdlv_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bdlv_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BDLV_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bdlv_member_asset('css/auth.css')); ?>">
</head>
<body class="bdlv-idcheck-page">
<?php echo bdlv_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bdlv_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
