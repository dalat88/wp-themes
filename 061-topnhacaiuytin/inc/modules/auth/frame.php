<?php

defined('ABSPATH') || exit;

function tnu_auth_frame(string $mode, string $panels): string
{
    $tabs = '';
    foreach (array('login' => 'login_title', 'register' => 'register_now') as $key => $label) {
        $tabs .= '<a href="' . esc_url(tnu_auth_url($key)) . '" data-tnu-auth-go="' . esc_attr($key) . '">' . esc_html(tnu_auth_text($label)) . '</a>';
    }
    return '<div class="tnu-access-box" role="dialog" aria-modal="true"><header class="tnu-access-strip">' . tnu_auth_brand() . tnu_auth_close($mode) . '</header>'
        . '<nav class="tnu-access-tabs" aria-label="' . esc_attr(tnu_auth_text('login_title')) . '">' . $tabs . '</nav>'
        . '<div class="tnu-access-main">' . $panels . '</div></div>';
}
