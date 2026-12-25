<?php

defined('ABSPATH') || exit;

function ckkq_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'ckkq-turnstile-' . str_replace(array('ckkq_auth_', '_'), array('', '-'), $name);
    return '<div class="ckkq-turnstile-field"><label for="' . esc_attr($id) . '">' . esc_html(ckkq_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="ckkq-turnstile-eye" type="button" data-ckkq-auth-eye aria-label="' . esc_attr(ckkq_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(ckkq_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="ckkq-turnstile-hint">' . esc_html(ckkq_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function ckkq_auth_passwords(string $first, string $second): string
{
    return ckkq_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . ckkq_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function ckkq_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(ckkq_auth_url($view)) . '" data-ckkq-auth-go="' . esc_attr($view) . '">' . esc_html(ckkq_auth_text($label)) . '</a>';
}

function ckkq_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="ckkq-turnstile-foot">' . esc_html(ckkq_auth_text($text)) . ' ' . ckkq_auth_go($view, $label) . '</p>';
}

function ckkq_auth_other(string $view, string $label): string
{
    return '<p class="ckkq-turnstile-or"><span>' . esc_html(ckkq_auth_text('or')) . '</span></p>' . ckkq_auth_go($view, $label, 'ckkq-turnstile-ghost');
}

function ckkq_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(ckkq_auth_text($label)) . '</a>';
        }
    }
    return '<label class="ckkq-turnstile-agree"><input type="checkbox" name="ckkq_auth_agree" value="1" required><span>' . esc_html(ckkq_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(ckkq_auth_text('and')) . ' ', $links) . '</span></label>';
}

function ckkq_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="ckkq-turnstile-form" method="post" action="' . esc_url(ckkq_auth_url($view)) . '"' . ($otp !== '' ? ' data-ckkq-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="ckkq_auth_nonce" value="' . esc_attr(wp_create_nonce('ckkq_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="ckkq-turnstile-btn" type="submit">' . esc_html(ckkq_auth_text($button)) . '</button></form>';
}

function ckkq_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="ckkq-turnstile-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="ckkq-turnstile-panel" data-ckkq-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="ckkq-turnstile-title">' . esc_html(ckkq_auth_text($view . '_title')) . '</h1>'
        . '<p class="ckkq-turnstile-lead">' . esc_html(ckkq_auth_text($view . '_lead')) . '</p>'
        . '<div data-ckkq-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function ckkq_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return ckkq_auth_panel('setpass', $state, ckkq_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . ckkq_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => ckkq_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-ckkq-auth-email');
    $login = ckkq_auth_form('login', $state, ckkq_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . ckkq_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="ckkq-turnstile-row"><label class="ckkq-turnstile-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(ckkq_auth_text('remember')) . '</span></label>' . ckkq_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . ckkq_auth_other('code', 'code_title')
        . ckkq_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? ckkq_auth_form('register', $state, ckkq_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . ckkq_auth_passwords('ckkq_auth_pass', 'ckkq_auth_pass2') . ckkq_auth_agree(), 'register_button', 'register')
        : '<p class="ckkq-turnstile-alert">' . esc_html(ckkq_auth_text('registration_closed')) . '</p>';
    $code = '<form class="ckkq-turnstile-form" data-ckkq-auth-code novalidate>'
        . '<p class="ckkq-turnstile-sent">' . esc_html(ckkq_auth_text('otp_to')) . ' <b data-ckkq-auth-to></b></p>'
        . '<input class="ckkq-turnstile-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(ckkq_auth_text('otp_label')) . '">'
        . '<p class="ckkq-turnstile-note" data-ckkq-auth-note role="status"></p>'
        . '<button class="ckkq-turnstile-btn" type="submit">' . esc_html(ckkq_auth_text('otp_button')) . '</button>'
        . '<p class="ckkq-turnstile-row"><button class="ckkq-turnstile-text" type="button" data-ckkq-auth-back>' . esc_html(ckkq_auth_text('otp_back')) . '</button>'
        . '<button class="ckkq-turnstile-text" type="button" data-ckkq-auth-resend>' . esc_html(ckkq_auth_text('resend')) . '</button></p></form>';
    return ckkq_auth_panel('login', $state, $login)
        . ckkq_auth_panel('register', $state, $register . ckkq_auth_foot('have_account', 'login', 'login_now'))
        . ckkq_auth_panel('code', $state, ckkq_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . ckkq_auth_other('login', 'with_password') . ckkq_auth_foot('no_account', 'register', 'register_now'))
        . ckkq_auth_panel('lost', $state, ckkq_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . ckkq_auth_foot('remembered', 'login', 'login_now'))
        . ckkq_auth_panel('otp', $state, $code);
}

function ckkq_auth_brand(): string
{
    $brand = ckkq_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="ckkq-turnstile-brand">' . $brand . '</div>';
}

function ckkq_auth_close(string $mode): string
{
    return '<a class="ckkq-turnstile-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-ckkq-auth-close' : '') . ' aria-label="' . esc_attr(ckkq_auth_text('close')) . '">&times;</a>';
}

function ckkq_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = ckkq_auth_text($key);
    }
    $colors = '--ckkq-auth-c:' . ckkq_member_look('brand') . ';--ckkq-auth-h:' . ckkq_member_look('header') . ';--ckkq-auth-a:' . ckkq_member_look('accent');
    return '<div class="ckkq-turnstile ckkq-turnstile-mode-' . esc_attr($mode) . '" data-ckkq-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(CKKQ_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-ckkq-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="ckkq-turnstile-shade"' . ($mode === 'popup' ? ' data-ckkq-auth-close' : '') . '></div>'
        . ckkq_auth_frame($mode, ckkq_auth_panels($state))
        . '</div>';
}

function ckkq_auth_page(array $state): void
{
    if (ckkq_pretty_enabled()) {
        ob_start('ckkq_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(ckkq_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php ckkq_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(CKKQ_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(ckkq_member_asset('css/auth.css')); ?>">
</head>
<body class="ckkq-turnstile-page">
<?php echo ckkq_auth_card('page', $state); ?>
<script src="<?php echo esc_url(ckkq_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
