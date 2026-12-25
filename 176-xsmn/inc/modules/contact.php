<?php
defined('ABSPATH') || exit;

function smn_contact_email(): string
{
    $own = (string) get_option('smn_contact_email', '');
    return $own !== '' ? $own : 'lienhe@' . preg_replace('/^www\./', '', (string) wp_parse_url(home_url(), PHP_URL_HOST));
}

add_shortcode('smn_email', function (): string {
    $email = antispambot(smn_contact_email());
    return '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
});

add_action('admin_init', function () {
    register_setting('general', 'smn_contact_email', array('type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => ''));
    add_settings_field('smn_contact_email', 'Email liên hệ công khai', function () {
        printf(
            '<input name="smn_contact_email" id="smn_contact_email" type="email" class="regular-text" value="%s"><p class="description">Hiện trên trang Liên hệ và các trang chính sách. Đang dùng: %s</p>',
            esc_attr((string) get_option('smn_contact_email', '')),
            esc_html(smn_contact_email())
        );
    }, 'general', 'default', array('label_for' => 'smn_contact_email'));
});
