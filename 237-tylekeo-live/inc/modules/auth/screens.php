<?php

defined('ABSPATH') || exit;

function tll_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'tll-access-' . str_replace(array('tll_auth_', '_'), array('', '-'), $name);
    return '<div class="tll-access-field"><label for="' . esc_attr($id) . '">' . esc_html(tll_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="tll-access-eye" type="button" data-tll-auth-eye aria-label="' . esc_attr(tll_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(tll_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="tll-access-hint">' . esc_html(tll_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function tll_auth_passwords(string $first, string $second): string
{
    return tll_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . tll_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function tll_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(tll_auth_url($view)) . '" data-tll-auth-go="' . esc_attr($view) . '">' . esc_html(tll_auth_text($label)) . '</a>';
}

function tll_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="tll-access-foot">' . esc_html(tll_auth_text($text)) . ' ' . tll_auth_go($view, $label) . '</p>';
}

function tll_auth_other(string $view, string $label): string
{
    return '<p class="tll-access-or"><span>' . esc_html(tll_auth_text('or')) . '</span></p>' . tll_auth_go($view, $label, 'tll-access-ghost');
}

function tll_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(tll_auth_text($label)) . '</a>';
        }
    }
    return '<label class="tll-access-agree"><input type="checkbox" name="tll_auth_agree" value="1" required><span>' . esc_html(tll_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(tll_auth_text('and')) . ' ', $links) . '</span></label>';
}

function tll_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="tll-access-form" method="post" action="' . esc_url(tll_auth_url($view)) . '"' . ($otp !== '' ? ' data-tll-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="tll_auth_nonce" value="' . esc_attr(wp_create_nonce('tll_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="tll-access-btn" type="submit">' . esc_html(tll_auth_text($button)) . '</button></form>';
}

function tll_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="tll-access-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="tll-access-panel" data-tll-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="tll-access-title">' . esc_html(tll_auth_text($view . '_title')) . '</h1>'
        . '<p class="tll-access-lead">' . esc_html(tll_auth_text($view . '_lead')) . '</p>'
        . '<div data-tll-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function tll_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return tll_auth_panel('setpass', $state, tll_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . tll_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => tll_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-tll-auth-email');
    $login = tll_auth_form('login', $state, tll_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . tll_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="tll-access-row"><label class="tll-access-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(tll_auth_text('remember')) . '</span></label>' . tll_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . tll_auth_other('code', 'code_title')
        . tll_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? tll_auth_form('register', $state, tll_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . tll_auth_passwords('tll_auth_pass', 'tll_auth_pass2') . tll_auth_agree(), 'register_button', 'register')
        : '<p class="tll-access-alert">' . esc_html(tll_auth_text('registration_closed')) . '</p>';
    $code = '<form class="tll-access-form" data-tll-auth-code novalidate>'
        . '<p class="tll-access-sent">' . esc_html(tll_auth_text('otp_to')) . ' <b data-tll-auth-to></b></p>'
        . '<input class="tll-access-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(tll_auth_text('otp_label')) . '">'
        . '<p class="tll-access-note" data-tll-auth-note role="status"></p>'
        . '<button class="tll-access-btn" type="submit">' . esc_html(tll_auth_text('otp_button')) . '</button>'
        . '<p class="tll-access-row"><button class="tll-access-text" type="button" data-tll-auth-back>' . esc_html(tll_auth_text('otp_back')) . '</button>'
        . '<button class="tll-access-text" type="button" data-tll-auth-resend>' . esc_html(tll_auth_text('resend')) . '</button></p></form>';
    return tll_auth_panel('login', $state, $login)
        . tll_auth_panel('register', $state, $register . tll_auth_foot('have_account', 'login', 'login_now'))
        . tll_auth_panel('code', $state, tll_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . tll_auth_other('login', 'with_password') . tll_auth_foot('no_account', 'register', 'register_now'))
        . tll_auth_panel('lost', $state, tll_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . tll_auth_foot('remembered', 'login', 'login_now'))
        . tll_auth_panel('otp', $state, $code);
}

function tll_auth_brand(): string
{
    $brand = tll_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="tll-access-brand">' . $brand . '</div>';
}

function tll_auth_close(string $mode): string
{
    return '<a class="tll-access-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-tll-auth-close' : '') . ' aria-label="' . esc_attr(tll_auth_text('close')) . '">&times;</a>';
}

function tll_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = tll_auth_text($key);
    }
    $colors = '--tll-auth-c:' . tll_member_look('brand') . ';--tll-auth-h:' . tll_member_look('header') . ';--tll-auth-a:' . tll_member_look('accent');
    return '<div class="tll-access tll-access-mode-' . esc_attr($mode) . '" data-tll-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(TLL_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-tll-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="tll-access-shade"' . ($mode === 'popup' ? ' data-tll-auth-close' : '') . '></div>'
        . tll_auth_frame($mode, tll_auth_panels($state))
        . '</div>';
}

function tll_auth_page(array $state): void
{
    if (tll_pretty_enabled()) {
        ob_start('tll_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(tll_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php tll_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(TLL_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(tll_member_asset('css/auth.css')); ?>">
</head>
<body class="tll-access-page">
<?php echo tll_auth_card('page', $state); ?>
<script src="<?php echo esc_url(tll_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
