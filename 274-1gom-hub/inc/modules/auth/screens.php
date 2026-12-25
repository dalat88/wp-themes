<?php

defined('ABSPATH') || exit;

function gohu_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'gohu-checkpoint-' . str_replace(array('gohu_auth_', '_'), array('', '-'), $name);
    return '<div class="gohu-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(gohu_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="gohu-checkpoint-eye" type="button" data-gohu-auth-eye aria-label="' . esc_attr(gohu_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(gohu_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="gohu-checkpoint-hint">' . esc_html(gohu_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function gohu_auth_passwords(string $first, string $second): string
{
    return gohu_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . gohu_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function gohu_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(gohu_auth_url($view)) . '" data-gohu-auth-go="' . esc_attr($view) . '">' . esc_html(gohu_auth_text($label)) . '</a>';
}

function gohu_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="gohu-checkpoint-foot">' . esc_html(gohu_auth_text($text)) . ' ' . gohu_auth_go($view, $label) . '</p>';
}

function gohu_auth_other(string $view, string $label): string
{
    return '<p class="gohu-checkpoint-or"><span>' . esc_html(gohu_auth_text('or')) . '</span></p>' . gohu_auth_go($view, $label, 'gohu-checkpoint-ghost');
}

function gohu_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(gohu_auth_text($label)) . '</a>';
        }
    }
    return '<label class="gohu-checkpoint-agree"><input type="checkbox" name="gohu_auth_agree" value="1" required><span>' . esc_html(gohu_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(gohu_auth_text('and')) . ' ', $links) . '</span></label>';
}

function gohu_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="gohu-checkpoint-form" method="post" action="' . esc_url(gohu_auth_url($view)) . '"' . ($otp !== '' ? ' data-gohu-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="gohu_auth_nonce" value="' . esc_attr(wp_create_nonce('gohu_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="gohu-checkpoint-btn" type="submit">' . esc_html(gohu_auth_text($button)) . '</button></form>';
}

function gohu_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="gohu-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="gohu-checkpoint-panel" data-gohu-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="gohu-checkpoint-title">' . esc_html(gohu_auth_text($view . '_title')) . '</h1>'
        . '<p class="gohu-checkpoint-lead">' . esc_html(gohu_auth_text($view . '_lead')) . '</p>'
        . '<div data-gohu-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function gohu_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return gohu_auth_panel('setpass', $state, gohu_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . gohu_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => gohu_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-gohu-auth-email');
    $login = gohu_auth_form('login', $state, gohu_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . gohu_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="gohu-checkpoint-row"><label class="gohu-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(gohu_auth_text('remember')) . '</span></label>' . gohu_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . gohu_auth_other('code', 'code_title')
        . gohu_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? gohu_auth_form('register', $state, gohu_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . gohu_auth_passwords('gohu_auth_pass', 'gohu_auth_pass2') . gohu_auth_agree(), 'register_button', 'register')
        : '<p class="gohu-checkpoint-alert">' . esc_html(gohu_auth_text('registration_closed')) . '</p>';
    $code = '<form class="gohu-checkpoint-form" data-gohu-auth-code novalidate>'
        . '<p class="gohu-checkpoint-sent">' . esc_html(gohu_auth_text('otp_to')) . ' <b data-gohu-auth-to></b></p>'
        . '<input class="gohu-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(gohu_auth_text('otp_label')) . '">'
        . '<p class="gohu-checkpoint-note" data-gohu-auth-note role="status"></p>'
        . '<button class="gohu-checkpoint-btn" type="submit">' . esc_html(gohu_auth_text('otp_button')) . '</button>'
        . '<p class="gohu-checkpoint-row"><button class="gohu-checkpoint-text" type="button" data-gohu-auth-back>' . esc_html(gohu_auth_text('otp_back')) . '</button>'
        . '<button class="gohu-checkpoint-text" type="button" data-gohu-auth-resend>' . esc_html(gohu_auth_text('resend')) . '</button></p></form>';
    return gohu_auth_panel('login', $state, $login)
        . gohu_auth_panel('register', $state, $register . gohu_auth_foot('have_account', 'login', 'login_now'))
        . gohu_auth_panel('code', $state, gohu_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . gohu_auth_other('login', 'with_password') . gohu_auth_foot('no_account', 'register', 'register_now'))
        . gohu_auth_panel('lost', $state, gohu_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . gohu_auth_foot('remembered', 'login', 'login_now'))
        . gohu_auth_panel('otp', $state, $code);
}

function gohu_auth_brand(): string
{
    $brand = gohu_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="gohu-checkpoint-brand">' . $brand . '</div>';
}

function gohu_auth_close(string $mode): string
{
    return '<a class="gohu-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-gohu-auth-close' : '') . ' aria-label="' . esc_attr(gohu_auth_text('close')) . '">&times;</a>';
}

function gohu_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = gohu_auth_text($key);
    }
    $colors = '--gohu-auth-c:' . gohu_member_look('brand') . ';--gohu-auth-h:' . gohu_member_look('header') . ';--gohu-auth-a:' . gohu_member_look('accent');
    return '<div class="gohu-checkpoint gohu-checkpoint-mode-' . esc_attr($mode) . '" data-gohu-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GOHU_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-gohu-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="gohu-checkpoint-shade"' . ($mode === 'popup' ? ' data-gohu-auth-close' : '') . '></div>'
        . gohu_auth_frame($mode, gohu_auth_panels($state))
        . '</div>';
}

function gohu_auth_page(array $state): void
{
    if (gohu_pretty_enabled()) {
        ob_start('gohu_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(gohu_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php gohu_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GOHU_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(gohu_member_asset('css/auth.css')); ?>">
</head>
<body class="gohu-checkpoint-page">
<?php echo gohu_auth_card('page', $state); ?>
<script src="<?php echo esc_url(gohu_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
