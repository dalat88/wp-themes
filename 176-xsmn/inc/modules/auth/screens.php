<?php

defined('ABSPATH') || exit;

function smn_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'smn-idcheck-' . str_replace(array('smn_auth_', '_'), array('', '-'), $name);
    return '<div class="smn-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(smn_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="smn-idcheck-eye" type="button" data-smn-auth-eye aria-label="' . esc_attr(smn_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(smn_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="smn-idcheck-hint">' . esc_html(smn_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function smn_auth_passwords(string $first, string $second): string
{
    return smn_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . smn_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function smn_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(smn_auth_url($view)) . '" data-smn-auth-go="' . esc_attr($view) . '">' . esc_html(smn_auth_text($label)) . '</a>';
}

function smn_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="smn-idcheck-foot">' . esc_html(smn_auth_text($text)) . ' ' . smn_auth_go($view, $label) . '</p>';
}

function smn_auth_other(string $view, string $label): string
{
    return '<p class="smn-idcheck-or"><span>' . esc_html(smn_auth_text('or')) . '</span></p>' . smn_auth_go($view, $label, 'smn-idcheck-ghost');
}

function smn_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(smn_auth_text($label)) . '</a>';
        }
    }
    return '<label class="smn-idcheck-agree"><input type="checkbox" name="smn_auth_agree" value="1" required><span>' . esc_html(smn_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(smn_auth_text('and')) . ' ', $links) . '</span></label>';
}

function smn_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="smn-idcheck-form" method="post" action="' . esc_url(smn_auth_url($view)) . '"' . ($otp !== '' ? ' data-smn-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="smn_auth_nonce" value="' . esc_attr(wp_create_nonce('smn_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="smn-idcheck-btn" type="submit">' . esc_html(smn_auth_text($button)) . '</button></form>';
}

function smn_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="smn-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="smn-idcheck-panel" data-smn-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="smn-idcheck-title">' . esc_html(smn_auth_text($view . '_title')) . '</h1>'
        . '<p class="smn-idcheck-lead">' . esc_html(smn_auth_text($view . '_lead')) . '</p>'
        . '<div data-smn-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function smn_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return smn_auth_panel('setpass', $state, smn_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . smn_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => smn_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-smn-auth-email');
    $login = smn_auth_form('login', $state, smn_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . smn_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="smn-idcheck-row"><label class="smn-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(smn_auth_text('remember')) . '</span></label>' . smn_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . smn_auth_other('code', 'code_title')
        . smn_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? smn_auth_form('register', $state, smn_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . smn_auth_passwords('smn_auth_pass', 'smn_auth_pass2') . smn_auth_agree(), 'register_button', 'register')
        : '<p class="smn-idcheck-alert">' . esc_html(smn_auth_text('registration_closed')) . '</p>';
    $code = '<form class="smn-idcheck-form" data-smn-auth-code novalidate>'
        . '<p class="smn-idcheck-sent">' . esc_html(smn_auth_text('otp_to')) . ' <b data-smn-auth-to></b></p>'
        . '<input class="smn-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(smn_auth_text('otp_label')) . '">'
        . '<p class="smn-idcheck-note" data-smn-auth-note role="status"></p>'
        . '<button class="smn-idcheck-btn" type="submit">' . esc_html(smn_auth_text('otp_button')) . '</button>'
        . '<p class="smn-idcheck-row"><button class="smn-idcheck-text" type="button" data-smn-auth-back>' . esc_html(smn_auth_text('otp_back')) . '</button>'
        . '<button class="smn-idcheck-text" type="button" data-smn-auth-resend>' . esc_html(smn_auth_text('resend')) . '</button></p></form>';
    return smn_auth_panel('login', $state, $login)
        . smn_auth_panel('register', $state, $register . smn_auth_foot('have_account', 'login', 'login_now'))
        . smn_auth_panel('code', $state, smn_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . smn_auth_other('login', 'with_password') . smn_auth_foot('no_account', 'register', 'register_now'))
        . smn_auth_panel('lost', $state, smn_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . smn_auth_foot('remembered', 'login', 'login_now'))
        . smn_auth_panel('otp', $state, $code);
}

function smn_auth_brand(): string
{
    $brand = smn_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="smn-idcheck-brand">' . $brand . '</div>';
}

function smn_auth_close(string $mode): string
{
    return '<a class="smn-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-smn-auth-close' : '') . ' aria-label="' . esc_attr(smn_auth_text('close')) . '">&times;</a>';
}

function smn_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = smn_auth_text($key);
    }
    $colors = '--smn-auth-c:' . smn_member_look('brand') . ';--smn-auth-h:' . smn_member_look('header') . ';--smn-auth-a:' . smn_member_look('accent');
    return '<div class="smn-idcheck smn-idcheck-mode-' . esc_attr($mode) . '" data-smn-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SMN_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-smn-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="smn-idcheck-shade"' . ($mode === 'popup' ? ' data-smn-auth-close' : '') . '></div>'
        . smn_auth_frame($mode, smn_auth_panels($state))
        . '</div>';
}

function smn_auth_page(array $state): void
{
    if (smn_pretty_enabled()) {
        ob_start('smn_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(smn_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php smn_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SMN_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(smn_member_asset('css/auth.css')); ?>">
</head>
<body class="smn-idcheck-page">
<?php echo smn_auth_card('page', $state); ?>
<script src="<?php echo esc_url(smn_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
