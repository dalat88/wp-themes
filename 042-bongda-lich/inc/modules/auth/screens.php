<?php

defined('ABSPATH') || exit;

function bdli_auth_field(string $name, string $type, string $label, string $value = '', string $attrs = '', string $hint = ''): string
{
    $id = 'bdli-vestibule-' . str_replace(array('bdli_auth_', '_'), array('', '-'), $name);
    return '<div class="bdli-vestibule-field"><label for="' . esc_attr($id) . '">' . esc_html(bdli_auth_text($label)) . '</label>'
        . '<input id="' . esc_attr($id) . '" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" ' . $attrs . ' required>'
        . ($type === 'password' ? '<button class="bdli-vestibule-eye" type="button" data-bdli-auth-eye aria-label="' . esc_attr(bdli_auth_text('show_password')) . '" aria-pressed="false">' . esc_html(bdli_auth_text('show')) . '</button>' : '')
        . ($hint !== '' ? '<small class="bdli-vestibule-hint">' . esc_html(bdli_auth_text($hint)) . '</small>' : '')
        . '</div>';
}

function bdli_auth_passwords(string $first, string $second): string
{
    return bdli_auth_field($first, 'password', 'password_label', '', 'autocomplete="new-password" minlength="8"', 'password_hint')
        . bdli_auth_field($second, 'password', 'password2_label', '', 'autocomplete="new-password" minlength="8"');
}

function bdli_auth_go(string $view, string $label, string $class = ''): string
{
    return '<a' . ($class ? ' class="' . esc_attr($class) . '"' : '') . ' href="' . esc_url(bdli_auth_url($view)) . '" data-bdli-auth-go="' . esc_attr($view) . '">' . esc_html(bdli_auth_text($label)) . '</a>';
}

function bdli_auth_foot(string $text, string $view, string $label): string
{
    return '<p class="bdli-vestibule-foot">' . esc_html(bdli_auth_text($text)) . ' ' . bdli_auth_go($view, $label) . '</p>';
}

function bdli_auth_other(string $view, string $label): string
{
    return '<p class="bdli-vestibule-or"><span>' . esc_html(bdli_auth_text('or')) . '</span></p>' . bdli_auth_go($view, $label, 'bdli-vestibule-ghost');
}

function bdli_auth_agree(): string
{
    $links = array();
    foreach (array('dieu-khoan-su-dung' => 'terms', 'chinh-sach-bao-mat' => 'privacy') as $slug => $label) {
        $page = get_page_by_path($slug);
        if ($page && $page->post_status === 'publish') {
            $links[] = '<a href="' . esc_url(get_permalink($page)) . '" target="_blank" rel="noopener">' . esc_html(bdli_auth_text($label)) . '</a>';
        }
    }
    return '<label class="bdli-vestibule-agree"><input type="checkbox" name="bdli_auth_agree" value="1" required><span>' . esc_html(bdli_auth_text($links ? 'agree' : 'agree_age')) . ' ' . implode(' ' . esc_html(bdli_auth_text('and')) . ' ', $links) . '</span></label>';
}

function bdli_auth_form(string $view, array $state, string $fields, string $button, string $otp = ''): string
{
    $proof = $otp !== '' && $state['view'] === $view ? $state['proof'] : '';
    return '<form class="bdli-vestibule-form" method="post" action="' . esc_url(bdli_auth_url($view)) . '"' . ($otp !== '' ? ' data-bdli-auth-otp="' . esc_attr($otp) . '"' : '') . '>'
        . $fields
        . '<input type="hidden" name="redirect_to" value="' . esc_attr($state['to']) . '">'
        . '<input type="hidden" name="bdli_auth_nonce" value="' . esc_attr(wp_create_nonce('bdli_auth_' . $view)) . '">'
        . ($otp !== '' ? '<input type="hidden" name="otp_proof" value="' . esc_attr($proof) . '">' : '')
        . '<button class="bdli-vestibule-btn" type="submit">' . esc_html(bdli_auth_text($button)) . '</button></form>';
}

function bdli_auth_panel(string $view, array $state, string $body): string
{
    $active = $state['view'] === $view;
    $alerts = '';
    if ($active) {
        foreach ($state['errors']->get_error_messages() as $message) {
            $alerts .= '<p class="bdli-vestibule-alert" role="alert">' . esc_html(wp_strip_all_tags($message)) . '</p>';
        }
    }
    return '<section class="bdli-vestibule-panel" data-bdli-auth-view="' . esc_attr($view) . '"' . ($active ? '' : ' hidden') . '>'
        . '<h1 class="bdli-vestibule-title">' . esc_html(bdli_auth_text($view . '_title')) . '</h1>'
        . '<p class="bdli-vestibule-lead">' . esc_html(bdli_auth_text($view . '_lead')) . '</p>'
        . '<div data-bdli-auth-alerts>' . $alerts . '</div>' . $body . '</section>';
}

function bdli_auth_panels(array $state): string
{
    if ($state['view'] === 'setpass') {
        return bdli_auth_panel('setpass', $state, bdli_auth_form('setpass', $state, '<input type="hidden" name="key" value="' . esc_attr($state['key']) . '">'
            . '<input type="hidden" name="username" value="' . esc_attr($state['login']) . '" autocomplete="username">' . bdli_auth_passwords('pass1', 'pass2'), 'setpass_button'));
    }
    $email = fn (string $view, string $name) => bdli_auth_field($name, 'email', 'email_label', $state['view'] === $view ? $state['email'] : '', 'autocomplete="email" inputmode="email" data-bdli-auth-email');
    $login = bdli_auth_form('login', $state, bdli_auth_field('log', 'text', 'user_label', $state['view'] === 'login' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none"')
        . bdli_auth_field('pwd', 'password', 'password_label', '', 'autocomplete="current-password"')
        . '<p class="bdli-vestibule-row"><label class="bdli-vestibule-agree"><input type="checkbox" name="rememberme" value="forever" checked><span>' . esc_html(bdli_auth_text('remember')) . '</span></label>' . bdli_auth_go('lost', 'forgot') . '</p>', 'login_button')
        . bdli_auth_other('code', 'code_title')
        . bdli_auth_foot('no_account', 'register', 'register_now');
    $register = get_option('users_can_register')
        ? bdli_auth_form('register', $state, bdli_auth_field('user_login', 'text', 'username_label', $state['view'] === 'register' ? $state['login'] : '', 'autocomplete="username" autocapitalize="none" minlength="4" maxlength="24"', 'username_hint')
            . $email('register', 'user_email') . bdli_auth_passwords('bdli_auth_pass', 'bdli_auth_pass2') . bdli_auth_agree(), 'register_button', 'register')
        : '<p class="bdli-vestibule-alert">' . esc_html(bdli_auth_text('registration_closed')) . '</p>';
    $code = '<form class="bdli-vestibule-form" data-bdli-auth-code novalidate>'
        . '<p class="bdli-vestibule-sent">' . esc_html(bdli_auth_text('otp_to')) . ' <b data-bdli-auth-to></b></p>'
        . '<input class="bdli-vestibule-code" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" aria-label="' . esc_attr(bdli_auth_text('otp_label')) . '">'
        . '<p class="bdli-vestibule-note" data-bdli-auth-note role="status"></p>'
        . '<button class="bdli-vestibule-btn" type="submit">' . esc_html(bdli_auth_text('otp_button')) . '</button>'
        . '<p class="bdli-vestibule-row"><button class="bdli-vestibule-text" type="button" data-bdli-auth-back>' . esc_html(bdli_auth_text('otp_back')) . '</button>'
        . '<button class="bdli-vestibule-text" type="button" data-bdli-auth-resend>' . esc_html(bdli_auth_text('resend')) . '</button></p></form>';
    return bdli_auth_panel('login', $state, $login)
        . bdli_auth_panel('register', $state, $register . bdli_auth_foot('have_account', 'login', 'login_now'))
        . bdli_auth_panel('code', $state, bdli_auth_form('code', $state, $email('code', 'code_email'), 'send_code', 'login') . bdli_auth_other('login', 'with_password') . bdli_auth_foot('no_account', 'register', 'register_now'))
        . bdli_auth_panel('lost', $state, bdli_auth_form('lost', $state, $email('lost', 'lost_email'), 'send_code', 'reset') . bdli_auth_foot('remembered', 'login', 'login_now'))
        . bdli_auth_panel('otp', $state, $code);
}

function bdli_auth_brand(): string
{
    $brand = bdli_member_look('logo');
    if ($brand === '') {
        $brand = has_custom_logo() ? get_custom_logo() : '<a href="' . esc_url(home_url('/')) . '"><strong>' . esc_html(get_bloginfo('name')) . '</strong></a>';
    }
    return '<div class="bdli-vestibule-brand">' . $brand . '</div>';
}

function bdli_auth_close(string $mode): string
{
    return '<a class="bdli-vestibule-x" href="' . esc_url(home_url('/')) . '"' . ($mode === 'popup' ? ' data-bdli-auth-close' : '') . ' aria-label="' . esc_attr(bdli_auth_text('close')) . '">&times;</a>';
}

function bdli_auth_card(string $mode, array $state): string
{
    $said = array();
    foreach (array('sending', 'delivered', 'checking', 'short', 'wrong', 'many', 'wait', 'email', 'site', 'net', 'server', 'resend', 'show', 'hide') as $key) {
        $said[$key] = bdli_auth_text($key);
    }
    $colors = '--bdli-auth-c:' . bdli_member_look('brand') . ';--bdli-auth-h:' . bdli_member_look('header') . ';--bdli-auth-a:' . bdli_member_look('accent');
    return '<div class="bdli-vestibule bdli-vestibule-mode-' . esc_attr($mode) . '" data-bdli-auth data-view="' . esc_attr($state['view']) . '" data-api="' . esc_url(BDLI_AUTH_API) . '" style="' . esc_attr($colors) . '">'
        . '<script type="application/json" data-bdli-auth-text>' . wp_json_encode($said, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>'
        . '<div class="bdli-vestibule-shade"' . ($mode === 'popup' ? ' data-bdli-auth-close' : '') . '></div>'
        . bdli_auth_frame($mode, bdli_auth_panels($state))
        . '</div>';
}

function bdli_auth_page(array $state): void
{
    if (bdli_pretty_enabled()) {
        ob_start('bdli_pretty_buffer');
    }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html(bdli_auth_text($state['view'] . '_title') . ' - ' . get_bloginfo('name')); ?></title>
<?php wp_site_icon(); ?>
<?php bdli_head_icons(); ?>
<link rel="preconnect" href="<?php echo esc_url(BDLI_AUTH_API); ?>" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url(bdli_member_asset('css/auth.css')); ?>">
</head>
<body class="bdli-vestibule-page">
<?php echo bdli_auth_card('page', $state); ?>
<script src="<?php echo esc_url(bdli_member_asset('js/auth.js')); ?>" defer></script>
</body>
</html>
<?php
}
