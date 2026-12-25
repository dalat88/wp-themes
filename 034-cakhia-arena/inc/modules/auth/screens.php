<?php

defined('ABSPATH') || exit;

function ckar_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ckar-checkpoint-' . str_replace(array('ckar_auth_', '_'), array('', '-'), $name);
    return '<div class="ckar-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(ckar_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ckar-checkpoint-eye" type="button" data-ckar-auth-eye aria-label="' . esc_attr(ckar_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ckar_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ckar-checkpoint-hint">' . esc_html(ckar_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ckar_auth_passwords(string $first, string $second): string
{
    return ckar_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ckar_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ckar_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ckar_auth_url($view)) . '" data-ckar-auth-go="' . esc_attr($view) . '">' . esc_html(ckar_auth_text($label)) . '</a>';
}

function ckar_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ckar-checkpoint-foot">' . esc_html(ckar_auth_text($text)) . ' ' . ckar_auth_go($view, $label) . '</p>';
}

function ckar_auth_other(string $view, string $label): string
{
    return '<p class="ckar-checkpoint-or"><span>' . esc_html(ckar_auth_text('or')) . '</span></p>' . ckar_auth_go($view, $label, 'ckar-checkpoint-ghost');
}

function ckar_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ckar_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ckar-checkpoint-agree"><input type="checkbox" name="ckar_auth_agree" value="1" required><span>' . esc_html(ckar_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ckar_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ckar_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ckar-checkpoint-form" method="post" action="' . esc_url(ckar_auth_url($view)) . '"' . ($otp !== '' ? ' data-ckar-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ckar_auth_nonce" value="' . esc_attr(wp_create_nonce('ckar_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ckar-checkpoint-btn" type="submit">' . esc_html(ckar_auth_text($button)) . '</button></form>';
}

function ckar_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ckar-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ckar-checkpoint-panel" data-ckar-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ckar-checkpoint-title">' . esc_html(ckar_auth_text($view . '_title')) . '</h1>'
        . '<p class="ckar-checkpoint-lead">' . esc_html(ckar_auth_text($view . '_lead')) . '</p>'
        . '<div data-ckar-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ckar_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ckar_auth_panel('setpass', $state, ckar_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ckar_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ckar_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ckar-auth-email');
    $login = ckar_auth_form('login', $state, ckar_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ckar_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ckar-checkpoint-row"><label class="ckar-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ckar_auth_text('remember')) . '</span></label>' . ckar_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ckar_auth_other('code', 'code_title')
        . ckar_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ckar_auth_form('register', $state, ckar_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ckar_auth_passwords('ckar_auth_pass', 'ckar_auth_pass2') . ckar_auth_agree(), 'register_button', 'register')
        : '<p class="ckar-checkpoint-alert">' . esc_html(ckar_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ckar-checkpoint-form" data-ckar-auth-code novalidate>'
        . '<p class="ckar-checkpoint-sent">' . esc_html(ckar_auth_text('otp_to')) . ' <b data-ckar-auth-to></b></p>'
        . '<input class="ckar-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ckar_auth_text('otp_label')) . '">'
        . '<p class="ckar-checkpoint-note" data-ckar-auth-note role="status"></p>'
        . '<button class="ckar-checkpoint-btn" type="submit">' . esc_html(ckar_auth_text('otp_button')) . '</button>'
        . '<p class="ckar-checkpoint-row"><button class="ckar-checkpoint-text" type="button" data-ckar-auth-back>' . esc_html(ckar_auth_text('otp_back')) . '</button>'
        . '<button class="ckar-checkpoint-text" type="button" data-ckar-auth-resend>' . esc_html(ckar_auth_text('resend')) . '</button></p></form>';
    return ckar_auth_panel('login', $state, $login)
        . ckar_auth_panel('register', $state, $register . ckar_auth_foot('have_account', 'login', 'login_now'))
        . ckar_auth_panel('code', $state, ckar_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ckar_auth_other('login', 'with_password') . ckar_auth_foot('no_account', 'register', 'register_now'))
        . ckar_auth_panel('lost', $state, ckar_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ckar_auth_foot('remembered', 'login', 'login_now'))
        . ckar_auth_panel('otp', $state, $code);
}

function ckar_auth_brand(): string
{
    $brand = ckar_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ckar-checkpoint-brand">' . $brand . '</div>';
}

function ckar_auth_close(string $mode): string
{
    return '<a class="ckar-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ckar-auth-close' : '') . ' aria-label="' . esc_attr(ckar_auth_text('close')) . '">&times;</a>';
}

function ckar_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ckar_auth_text($key);
    }
    $colors = '--ckar-auth-c:' . ckar_member_look('brand') . ';--ckar-auth-h:' . ckar_member_look('header') . ';--ckar-auth-a:' . ckar_member_look('accent');
    return '<div class="ckar-checkpoint ckar-checkpoint-mode-' . esc_attr($mode) . '" data-ckar-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CKAR_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ckar-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ckar-checkpoint-shade"' . ($mode === 'popup' ? ' data-ckar-auth-close' : '') . '></div>'
        . ckar_auth_frame($mode, ckar_auth_panels($state))
        . '</div>';
}

function ckar_auth_page(array $state): void
{
    if (ckar_pretty_enabled()) {
        ob_start('ckar_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ckar_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ckar_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CKAR_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ckar_member_asset('css/auth.css')); ?>">
</head>
<body class="ckar-checkpoint-page">
<?php echo ckar_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ckar_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
