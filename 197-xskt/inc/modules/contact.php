<?php
defined('ABSPATH') || exit;

function skt_contact_email(): string
{
    $own = (string) get_option('skt_contact_email', '');
    return $own !== '' ? $own : 'lienhe@' . preg_replace('/^www\./', '', (string) wp_parse_url(home_url(), PHP_URL_HOST));
}

add_shortcode('skt_email', function (): string {
    $email = antispambot(skt_contact_email());
    return '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
});

add_action('admin_init', function () {
    register_setting('general', 'skt_contact_email', array('type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => ''));
    add_settings_field('skt_contact_email', 'Email liên hệ công khai', function () {
        printf(
            '<input name="skt_contact_email" id="skt_contact_email" type="email" class="regular-text" value="%s"><p class="description">Hiện trên trang Liên hệ và các trang chính sách. Đang dùng: %s</p>',
            esc_attr((string) get_option('skt_contact_email', '')),
            esc_html(skt_contact_email())
        );
    }, 'general', 'default', array('label_for' => 'skt_contact_email'));
});
