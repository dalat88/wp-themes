<?php

defined('ABSPATH') || exit;

function gom_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'gom-vestibule-' . str_replace(array('gom_auth_', '_'), array('', '-'), $name);
    return '<div class="gom-vestibule-field"><label for="' . esc_attr($id) . '">' . esc_html(gom_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="gom-vestibule-eye" type="button" data-gom-auth-eye aria-label="' . esc_attr(gom_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(gom_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="gom-vestibule-hint">' . esc_html(gom_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function gom_auth_passwords(string $first, string $second): string
{
    return gom_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . gom_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function gom_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(gom_auth_url($view)) . '" data-gom-auth-go="' . esc_attr($view) . '">' . esc_html(gom_auth_text($label)) . '</a>';
}

function gom_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="gom-vestibule-foot">' . esc_html(gom_auth_text($text)) . ' ' . gom_auth_go($view, $label) . '</p>';
}

function gom_auth_other(string $view, string $label): string
{
    return '<p class="gom-vestibule-or"><span>' . esc_html(gom_auth_text('or')) . '</span></p>' . gom_auth_go($view, $label, 'gom-vestibule-ghost');
}

function gom_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(gom_auth_text($label)) . '</a>';
        }
    }
    return '<label class="gom-vestibule-agree"><input type="checkbox" name="gom_auth_agree" value="1" required><span>' . esc_html(gom_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(gom_auth_text('and')) . ' ', $links) . '</span></label>';
}

function gom_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="gom-vestibule-form" method="post" action="' . esc_url(gom_auth_url($view)) . '"' . ($otp !== '' ? ' data-gom-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="gom_auth_nonce" value="' . esc_attr(wp_create_nonce('gom_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="gom-vestibule-btn" type="submit">' . esc_html(gom_auth_text($button)) . '</button></form>';
}

function gom_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="gom-vestibule-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="gom-vestibule-panel" data-gom-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="gom-vestibule-title">' . esc_html(gom_auth_text($view . '_title')) . '</h1>'
        . '<p class="gom-vestibule-lead">' . esc_html(gom_auth_text($view . '_lead')) . '</p>'
        . '<div data-gom-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function gom_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return gom_auth_panel('setpass', $state, gom_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . gom_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => gom_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-gom-auth-email');
    $login = gom_auth_form('login', $state, gom_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . gom_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="gom-vestibule-row"><label class="gom-vestibule-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(gom_auth_text('remember')) . '</span></label>' . gom_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . gom_auth_other('code', 'code_title')
        . gom_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? gom_auth_form('register', $state, gom_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . gom_auth_passwords('gom_auth_pass', 'gom_auth_pass2') . gom_auth_agree(), 'register_button', 'register')
        : '<p class="gom-vestibule-alert">' . esc_html(gom_auth_text('registration_closed')) . '</p>';
    $code = '<form class="gom-vestibule-form" data-gom-auth-code novalidate>'
        . '<p class="gom-vestibule-sent">' . esc_html(gom_auth_text('otp_to')) . ' <b data-gom-auth-to></b></p>'
        . '<input class="gom-vestibule-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(gom_auth_text('otp_label')) . '">'
        . '<p class="gom-vestibule-note" data-gom-auth-note role="status"></p>'
        . '<button class="gom-vestibule-btn" type="submit">' . esc_html(gom_auth_text('otp_button')) . '</button>'
        . '<p class="gom-vestibule-row"><button class="gom-vestibule-text" type="button" data-gom-auth-back>' . esc_html(gom_auth_text('otp_back')) . '</button>'
        . '<button class="gom-vestibule-text" type="button" data-gom-auth-resend>' . esc_html(gom_auth_text('resend')) . '</button></p></form>';
    return gom_auth_panel('login', $state, $login)
        . gom_auth_panel('register', $state, $register . gom_auth_foot('have_account', 'login', 'login_now'))
        . gom_auth_panel('code', $state, gom_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . gom_auth_other('login', 'with_password') . gom_auth_foot('no_account', 'register', 'register_now'))
        . gom_auth_panel('lost', $state, gom_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . gom_auth_foot('remembered', 'login', 'login_now'))
        . gom_auth_panel('otp', $state, $code);
}

function gom_auth_brand(): string
{
    $brand = gom_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="gom-vestibule-brand">' . $brand . '</div>';
}

function gom_auth_close(string $mode): string
{
    return '<a class="gom-vestibule-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-gom-auth-close' : '') . ' aria-label="' . esc_attr(gom_auth_text('close')) . '">&times;</a>';
}

function gom_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = gom_auth_text($key);
    }
    $colors = '--gom-auth-c:' . gom_member_look('brand') . ';--gom-auth-h:' . gom_member_look('header') . ';--gom-auth-a:' . gom_member_look('accent');
    return '<div class="gom-vestibule gom-vestibule-mode-' . esc_attr($mode) . '" data-gom-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GOM_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-gom-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="gom-vestibule-shade"' . ($mode === 'popup' ? ' data-gom-auth-close' : '') . '></div>'
        . gom_auth_frame($mode, gom_auth_panels($state))
        . '</div>';
}

function gom_auth_page(array $state): void
{
    if (gom_pretty_enabled()) {
        ob_start('gom_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(gom_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php gom_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GOM_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(gom_member_asset('css/auth.css')); ?>">
</head>
<body class="gom-vestibule-page">
<?php echo gom_auth_card('page', $state); ?>
<script src="<?php echo esc_url(gom_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
