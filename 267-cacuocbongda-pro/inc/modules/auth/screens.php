<?php

defined('ABSPATH') || exit;

function ccp_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ccp-gate-' . str_replace(array('ccp_auth_', '_'), array('', '-'), $name);
    return '<div class="ccp-gate-field"><label for="' . esc_attr($id) . '">' . esc_html(ccp_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ccp-gate-eye" type="button" data-ccp-auth-eye aria-label="' . esc_attr(ccp_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ccp_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ccp-gate-hint">' . esc_html(ccp_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ccp_auth_passwords(string $first, string $second): string
{
    return ccp_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ccp_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ccp_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ccp_auth_url($view)) . '" data-ccp-auth-go="' . esc_attr($view) . '">' . esc_html(ccp_auth_text($label)) . '</a>';
}

function ccp_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ccp-gate-foot">' . esc_html(ccp_auth_text($text)) . ' ' . ccp_auth_go($view, $label) . '</p>';
}

function ccp_auth_other(string $view, string $label): string
{
    return '<p class="ccp-gate-or"><span>' . esc_html(ccp_auth_text('or')) . '</span></p>' . ccp_auth_go($view, $label, 'ccp-gate-ghost');
}

function ccp_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ccp_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ccp-gate-agree"><input type="checkbox" name="ccp_auth_agree" value="1" required><span>' . esc_html(ccp_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ccp_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ccp_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ccp-gate-form" method="post" action="' . esc_url(ccp_auth_url($view)) . '"' . ($otp !== '' ? ' data-ccp-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ccp_auth_nonce" value="' . esc_attr(wp_create_nonce('ccp_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ccp-gate-btn" type="submit">' . esc_html(ccp_auth_text($button)) . '</button></form>';
}

function ccp_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ccp-gate-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ccp-gate-panel" data-ccp-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ccp-gate-title">' . esc_html(ccp_auth_text($view . '_title')) . '</h1>'
        . '<p class="ccp-gate-lead">' . esc_html(ccp_auth_text($view . '_lead')) . '</p>'
        . '<div data-ccp-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ccp_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ccp_auth_panel('setpass', $state, ccp_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ccp_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ccp_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ccp-auth-email');
    $login = ccp_auth_form('login', $state, ccp_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ccp_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ccp-gate-row"><label class="ccp-gate-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ccp_auth_text('remember')) . '</span></label>' . ccp_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ccp_auth_other('code', 'code_title')
        . ccp_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ccp_auth_form('register', $state, ccp_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ccp_auth_passwords('ccp_auth_pass', 'ccp_auth_pass2') . ccp_auth_agree(), 'register_button', 'register')
        : '<p class="ccp-gate-alert">' . esc_html(ccp_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ccp-gate-form" data-ccp-auth-code novalidate>'
        . '<p class="ccp-gate-sent">' . esc_html(ccp_auth_text('otp_to')) . ' <b data-ccp-auth-to></b></p>'
        . '<input class="ccp-gate-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ccp_auth_text('otp_label')) . '">'
        . '<p class="ccp-gate-note" data-ccp-auth-note role="status"></p>'
        . '<button class="ccp-gate-btn" type="submit">' . esc_html(ccp_auth_text('otp_button')) . '</button>'
        . '<p class="ccp-gate-row"><button class="ccp-gate-text" type="button" data-ccp-auth-back>' . esc_html(ccp_auth_text('otp_back')) . '</button>'
        . '<button class="ccp-gate-text" type="button" data-ccp-auth-resend>' . esc_html(ccp_auth_text('resend')) . '</button></p></form>';
    return ccp_auth_panel('login', $state, $login)
        . ccp_auth_panel('register', $state, $register . ccp_auth_foot('have_account', 'login', 'login_now'))
        . ccp_auth_panel('code', $state, ccp_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ccp_auth_other('login', 'with_password') . ccp_auth_foot('no_account', 'register', 'register_now'))
        . ccp_auth_panel('lost', $state, ccp_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ccp_auth_foot('remembered', 'login', 'login_now'))
        . ccp_auth_panel('otp', $state, $code);
}

function ccp_auth_brand(): string
{
    $brand = ccp_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ccp-gate-brand">' . $brand . '</div>';
}

function ccp_auth_close(string $mode): string
{
    return '<a class="ccp-gate-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ccp-auth-close' : '') . ' aria-label="' . esc_attr(ccp_auth_text('close')) . '">&times;</a>';
}

function ccp_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ccp_auth_text($key);
    }
    $colors = '--ccp-auth-c:' . ccp_member_look('brand') . ';--ccp-auth-h:' . ccp_member_look('header') . ';--ccp-auth-a:' . ccp_member_look('accent');
    return '<div class="ccp-gate ccp-gate-mode-' . esc_attr($mode) . '" data-ccp-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CCP_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ccp-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ccp-gate-shade"' . ($mode === 'popup' ? ' data-ccp-auth-close' : '') . '></div>'
        . ccp_auth_frame($mode, ccp_auth_panels($state))
        . '</div>';
}

function ccp_auth_page(array $state): void
{
    if (ccp_pretty_enabled()) {
        ob_start('ccp_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ccp_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ccp_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CCP_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ccp_member_asset('css/auth.css')); ?>">
</head>
<body class="ccp-gate-page">
<?php echo ccp_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ccp_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
