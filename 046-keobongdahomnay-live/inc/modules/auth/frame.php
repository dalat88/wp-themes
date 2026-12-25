<?php

defined('ABSPATH') || exit;

function kbl_auth_frame(string $mode, string $panels): string
{
    $tabs = '';
    foreach (array('login' => 'login_title', 'register' => 'register_now') as $key => $label) {
        $tabs .= '<a href="' . esc_url(kbl_auth_url($key)) . '" data-kbl-auth-go="' . esc_attr($key) . '">' . esc_html(kbl_auth_text($label)) . '</a>';
    }
    return '<div class="kbl-lockbox-box" role="dialog" aria-modal="true"><header class="kbl-lockbox-strip">' . kbl_auth_brand() . kbl_auth_close($mode) . '</header>'
        . '<nav class="kbl-lockbox-tabs" aria-label="' . esc_attr(kbl_auth_text('login_title')) . '">' . $tabs . '</nav>'
        . '<div class="kbl-lockbox-main">' . $panels . '</div></div>';
}
