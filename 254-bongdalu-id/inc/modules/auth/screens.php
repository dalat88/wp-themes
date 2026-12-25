<?php

defined('ABSPATH') || exit;

function blu_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'blu-access-' . str_replace(array('blu_auth_', '_'), array('', '-'), $name);
    return '<div class="blu-access-field"><label for="' . esc_attr($id) . '">' . esc_html(blu_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="blu-access-eye" type="button" data-blu-auth-eye aria-label="' . esc_attr(blu_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(blu_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="blu-access-hint">' . esc_html(blu_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function blu_auth_passwords(string $first, string $second): string
{
    return blu_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . blu_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function blu_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(blu_auth_url($view)) . '" data-blu-auth-go="' . esc_attr($view) . '">' . esc_html(blu_auth_text($label)) . '</a>';
}

function blu_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="blu-access-foot">' . esc_html(blu_auth_text($text)) . ' ' . blu_auth_go($view, $label) . '</p>';
}

function blu_auth_other(string $view, string $label): string
{
    return '<p class="blu-access-or"><span>' . esc_html(blu_auth_text('or')) . '</span></p>' . blu_auth_go($view, $label, 'blu-access-ghost');
}

function blu_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(blu_auth_text($label)) . '</a>';
        }
    }
    return '<label class="blu-access-agree"><input type="checkbox" name="blu_auth_agree" value="1" required><span>' . esc_html(blu_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(blu_auth_text('and')) . ' ', $links) . '</span></label>';
}

function blu_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="blu-access-form" method="post" action="' . esc_url(blu_auth_url($view)) . '"' . ($otp !== '' ? ' data-blu-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="blu_auth_nonce" value="' . esc_attr(wp_create_nonce('blu_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="blu-access-btn" type="submit">' . esc_html(blu_auth_text($button)) . '</button></form>';
}

function blu_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="blu-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="blu-access-panel" data-blu-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="blu-access-title">' . esc_html(blu_auth_text($view . '_title')) . '</h1>'
        . '<p class="blu-access-lead">' . esc_html(blu_auth_text($view . '_lead')) . '</p>'
        . '<div data-blu-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function blu_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return blu_auth_panel('setpass', $state, blu_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . blu_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => blu_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-blu-auth-email');
    $login = blu_auth_form('login', $state, blu_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . blu_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="blu-access-row"><label class="blu-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(blu_auth_text('remember')) . '</span></label>' . blu_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . blu_auth_other('code', 'code_title')
        . blu_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? blu_auth_form('register', $state, blu_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . blu_auth_passwords('blu_auth_pass', 'blu_auth_pass2') . blu_auth_agree(), 'register_button', 'register')
        : '<p class="blu-access-alert">' . esc_html(blu_auth_text('registration_closed')) . '</p>';
    $code = '<form class="blu-access-form" data-blu-auth-code novalidate>'
        . '<p class="blu-access-sent">' . esc_html(blu_auth_text('otp_to')) . ' <b data-blu-auth-to></b></p>'
        . '<input class="blu-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(blu_auth_text('otp_label')) . '">'
        . '<p class="blu-access-note" data-blu-auth-note role="status"></p>'
        . '<button class="blu-access-btn" type="submit">' . esc_html(blu_auth_text('otp_button')) . '</button>'
        . '<p class="blu-access-row"><button class="blu-access-text" type="button" data-blu-auth-back>' . esc_html(blu_auth_text('otp_back')) . '</button>'
        . '<button class="blu-access-text" type="button" data-blu-auth-resend>' . esc_html(blu_auth_text('resend')) . '</button></p></form>';
    return blu_auth_panel('login', $state, $login)
        . blu_auth_panel('register', $state, $register . blu_auth_foot('have_account', 'login', 'login_now'))
        . blu_auth_panel('code', $state, blu_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . blu_auth_other('login', 'with_password') . blu_auth_foot('no_account', 'register', 'register_now'))
        . blu_auth_panel('lost', $state, blu_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . blu_auth_foot('remembered', 'login', 'login_now'))
        . blu_auth_panel('otp', $state, $code);
}

function blu_auth_brand(): string
{
    $brand = blu_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="blu-access-brand">' . $brand . '</div>';
}

function blu_auth_close(string $mode): string
{
    return '<a class="blu-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-blu-auth-close' : '') . ' aria-label="' . esc_attr(blu_auth_text('close')) . '">&times;</a>';
}

function blu_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = blu_auth_text($key);
    }
    $colors = '--blu-auth-c:' . blu_member_look('brand') . ';--blu-auth-h:' . blu_member_look('header') . ';--blu-auth-a:' . blu_member_look('accent');
    return '<div class="blu-access blu-access-mode-' . esc_attr($mode) . '" data-blu-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BLU_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-blu-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="blu-access-shade"' . ($mode === 'popup' ? ' data-blu-auth-close' : '') . '></div>'
        . blu_auth_frame($mode, blu_auth_panels($state))
        . '</div>';
}

function blu_auth_page(array $state): void
{
    if (blu_pretty_enabled()) {
        ob_start('blu_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(blu_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php blu_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BLU_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(blu_member_asset('css/auth.css')); ?>">
</head>
<body class="blu-access-page">
<?php echo blu_auth_card('page', $state); ?>
<script src="<?php echo esc_url(blu_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
