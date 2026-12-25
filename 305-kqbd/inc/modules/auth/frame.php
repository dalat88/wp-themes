<?php

defined('ABSPATH') || exit;

function kqb_auth_frame(string $mode, string $panels): string
{
    $tabs = '';
    foreach (array('login' => 'login_title', 'register' => 'register_now') as $key => $label) {
        $tabs .= '<a href="' . esc_url(kqb_auth_url($key)) . '" data-kqb-auth-go="' . esc_attr($key) . '">' . esc_html(kqb_auth_text($label)) . '</a>';
    }
    return '<div class="kqb-portal-box" role="dialog" aria-modal="true"><header class="kqb-portal-strip">' . kqb_auth_brand() . kqb_auth_close($mode) . '</header>'
        . '<nav class="kqb-portal-tabs" aria-label="' . esc_attr(kqb_auth_text('login_title')) . '">' . $tabs . '</nav>'
        . '<div class="kqb-portal-main">' . $panels . '</div></div>';
}
