<?php
defined('ABSPATH') || exit;

function smb_contact_email(): string
{
    $own = (string) get_option('smb_contact_email', '');
    return $own !== '' ? $own : 'lienhe@' . preg_replace('/^www\./', '', (string) wp_parse_url(home_url(), PHP_URL_HOST));
}

add_shortcode('smb_email', function (): string {
    $email = antispambot(smb_contact_email());
    return '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
});

add_action('admin_init', function () {
    register_setting('general', 'smb_contact_email', array('type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => ''));
    add_settings_field('smb_contact_email', 'Email liên hệ công khai', function () {
        printf(
            '<input name="smb_contact_email" id="smb_contact_email" type="email" class="regular-text" value="%s"><p class="description">Hiện trên trang Liên hệ và các trang chính sách. Đang dùng: %s</p>',
            esc_attr((string) get_option('smb_contact_email', '')),
            esc_html(smb_contact_email())
        );
    }, 'general', 'default', array('label_for' => 'smb_contact_email'));
});
