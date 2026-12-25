<?php

defined('ABSPATH') || exit;

function bdhh_auth_frame(string $mode, string $panels): string
{
    $tabs = '';
    foreach (array('login' => 'login_title', 'register' => 'register_now') as $key => $label) {
        $tabs .= '<a href="' . esc_url(bdhh_auth_url($key)) . '" data-bdhh-auth-go="' . esc_attr($key) . '">' . esc_html(bdhh_auth_text($label)) . '</a>';
    }
    return '<div class="bdhh-turnstile-box" role="dialog" aria-modal="true"><header class="bdhh-turnstile-strip">' . bdhh_auth_brand() . bdhh_auth_close($mode) . '</header>'
        . '<nav class="bdhh-turnstile-tabs" aria-label="' . esc_attr(bdhh_auth_text('login_title')) . '">' . $tabs . '</nav>'
        . '<div class="bdhh-turnstile-main">' . $panels . '</div></div>';
}
