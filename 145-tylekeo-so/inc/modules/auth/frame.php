<?php

defined('ABSPATH') || exit;

function tls_auth_frame(string $mode, string $panels): string
{
    return '<header class="tls-access-strip">' . tls_auth_brand() . '<p class="tls-access-slogan">' . esc_html(tls_auth_text('slogan')) . '</p>' . tls_auth_close($mode) . '</header>'
        . '<main class="tls-access-box" role="dialog" aria-modal="true">' . $panels . '</main>';
}
