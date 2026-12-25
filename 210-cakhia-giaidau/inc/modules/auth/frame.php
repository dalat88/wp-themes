<?php

defined('ABSPATH') || exit;

function ckgd_auth_frame(string $mode, string $panels): string
{
    $tabs = '';
    foreach (array('login' => 'login_title', 'register' => 'register_now') as $key => $label) {
        $tabs .= '<a href="' . esc_url(ckgd_auth_url($key)) . '" data-ckgd-auth-go="' . esc_attr($key) . '">' . esc_html(ckgd_auth_text($label)) . '</a>';
    }
    return '<div class="ckgd-portal-box" role="dialog" aria-modal="true"><header class="ckgd-portal-strip">' . ckgd_auth_brand() . ckgd_auth_close($mode) . '</header>'
        . '<nav class="ckgd-portal-tabs" aria-label="' . esc_attr(ckgd_auth_text('login_title')) . '">' . $tabs . '</nav>'
        . '<div class="ckgd-portal-main">' . $panels . '</div></div>';
}
