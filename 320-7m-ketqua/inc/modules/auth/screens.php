<?php

defined('ABSPATH') || exit;

function svkq_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'm7-checkpoint-' . str_replace(array('svkq_auth_', '_'), array('', '-'), $name);
    return '<div class="m7-checkpoint-field"><label for="' . esc_attr($id) . '">' . esc_html(svkq_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="m7-checkpoint-eye" type="button" data-m7-auth-eye aria-label="' . esc_attr(svkq_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(svkq_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="m7-checkpoint-hint">' . esc_html(svkq_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function svkq_auth_passwords(string $first, string $second): string
{
    return svkq_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . svkq_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function svkq_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(svkq_auth_url($view)) . '" data-m7-auth-go="' . esc_attr($view) . '">' . esc_html(svkq_auth_text($label)) . '</a>';
}

function svkq_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="m7-checkpoint-foot">' . esc_html(svkq_auth_text($text)) . ' ' . svkq_auth_go($view, $label) . '</p>';
}

function svkq_auth_other(string $view, string $label): string
{
    return '<p class="m7-checkpoint-or"><span>' . esc_html(svkq_auth_text('or')) . '</span></p>' . svkq_auth_go($view, $label, 'm7-checkpoint-ghost');
}

function svkq_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(svkq_auth_text($label)) . '</a>';
        }
    }
    return '<label class="m7-checkpoint-agree"><input type="checkbox" name="svkq_auth_agree" value="1" required><span>' . esc_html(svkq_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(svkq_auth_text('and')) . ' ', $links) . '</span></label>';
}

function svkq_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="m7-checkpoint-form" method="post" action="' . esc_url(svkq_auth_url($view)) . '"' . ($otp !== '' ? ' data-m7-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="svkq_auth_nonce" value="' . esc_attr(wp_create_nonce('svkq_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="m7-checkpoint-btn" type="submit">' . esc_html(svkq_auth_text($button)) . '</button></form>';
}

function svkq_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="m7-checkpoint-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="m7-checkpoint-panel" data-m7-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="m7-checkpoint-title">' . esc_html(svkq_auth_text($view . '_title')) . '</h1>'
        . '<p class="m7-checkpoint-lead">' . esc_html(svkq_auth_text($view . '_lead')) . '</p>'
        . '<div data-m7-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function svkq_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return svkq_auth_panel('setpass', $state, svkq_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . svkq_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => svkq_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-m7-auth-email');
    $login = svkq_auth_form('login', $state, svkq_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . svkq_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="m7-checkpoint-row"><label class="m7-checkpoint-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(svkq_auth_text('remember')) . '</span></label>' . svkq_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . svkq_auth_other('code', 'code_title')
        . svkq_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? svkq_auth_form('register', $state, svkq_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . svkq_auth_passwords('svkq_auth_pass', 'svkq_auth_pass2') . svkq_auth_agree(), 'register_button', 'register')
        : '<p class="m7-checkpoint-alert">' . esc_html(svkq_auth_text('registration_closed')) . '</p>';
    $code = '<form class="m7-checkpoint-form" data-m7-auth-code novalidate>'
        . '<p class="m7-checkpoint-sent">' . esc_html(svkq_auth_text('otp_to')) . ' <b data-m7-auth-to></b></p>'
        . '<input class="m7-checkpoint-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(svkq_auth_text('otp_label')) . '">'
        . '<p class="m7-checkpoint-note" data-m7-auth-note role="status"></p>'
        . '<button class="m7-checkpoint-btn" type="submit">' . esc_html(svkq_auth_text('otp_button')) . '</button>'
        . '<p class="m7-checkpoint-row"><button class="m7-checkpoint-text" type="button" data-m7-auth-back>' . esc_html(svkq_auth_text('otp_back')) . '</button>'
        . '<button class="m7-checkpoint-text" type="button" data-m7-auth-resend>' . esc_html(svkq_auth_text('resend')) . '</button></p></form>';
    return svkq_auth_panel('login', $state, $login)
        . svkq_auth_panel('register', $state, $register . svkq_auth_foot('have_account', 'login', 'login_now'))
        . svkq_auth_panel('code', $state, svkq_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . svkq_auth_other('login', 'with_password') . svkq_auth_foot('no_account', 'register', 'register_now'))
        . svkq_auth_panel('lost', $state, svkq_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . svkq_auth_foot('remembered', 'login', 'login_now'))
        . svkq_auth_panel('otp', $state, $code);
}

function svkq_auth_brand(): string
{
    $brand = svkq_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="m7-checkpoint-brand">' . $brand . '</div>';
}

function svkq_auth_close(string $mode): string
{
    return '<a class="m7-checkpoint-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . ' aria-label="' . esc_attr(svkq_auth_text('close')) . '">&times;</a>';
}

function svkq_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = svkq_auth_text($key);
    }
    $colors = '--m7-auth-c:' . svkq_member_look('brand') . ';--m7-auth-h:' . svkq_member_look('header') . ';--m7-auth-a:' . svkq_member_look('accent');
    return '<div class="m7-checkpoint m7-checkpoint-mode-' . esc_attr($mode) . '" data-m7-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(SVKQ_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-m7-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="m7-checkpoint-shade"' . ($mode === 'popup' ? ' data-m7-auth-close' : '') . '></div>'
        . svkq_auth_frame($mode, svkq_auth_panels($state))
        . '</div>';
}

function svkq_auth_page(array $state): void
{
    if (svkq_pretty_enabled()) {
        ob_start('svkq_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(svkq_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php svkq_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(SVKQ_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(svkq_member_asset('css/auth.css')); ?>">
</head>
<body class="m7-checkpoint-page">
<?php echo svkq_auth_card('page', $state); ?>
<script src="<?php echo esc_url(svkq_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
