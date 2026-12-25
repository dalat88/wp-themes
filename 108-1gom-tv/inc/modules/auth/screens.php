<?php

defined('ABSPATH') || exit;

function gotv_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'gotv-access-' . str_replace(array('gotv_auth_', '_'), array('', '-'), $name);
    return '<div class="gotv-access-field"><label for="' . esc_attr($id) . '">' . esc_html(gotv_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="gotv-access-eye" type="button" data-gotv-auth-eye aria-label="' . esc_attr(gotv_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(gotv_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="gotv-access-hint">' . esc_html(gotv_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function gotv_auth_passwords(string $first, string $second): string
{
    return gotv_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . gotv_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function gotv_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(gotv_auth_url($view)) . '" data-gotv-auth-go="' . esc_attr($view) . '">' . esc_html(gotv_auth_text($label)) . '</a>';
}

function gotv_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="gotv-access-foot">' . esc_html(gotv_auth_text($text)) . ' ' . gotv_auth_go($view, $label) . '</p>';
}

function gotv_auth_other(string $view, string $label): string
{
    return '<p class="gotv-access-or"><span>' . esc_html(gotv_auth_text('or')) . '</span></p>' . gotv_auth_go($view, $label, 'gotv-access-ghost');
}

function gotv_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(gotv_auth_text($label)) . '</a>';
        }
    }
    return '<label class="gotv-access-agree"><input type="checkbox" name="gotv_auth_agree" value="1" required><span>' . esc_html(gotv_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(gotv_auth_text('and')) . ' ', $links) . '</span></label>';
}

function gotv_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="gotv-access-form" method="post" action="' . esc_url(gotv_auth_url($view)) . '"' . ($otp !== '' ? ' data-gotv-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="gotv_auth_nonce" value="' . esc_attr(wp_create_nonce('gotv_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="gotv-access-btn" type="submit">' . esc_html(gotv_auth_text($button)) . '</button></form>';
}

function gotv_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="gotv-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="gotv-access-panel" data-gotv-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="gotv-access-title">' . esc_html(gotv_auth_text($view . '_title')) . '</h1>'
        . '<p class="gotv-access-lead">' . esc_html(gotv_auth_text($view . '_lead')) . '</p>'
        . '<div data-gotv-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function gotv_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return gotv_auth_panel('setpass', $state, gotv_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . gotv_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => gotv_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-gotv-auth-email');
    $login = gotv_auth_form('login', $state, gotv_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . gotv_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="gotv-access-row"><label class="gotv-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(gotv_auth_text('remember')) . '</span></label>' . gotv_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . gotv_auth_other('code', 'code_title')
        . gotv_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? gotv_auth_form('register', $state, gotv_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . gotv_auth_passwords('gotv_auth_pass', 'gotv_auth_pass2') . gotv_auth_agree(), 'register_button', 'register')
        : '<p class="gotv-access-alert">' . esc_html(gotv_auth_text('registration_closed')) . '</p>';
    $code = '<form class="gotv-access-form" data-gotv-auth-code novalidate>'
        . '<p class="gotv-access-sent">' . esc_html(gotv_auth_text('otp_to')) . ' <b data-gotv-auth-to></b></p>'
        . '<input class="gotv-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(gotv_auth_text('otp_label')) . '">'
        . '<p class="gotv-access-note" data-gotv-auth-note role="status"></p>'
        . '<button class="gotv-access-btn" type="submit">' . esc_html(gotv_auth_text('otp_button')) . '</button>'
        . '<p class="gotv-access-row"><button class="gotv-access-text" type="button" data-gotv-auth-back>' . esc_html(gotv_auth_text('otp_back')) . '</button>'
        . '<button class="gotv-access-text" type="button" data-gotv-auth-resend>' . esc_html(gotv_auth_text('resend')) . '</button></p></form>';
    return gotv_auth_panel('login', $state, $login)
        . gotv_auth_panel('register', $state, $register . gotv_auth_foot('have_account', 'login', 'login_now'))
        . gotv_auth_panel('code', $state, gotv_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . gotv_auth_other('login', 'with_password') . gotv_auth_foot('no_account', 'register', 'register_now'))
        . gotv_auth_panel('lost', $state, gotv_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . gotv_auth_foot('remembered', 'login', 'login_now'))
        . gotv_auth_panel('otp', $state, $code);
}

function gotv_auth_brand(): string
{
    $brand = gotv_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="gotv-access-brand">' . $brand . '</div>';
}

function gotv_auth_close(string $mode): string
{
    return '<a class="gotv-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-gotv-auth-close' : '') . ' aria-label="' . esc_attr(gotv_auth_text('close')) . '">&times;</a>';
}

function gotv_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = gotv_auth_text($key);
    }
    $colors = '--gotv-auth-c:' . gotv_member_look('brand') . ';--gotv-auth-h:' . gotv_member_look('header') . ';--gotv-auth-a:' . gotv_member_look('accent');
    return '<div class="gotv-access gotv-access-mode-' . esc_attr($mode) . '" data-gotv-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(GOTV_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-gotv-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="gotv-access-shade"' . ($mode === 'popup' ? ' data-gotv-auth-close' : '') . '></div>'
        . gotv_auth_frame($mode, gotv_auth_panels($state))
        . '</div>';
}

function gotv_auth_page(array $state): void
{
    if (gotv_pretty_enabled()) {
        ob_start('gotv_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(gotv_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php gotv_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(GOTV_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(gotv_member_asset('css/auth.css')); ?>">
</head>
<body class="gotv-access-page">
<?php echo gotv_auth_card('page', $state); ?>
<script src="<?php echo esc_url(gotv_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
