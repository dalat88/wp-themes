<?php

defined('ABSPATH') || exit;

function xlc_auth_frame(string $mode, string $panels): string
{
    $tabs = '';
    foreach (array('login' => 'login_title', 'register' => 'register_now') as $key => $label) {
        $tabs .= '<a href="' . esc_url(xlc_auth_url($key)) . '" data-xlc-auth-go="' . esc_attr($key) . '">' . esc_html(xlc_auth_text($label)) . '</a>';
    }
    return '<div class="xlc-checkpoint-box" role="dialog" aria-modal="true"><header class="xlc-checkpoint-strip">' . xlc_auth_brand() . xlc_auth_close($mode) . '</header>'
        . '<nav class="xlc-checkpoint-tabs" aria-label="' . esc_attr(xlc_auth_text('login_title')) . '">' . $tabs . '</nav>'
        . '<div class="xlc-checkpoint-main">' . $panels . '</div></div>';
}
