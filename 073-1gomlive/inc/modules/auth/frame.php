<?php

defined('ABSPATH') || exit;

function gml_auth_frame(string $mode, string $panels): string
{
    $tabs = '';
    foreach (array('login' => 'login_title', 'register' => 'register_now') as $key => $label) {
        $tabs .= '<a href="' . esc_url(gml_auth_url($key)) . '" data-gml-auth-go="' . esc_attr($key) . '">' . esc_html(gml_auth_text($label)) . '</a>';
    }
    return '<div class="gml-access-box" role="dialog" aria-modal="true"><header class="gml-access-strip">' . gml_auth_brand() . gml_auth_close($mode) . '</header>'
        . '<nav class="gml-access-tabs" aria-label="' . esc_attr(gml_auth_text('login_title')) . '">' . $tabs . '</nav>'
        . '<div class="gml-access-main">' . $panels . '</div></div>';
}
