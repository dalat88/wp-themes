<?php

defined('ABSPATH') || exit;

function smb_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'smb-signdesk-' . str_replace(array('smb_auth_', '_'), array('', '-'), $name);
    return '<div class="smb-signdesk-field"><label for="' . esc_attr($id) . '">' . esc_html(smb_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="smb-signdesk-eye" type="button" data-smb-auth-eye aria-label="' . esc_attr(smb_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(smb_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="smb-signdesk-hint">' . esc_html(smb_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function smb_auth_passwords(string $first, string $second): string
{
    return smb_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . smb_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function smb_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(smb_auth_url($view)) . '" data-smb-auth-go="' . esc_attr($view) . '">' . esc_html(smb_auth_text($label)) . '</a>';
}

function smb_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="smb-signdesk-foot">' . esc_html(smb_auth_text($text)) . ' ' . smb_auth_go($view, $label) . '</p>';
}

function smb_auth_other(string $view, string $label): string
{
    return '<p class="smb-signdesk-or"><span>' . esc_html(smb_auth_text('or')) . '</span></p>' . smb_auth_go($view, $label, 'smb-signdesk-ghost');
}

function smb_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(smb_auth_text($label)) . '</a>';
        }
    }
    return '<label class="smb-signdesk-agree"><input type="checkbox" name="smb_auth_agree" value="1" required><span>' . esc_html(smb_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(smb_auth_text('and')) . ' ', $links) . '</span></label>';
}

function smb_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="smb-signdesk-form" method="post" action="' . esc_url(smb_auth_url($view)) . '"' . ($otp !== '' ? ' data-smb-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="smb_auth_nonce" value="' . esc_attr(wp_create_nonce('smb_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="smb-signdesk-btn" type="submit">' . esc_html(smb_auth_text($button)) . '</button></form>';
}

function smb_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="smb-signdesk-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="smb-signdesk-panel" data-smb-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="smb-signdesk-title">' . esc_html(smb_auth_text($view . '_title')) . '</h1>'
        . '<p class="smb-signdesk-lead">' . esc_html(smb_auth_text($view . '_lead')) . '</p>'
        . '<div data-smb-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function smb_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return smb_auth_panel('setpass', $state, smb_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . smb_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => smb_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-smb-auth-email');
    $login = smb_auth_form('login', $state, smb_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . smb_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="smb-signdesk-row"><label class="smb-signdesk-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(smb_auth_text('remember')) . '</span></label>' . smb_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . smb_auth_other('code', 'code_title')
        . smb_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? smb_auth_form('register', $state, smb_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . smb_auth_passwords('smb_auth_pass', 'smb_auth_pass2') . smb_auth_agree(), 'register_button', 'register')
        : '<p class="smb-signdesk-alert">' . esc_html(smb_auth_text('registration_closed')) . '</p>';
    $code = '<form class="smb-signdesk-form" data-smb-auth-code novalidate>'
        . '<p class="smb-signdesk-sent">' . esc_html(smb_auth_text('otp_to')) . ' <b data-smb-auth-to></b></p>'
        . '<input class="smb-signdesk-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(smb_auth_text('otp_label')) . '">'
        . '<p class="smb-signdesk-note" data-smb-auth-note role="status"></p>'
        . '<button class="smb-signdesk-btn" type="submit">' . esc_html(smb_auth_text('otp_button')) . '</button>'
        . '<p class="smb-signdesk-row"><button class="smb-signdesk-text" type="button" data-smb-auth-back>' . esc_html(smb_auth_text('otp_back')) . '</button>'
        . '<button class="smb-signdesk-text" type="button" data-smb-auth-resend>' . esc_html(smb_auth_text('resend')) . '</button></p></form>';
    return smb_auth_panel('login', $state, $login)
        . smb_auth_panel('register', $state, $register . smb_auth_foot('have_account', 'login', 'login_now'))
        . smb_auth_panel('code', $state, smb_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . smb_auth_other('login', 'with_password') . smb_auth_foot('no_account', 'register', 'register_now'))
        . smb_auth_panel('lost', $state, smb_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . smb_auth_foot('remembered', 'login', 'login_now'))
        . smb_auth_panel('otp', $state, $code);
}

function smb_auth_brand(): string
{
    $brand = smb_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="smb-signdesk-brand">' . $brand . '</div>';
}

function smb_auth_close(string $mode): string
{
    return '<a class="smb-signdesk-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-smb-auth-close' : '') . ' aria-label="' . esc_attr(smb_auth_text('close')) . '">&times;</a>';
}

function smb_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = smb_auth_text($key);
    }
    $colors = '--smb-auth-c:' . smb_member_look('brand') . ';--smb-auth-h:' . smb_member_look('header') . ';--smb-auth-a:' . smb_member_look('accent');
    return '<div class="smb-signdesk smb-signdesk-mode-' . esc_attr($mode) . '" data-smb-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SMB_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-smb-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="smb-signdesk-shade"' . ($mode === 'popup' ? ' data-smb-auth-close' : '') . '></div>'
        . smb_auth_frame($mode, smb_auth_panels($state))
        . '</div>';
}

function smb_auth_page(array $state): void
{
    if (smb_pretty_enabled()) {
        ob_start('smb_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(smb_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php smb_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SMB_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(smb_member_asset('css/auth.css')); ?>">
</head>
<body class="smb-signdesk-page">
<?php echo smb_auth_card('page', $state); ?>
<script src="<?php echo esc_url(smb_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
