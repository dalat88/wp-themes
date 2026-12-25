<?php

defined('ABSPATH') || exit;

function ckvd_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ckvd-checkpoint-' . str_replace(array('ckvd_auth_', '_'), array('', '-'), $name);
    return '<div class="ckvd-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(ckvd_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ckvd-checkpoint-eye" type="button" data-ckvd-auth-eye aria-label="' . esc_attr(ckvd_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ckvd_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ckvd-checkpoint-hint">' . esc_html(ckvd_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ckvd_auth_passwords(string $first, string $second): string
{
    return ckvd_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ckvd_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ckvd_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ckvd_auth_url($view)) . '" data-ckvd-auth-go="' . esc_attr($view) . '">' . esc_html(ckvd_auth_text($label)) . '</a>';
}

function ckvd_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ckvd-checkpoint-foot">' . esc_html(ckvd_auth_text($text)) . ' ' . ckvd_auth_go($view, $label) . '</p>';
}

function ckvd_auth_other(string $view, string $label): string
{
    return '<p class="ckvd-checkpoint-or"><span>' . esc_html(ckvd_auth_text('or')) . '</span></p>' . ckvd_auth_go($view, $label, 'ckvd-checkpoint-ghost');
}

function ckvd_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ckvd_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ckvd-checkpoint-agree"><input type="checkbox" name="ckvd_auth_agree" value="1" required><span>' . esc_html(ckvd_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ckvd_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ckvd_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ckvd-checkpoint-form" method="post" action="' . esc_url(ckvd_auth_url($view)) . '"' . ($otp !== '' ? ' data-ckvd-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ckvd_auth_nonce" value="' . esc_attr(wp_create_nonce('ckvd_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ckvd-checkpoint-btn" type="submit">' . esc_html(ckvd_auth_text($button)) . '</button></form>';
}

function ckvd_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ckvd-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ckvd-checkpoint-panel" data-ckvd-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ckvd-checkpoint-title">' . esc_html(ckvd_auth_text($view . '_title')) . '</h1>'
        . '<p class="ckvd-checkpoint-lead">' . esc_html(ckvd_auth_text($view . '_lead')) . '</p>'
        . '<div data-ckvd-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ckvd_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ckvd_auth_panel('setpass', $state, ckvd_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ckvd_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ckvd_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ckvd-auth-email');
    $login = ckvd_auth_form('login', $state, ckvd_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ckvd_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ckvd-checkpoint-row"><label class="ckvd-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ckvd_auth_text('remember')) . '</span></label>' . ckvd_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ckvd_auth_other('code', 'code_title')
        . ckvd_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ckvd_auth_form('register', $state, ckvd_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ckvd_auth_passwords('ckvd_auth_pass', 'ckvd_auth_pass2') . ckvd_auth_agree(), 'register_button', 'register')
        : '<p class="ckvd-checkpoint-alert">' . esc_html(ckvd_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ckvd-checkpoint-form" data-ckvd-auth-code novalidate>'
        . '<p class="ckvd-checkpoint-sent">' . esc_html(ckvd_auth_text('otp_to')) . ' <b data-ckvd-auth-to></b></p>'
        . '<input class="ckvd-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ckvd_auth_text('otp_label')) . '">'
        . '<p class="ckvd-checkpoint-note" data-ckvd-auth-note role="status"></p>'
        . '<button class="ckvd-checkpoint-btn" type="submit">' . esc_html(ckvd_auth_text('otp_button')) . '</button>'
        . '<p class="ckvd-checkpoint-row"><button class="ckvd-checkpoint-text" type="button" data-ckvd-auth-back>' . esc_html(ckvd_auth_text('otp_back')) . '</button>'
        . '<button class="ckvd-checkpoint-text" type="button" data-ckvd-auth-resend>' . esc_html(ckvd_auth_text('resend')) . '</button></p></form>';
    return ckvd_auth_panel('login', $state, $login)
        . ckvd_auth_panel('register', $state, $register . ckvd_auth_foot('have_account', 'login', 'login_now'))
        . ckvd_auth_panel('code', $state, ckvd_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ckvd_auth_other('login', 'with_password') . ckvd_auth_foot('no_account', 'register', 'register_now'))
        . ckvd_auth_panel('lost', $state, ckvd_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ckvd_auth_foot('remembered', 'login', 'login_now'))
        . ckvd_auth_panel('otp', $state, $code);
}

function ckvd_auth_brand(): string
{
    $brand = ckvd_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ckvd-checkpoint-brand">' . $brand . '</div>';
}

function ckvd_auth_close(string $mode): string
{
    return '<a class="ckvd-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ckvd-auth-close' : '') . ' aria-label="' . esc_attr(ckvd_auth_text('close')) . '">&times;</a>';
}

function ckvd_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ckvd_auth_text($key);
    }
    $colors = '--ckvd-auth-c:' . ckvd_member_look('brand') . ';--ckvd-auth-h:' . ckvd_member_look('header') . ';--ckvd-auth-a:' . ckvd_member_look('accent');
    return '<div class="ckvd-checkpoint ckvd-checkpoint-mode-' . esc_attr($mode) . '" data-ckvd-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CKVD_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ckvd-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ckvd-checkpoint-shade"' . ($mode === 'popup' ? ' data-ckvd-auth-close' : '') . '></div>'
        . ckvd_auth_frame($mode, ckvd_auth_panels($state))
        . '</div>';
}

function ckvd_auth_page(array $state): void
{
    if (ckvd_pretty_enabled()) {
        ob_start('ckvd_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ckvd_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ckvd_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CKVD_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ckvd_member_asset('css/auth.css')); ?>">
</head>
<body class="ckvd-checkpoint-page">
<?php echo ckvd_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ckvd_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
