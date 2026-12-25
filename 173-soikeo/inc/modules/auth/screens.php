<?php

defined('ABSPATH') || exit;

function skb_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'skb-idcheck-' . str_replace(array('skb_auth_', '_'), array('', '-'), $name);
    return '<div class="skb-idcheck-field"><label for="' . esc_attr($id) . '">' . esc_html(skb_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="skb-idcheck-eye" type="button" data-skb-auth-eye aria-label="' . esc_attr(skb_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(skb_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="skb-idcheck-hint">' . esc_html(skb_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function skb_auth_passwords(string $first, string $second): string
{
    return skb_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . skb_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function skb_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(skb_auth_url($view)) . '" data-skb-auth-go="' . esc_attr($view) . '">' . esc_html(skb_auth_text($label)) . '</a>';
}

function skb_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="skb-idcheck-foot">' . esc_html(skb_auth_text($text)) . ' ' . skb_auth_go($view, $label) . '</p>';
}

function skb_auth_other(string $view, string $label): string
{
    return '<p class="skb-idcheck-or"><span>' . esc_html(skb_auth_text('or')) . '</span></p>' . skb_auth_go($view, $label, 'skb-idcheck-ghost');
}

function skb_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(skb_auth_text($label)) . '</a>';
        }
    }
    return '<label class="skb-idcheck-agree"><input type="checkbox" name="skb_auth_agree" value="1" required><span>' . esc_html(skb_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(skb_auth_text('and')) . ' ', $links) . '</span></label>';
}

function skb_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="skb-idcheck-form" method="post" action="' . esc_url(skb_auth_url($view)) . '"' . ($otp !== '' ? ' data-skb-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="skb_auth_nonce" value="' . esc_attr(wp_create_nonce('skb_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="skb-idcheck-btn" type="submit">' . esc_html(skb_auth_text($button)) . '</button></form>';
}

function skb_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="skb-idcheck-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="skb-idcheck-panel" data-skb-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="skb-idcheck-title">' . esc_html(skb_auth_text($view . '_title')) . '</h1>'
        . '<p class="skb-idcheck-lead">' . esc_html(skb_auth_text($view . '_lead')) . '</p>'
        . '<div data-skb-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function skb_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return skb_auth_panel('setpass', $state, skb_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . skb_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => skb_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-skb-auth-email');
    $login = skb_auth_form('login', $state, skb_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . skb_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="skb-idcheck-row"><label class="skb-idcheck-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(skb_auth_text('remember')) . '</span></label>' . skb_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . skb_auth_other('code', 'code_title')
        . skb_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? skb_auth_form('register', $state, skb_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . skb_auth_passwords('skb_auth_pass', 'skb_auth_pass2') . skb_auth_agree(), 'register_button', 'register')
        : '<p class="skb-idcheck-alert">' . esc_html(skb_auth_text('registration_closed')) . '</p>';
    $code = '<form class="skb-idcheck-form" data-skb-auth-code novalidate>'
        . '<p class="skb-idcheck-sent">' . esc_html(skb_auth_text('otp_to')) . ' <b data-skb-auth-to></b></p>'
        . '<input class="skb-idcheck-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(skb_auth_text('otp_label')) . '">'
        . '<p class="skb-idcheck-note" data-skb-auth-note role="status"></p>'
        . '<button class="skb-idcheck-btn" type="submit">' . esc_html(skb_auth_text('otp_button')) . '</button>'
        . '<p class="skb-idcheck-row"><button class="skb-idcheck-text" type="button" data-skb-auth-back>' . esc_html(skb_auth_text('otp_back')) . '</button>'
        . '<button class="skb-idcheck-text" type="button" data-skb-auth-resend>' . esc_html(skb_auth_text('resend')) . '</button></p></form>';
    return skb_auth_panel('login', $state, $login)
        . skb_auth_panel('register', $state, $register . skb_auth_foot('have_account', 'login', 'login_now'))
        . skb_auth_panel('code', $state, skb_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . skb_auth_other('login', 'with_password') . skb_auth_foot('no_account', 'register', 'register_now'))
        . skb_auth_panel('lost', $state, skb_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . skb_auth_foot('remembered', 'login', 'login_now'))
        . skb_auth_panel('otp', $state, $code);
}

function skb_auth_brand(): string
{
    $brand = skb_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="skb-idcheck-brand">' . $brand . '</div>';
}

function skb_auth_close(string $mode): string
{
    return '<a class="skb-idcheck-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-skb-auth-close' : '') . ' aria-label="' . esc_attr(skb_auth_text('close')) . '">&times;</a>';
}

function skb_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = skb_auth_text($key);
    }
    $colors = '--skb-auth-c:' . skb_member_look('brand') . ';--skb-auth-h:' . skb_member_look('header') . ';--skb-auth-a:' . skb_member_look('accent');
    return '<div class="skb-idcheck skb-idcheck-mode-' . esc_attr($mode) . '" data-skb-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SKB_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-skb-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="skb-idcheck-shade"' . ($mode === 'popup' ? ' data-skb-auth-close' : '') . '></div>'
        . skb_auth_frame($mode, skb_auth_panels($state))
        . '</div>';
}

function skb_auth_page(array $state): void
{
    if (skb_pretty_enabled()) {
        ob_start('skb_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(skb_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php skb_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SKB_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(skb_member_asset('css/auth.css')); ?>">
</head>
<body class="skb-idcheck-page">
<?php echo skb_auth_card('page', $state); ?>
<script src="<?php echo esc_url(skb_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
