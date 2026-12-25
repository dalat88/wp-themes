<?php

defined('ABSPATH') || exit;

function gl_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'gl-access-' . str_replace(array('gl_auth_', '_'), array('', '-'), $name);
    return '<div class="gl-access-field"><label for="' . esc_attr($id) . '">' . esc_html(gl_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="gl-access-eye" type="button" data-gl-auth-eye aria-label="' . esc_attr(gl_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(gl_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="gl-access-hint">' . esc_html(gl_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function gl_auth_passwords(string $first, string $second): string
{
    return gl_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . gl_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function gl_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(gl_auth_url($view)) . '" data-gl-auth-go="' . esc_attr($view) . '">' . esc_html(gl_auth_text($label)) . '</a>';
}

function gl_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="gl-access-foot">' . esc_html(gl_auth_text($text)) . ' ' . gl_auth_go($view, $label) . '</p>';
}

function gl_auth_other(string $view, string $label): string
{
    return '<p class="gl-access-or"><span>' . esc_html(gl_auth_text('or')) . '</span></p>' . gl_auth_go($view, $label, 'gl-access-ghost');
}

function gl_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(gl_auth_text($label)) . '</a>';
        }
    }
    return '<label class="gl-access-agree"><input type="checkbox" name="gl_auth_agree" value="1" required><span>' . esc_html(gl_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(gl_auth_text('and')) . ' ', $links) . '</span></label>';
}

function gl_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="gl-access-form" method="post" action="' . esc_url(gl_auth_url($view)) . '"' . ($otp !== '' ? ' data-gl-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="gl_auth_nonce" value="' . esc_attr(wp_create_nonce('gl_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="gl-access-btn" type="submit">' . esc_html(gl_auth_text($button)) . '</button></form>';
}

function gl_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="gl-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="gl-access-panel" data-gl-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="gl-access-title">' . esc_html(gl_auth_text($view . '_title')) . '</h1>'
        . '<p class="gl-access-lead">' . esc_html(gl_auth_text($view . '_lead')) . '</p>'
        . '<div data-gl-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function gl_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return gl_auth_panel('setpass', $state, gl_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . gl_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => gl_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-gl-auth-email');
    $login = gl_auth_form('login', $state, gl_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . gl_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="gl-access-row"><label class="gl-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(gl_auth_text('remember')) . '</span></label>' . gl_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . gl_auth_other('code', 'code_title')
        . gl_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? gl_auth_form('register', $state, gl_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . gl_auth_passwords('gl_auth_pass', 'gl_auth_pass2') . gl_auth_agree(), 'register_button', 'register')
        : '<p class="gl-access-alert">' . esc_html(gl_auth_text('registration_closed')) . '</p>';
    $code = '<form class="gl-access-form" data-gl-auth-code novalidate>'
        . '<p class="gl-access-sent">' . esc_html(gl_auth_text('otp_to')) . ' <b data-gl-auth-to></b></p>'
        . '<input class="gl-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(gl_auth_text('otp_label')) . '">'
        . '<p class="gl-access-note" data-gl-auth-note role="status"></p>'
        . '<button class="gl-access-btn" type="submit">' . esc_html(gl_auth_text('otp_button')) . '</button>'
        . '<p class="gl-access-row"><button class="gl-access-text" type="button" data-gl-auth-back>' . esc_html(gl_auth_text('otp_back')) . '</button>'
        . '<button class="gl-access-text" type="button" data-gl-auth-resend>' . esc_html(gl_auth_text('resend')) . '</button></p></form>';
    return gl_auth_panel('login', $state, $login)
        . gl_auth_panel('register', $state, $register . gl_auth_foot('have_account', 'login', 'login_now'))
        . gl_auth_panel('code', $state, gl_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . gl_auth_other('login', 'with_password') . gl_auth_foot('no_account', 'register', 'register_now'))
        . gl_auth_panel('lost', $state, gl_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . gl_auth_foot('remembered', 'login', 'login_now'))
        . gl_auth_panel('otp', $state, $code);
}

function gl_auth_brand(): string
{
    $brand = gl_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="gl-access-brand">' . $brand . '</div>';
}

function gl_auth_close(string $mode): string
{
    return '<a class="gl-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-gl-auth-close' : '') . ' aria-label="' . esc_attr(gl_auth_text('close')) . '">&times;</a>';
}

function gl_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = gl_auth_text($key);
    }
    $colors = '--gl-auth-c:' . gl_member_look('brand') . ';--gl-auth-h:' . gl_member_look('header') . ';--gl-auth-a:' . gl_member_look('accent');
    return '<div class="gl-access gl-access-mode-' . esc_attr($mode) . '" data-gl-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GL_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-gl-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="gl-access-shade"' . ($mode === 'popup' ? ' data-gl-auth-close' : '') . '></div>'
        . gl_auth_frame($mode, gl_auth_panels($state))
        . '</div>';
}

function gl_auth_page(array $state): void
{
    if (gl_pretty_enabled()) {
        ob_start('gl_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(gl_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php gl_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GL_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(gl_member_asset('css/auth.css')); ?>">
</head>
<body class="gl-access-page">
<?php echo gl_auth_card('page', $state); ?>
<script src="<?php echo esc_url(gl_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
