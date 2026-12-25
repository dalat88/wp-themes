<?php

defined('ABSPATH') || exit;

function gocu_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'gocu-doorway-' . str_replace(array('gocu_auth_', '_'), array('', '-'), $name);
    return '<div class="gocu-doorway-field"><label for="' . esc_attr($id) . '">' . esc_html(gocu_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="gocu-doorway-eye" type="button" data-gocu-auth-eye aria-label="' . esc_attr(gocu_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(gocu_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="gocu-doorway-hint">' . esc_html(gocu_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function gocu_auth_passwords(string $first, string $second): string
{
    return gocu_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . gocu_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function gocu_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(gocu_auth_url($view)) . '" data-gocu-auth-go="' . esc_attr($view) . '">' . esc_html(gocu_auth_text($label)) . '</a>';
}

function gocu_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="gocu-doorway-foot">' . esc_html(gocu_auth_text($text)) . ' ' . gocu_auth_go($view, $label) . '</p>';
}

function gocu_auth_other(string $view, string $label): string
{
    return '<p class="gocu-doorway-or"><span>' . esc_html(gocu_auth_text('or')) . '</span></p>' . gocu_auth_go($view, $label, 'gocu-doorway-ghost');
}

function gocu_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(gocu_auth_text($label)) . '</a>';
        }
    }
    return '<label class="gocu-doorway-agree"><input type="checkbox" name="gocu_auth_agree" value="1" required><span>' . esc_html(gocu_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(gocu_auth_text('and')) . ' ', $links) . '</span></label>';
}

function gocu_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="gocu-doorway-form" method="post" action="' . esc_url(gocu_auth_url($view)) . '"' . ($otp !== '' ? ' data-gocu-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="gocu_auth_nonce" value="' . esc_attr(wp_create_nonce('gocu_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="gocu-doorway-btn" type="submit">' . esc_html(gocu_auth_text($button)) . '</button></form>';
}

function gocu_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="gocu-doorway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="gocu-doorway-panel" data-gocu-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="gocu-doorway-title">' . esc_html(gocu_auth_text($view . '_title')) . '</h1>'
        . '<p class="gocu-doorway-lead">' . esc_html(gocu_auth_text($view . '_lead')) . '</p>'
        . '<div data-gocu-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function gocu_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return gocu_auth_panel('setpass', $state, gocu_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . gocu_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => gocu_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-gocu-auth-email');
    $login = gocu_auth_form('login', $state, gocu_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . gocu_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="gocu-doorway-row"><label class="gocu-doorway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(gocu_auth_text('remember')) . '</span></label>' . gocu_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . gocu_auth_other('code', 'code_title')
        . gocu_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? gocu_auth_form('register', $state, gocu_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . gocu_auth_passwords('gocu_auth_pass', 'gocu_auth_pass2') . gocu_auth_agree(), 'register_button', 'register')
        : '<p class="gocu-doorway-alert">' . esc_html(gocu_auth_text('registration_closed')) . '</p>';
    $code = '<form class="gocu-doorway-form" data-gocu-auth-code novalidate>'
        . '<p class="gocu-doorway-sent">' . esc_html(gocu_auth_text('otp_to')) . ' <b data-gocu-auth-to></b></p>'
        . '<input class="gocu-doorway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(gocu_auth_text('otp_label')) . '">'
        . '<p class="gocu-doorway-note" data-gocu-auth-note role="status"></p>'
        . '<button class="gocu-doorway-btn" type="submit">' . esc_html(gocu_auth_text('otp_button')) . '</button>'
        . '<p class="gocu-doorway-row"><button class="gocu-doorway-text" type="button" data-gocu-auth-back>' . esc_html(gocu_auth_text('otp_back')) . '</button>'
        . '<button class="gocu-doorway-text" type="button" data-gocu-auth-resend>' . esc_html(gocu_auth_text('resend')) . '</button></p></form>';
    return gocu_auth_panel('login', $state, $login)
        . gocu_auth_panel('register', $state, $register . gocu_auth_foot('have_account', 'login', 'login_now'))
        . gocu_auth_panel('code', $state, gocu_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . gocu_auth_other('login', 'with_password') . gocu_auth_foot('no_account', 'register', 'register_now'))
        . gocu_auth_panel('lost', $state, gocu_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . gocu_auth_foot('remembered', 'login', 'login_now'))
        . gocu_auth_panel('otp', $state, $code);
}

function gocu_auth_brand(): string
{
    $brand = gocu_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="gocu-doorway-brand">' . $brand . '</div>';
}

function gocu_auth_close(string $mode): string
{
    return '<a class="gocu-doorway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-gocu-auth-close' : '') . ' aria-label="' . esc_attr(gocu_auth_text('close')) . '">&times;</a>';
}

function gocu_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = gocu_auth_text($key);
    }
    $colors = '--gocu-auth-c:' . gocu_member_look('brand') . ';--gocu-auth-h:' . gocu_member_look('header') . ';--gocu-auth-a:' . gocu_member_look('accent');
    return '<div class="gocu-doorway gocu-doorway-mode-' . esc_attr($mode) . '" data-gocu-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GOCU_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-gocu-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="gocu-doorway-shade"' . ($mode === 'popup' ? ' data-gocu-auth-close' : '') . '></div>'
        . gocu_auth_frame($mode, gocu_auth_panels($state))
        . '</div>';
}

function gocu_auth_page(array $state): void
{
    if (gocu_pretty_enabled()) {
        ob_start('gocu_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(gocu_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php gocu_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GOCU_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(gocu_member_asset('css/auth.css')); ?>">
</head>
<body class="gocu-doorway-page">
<?php echo gocu_auth_card('page', $state); ?>
<script src="<?php echo esc_url(gocu_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
