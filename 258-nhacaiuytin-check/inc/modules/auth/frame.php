<?php

defined('ABSPATH') || exit;

function ncc_auth_frame(string $mode, string $panels): string
{
    $tabs = '';
    foreach (array('login' => 'login_title', 'register' => 'register_now') as $key => $label) {
        $tabs .= '<a href="' . esc_url(ncc_auth_url($key)) . '" data-ncc-auth-go="' . esc_attr($key) . '">' . esc_html(ncc_auth_text($label)) . '</a>';
    }
    return '<div class="ncc-gate-box" role="dialog" aria-modal="true"><header class="ncc-gate-strip">' . ncc_auth_brand() . ncc_auth_close($mode) . '</header>'
        . '<nav class="ncc-gate-tabs" aria-label="' . esc_attr(ncc_auth_text('login_title')) . '">' . $tabs . '</nav>'
        . '<div class="ncc-gate-main">' . $panels . '</div></div>';
}
