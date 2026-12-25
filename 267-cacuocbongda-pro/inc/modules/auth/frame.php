<?php

defined('ABSPATH') || exit;

function ccp_auth_frame(string $mode, string $panels): string
{
    $tabs = '';
    foreach (array('login' => 'login_title', 'register' => 'register_now') as $key => $label) {
        $tabs .= '<a href="' . esc_url(ccp_auth_url($key)) . '" data-ccp-auth-go="' . esc_attr($key) . '">' . esc_html(ccp_auth_text($label)) . '</a>';
    }
    return '<div class="ccp-gate-box" role="dialog" aria-modal="true"><header class="ccp-gate-strip">' . ccp_auth_brand() . ccp_auth_close($mode) . '</header>'
        . '<nav class="ccp-gate-tabs" aria-label="' . esc_attr(ccp_auth_text('login_title')) . '">' . $tabs . '</nav>'
        . '<div class="ccp-gate-main">' . $panels . '</div></div>';
}
