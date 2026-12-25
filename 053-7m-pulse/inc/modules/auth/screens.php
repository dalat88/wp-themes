<?php

defined('ABSPATH') || exit;

function svpu_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'm7-doorway-' . str_replace(array('svpu_auth_', '_'), array('', '-'), $name);
    return '<div class="m7-doorway-field"><label for="' . esc_attr($id) . '">' . esc_html(svpu_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="m7-doorway-eye" type="button" data-m7-auth-eye aria-label="' . esc_attr(svpu_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(svpu_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="m7-doorway-hint">' . esc_html(svpu_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function svpu_auth_passwords(string $first, string $second): string
{
    return svpu_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . svpu_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function svpu_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(svpu_auth_url($view)) . '" data-m7-auth-go="' . esc_attr($view) . '">' . esc_html(svpu_auth_text($label)) . '</a>';
}

function svpu_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="m7-doorway-foot">' . esc_html(svpu_auth_text($text)) . ' ' . svpu_auth_go($view, $label) . '</p>';
}

function svpu_auth_other(string $view, string $label): string
{
    return '<p class="m7-doorway-or"><span>' . esc_html(svpu_auth_text('or')) . '</span></p>' . svpu_auth_go($view, $label, 'm7-doorway-ghost');
}

function svpu_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(svpu_auth_text($label)) . '</a>';
        }
    }
    return '<label class="m7-doorway-agree"><input type="checkbox" name="svpu_auth_agree" value="1" required><span>' . esc_html(svpu_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(svpu_auth_text('and')) . ' ', $links) . '</span></label>';
}

function svpu_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="m7-doorway-form" method="post" action="' . esc_url(svpu_auth_url($view)) . '"' . ($otp !== '' ? ' data-m7-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="svpu_auth_nonce" value="' . esc_attr(wp_create_nonce('svpu_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="m7-doorway-btn" type="submit">' . esc_html(svpu_auth_text($button)) . '</button></form>';
}

function svpu_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="m7-doorway-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="m7-doorway-panel" data-m7-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="m7-doorway-title">' . esc_html(svpu_auth_text($view . '_title')) . '</h1>'
        . '<p class="m7-doorway-lead">' . esc_html(svpu_auth_text($view . '_lead')) . '</p>'
        . '<div data-m7-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function svpu_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return svpu_auth_panel('setpass', $state, svpu_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . svpu_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => svpu_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-m7-auth-email');
    $login = svpu_auth_form('login', $state, svpu_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . svpu_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="m7-doorway-row"><label class="m7-doorway-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(svpu_auth_text('remember')) . '</span></label>' . svpu_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . svpu_auth_other('code', 'code_title')
        . svpu_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? svpu_auth_form('register', $state, svpu_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . svpu_auth_passwords('svpu_auth_pass', 'svpu_auth_pass2') . svpu_auth_agree(), 'register_button', 'register')
        : '<p class="m7-doorway-alert">' . esc_html(svpu_auth_text('registration_closed')) . '</p>';
    $code = '<form class="m7-doorway-form" data-m7-auth-code novalidate>'
        . '<p class="m7-doorway-sent">' . esc_html(svpu_auth_text('otp_to')) . ' <b data-m7-auth-to></b></p>'
        . '<input class="m7-doorway-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(svpu_auth_text('otp_label')) . '">'
        . '<p class="m7-doorway-note" data-m7-auth-note role="status"></p>'
        . '<button class="m7-doorway-btn" type="submit">' . esc_html(svpu_auth_text('otp_button')) . '</button>'
        . '<p class="m7-doorway-row"><button class="m7-doorway-text" type="button" data-m7-auth-back>' . esc_html(svpu_auth_text('otp_back')) . '</button>'
        . '<button class="m7-doorway-text" type="button" data-m7-auth-resend>' . esc_html(svpu_auth_text('resend')) . '</button></p></form>';
    return svpu_auth_panel('login', $state, $login)
        . svpu_auth_panel('register', $state, $register . svpu_auth_foot('have_account', 'login', 'login_now'))
        . svpu_auth_panel('code', $state, svpu_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . svpu_auth_other('login', 'with_password') . svpu_auth_foot('no_account', 'register', 'register_now'))
        . svpu_auth_panel('lost', $state, svpu_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . svpu_auth_foot('remembered', 'login', 'login_now'))
        . svpu_auth_panel('otp', $state, $code);
}

function svpu_auth_brand(): string
{
    $brand = svpu_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="m7-doorway-brand">' . $brand . '</div>';
}

function svpu_auth_close(string $mode): string
{
    return '<a class="m7-doorway-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . ' aria-label="' . esc_attr(svpu_auth_text('close')) . '">&times;</a>';
}

function svpu_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = svpu_auth_text($key);
    }
    $colors = '--m7-auth-c:' . svpu_member_look('brand') . ';--m7-auth-h:' . svpu_member_look('header') . ';--m7-auth-a:' . svpu_member_look('accent');
    return '<div class="m7-doorway m7-doorway-mode-' . esc_attr($mode) . '" data-m7-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SVPU_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-m7-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="m7-doorway-shade"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . '></div>'
        . svpu_auth_frame($mode, svpu_auth_panels($state))
        . '</div>';
}

function svpu_auth_page(array $state): void
{
    if (svpu_pretty_enabled()) {
        ob_start('svpu_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(svpu_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php svpu_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SVPU_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(svpu_member_asset('css/auth.css')); ?>">
</head>
<body class="m7-doorway-page">
<?php echo svpu_auth_card('page', $state); ?>
<script src="<?php echo esc_url(svpu_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
