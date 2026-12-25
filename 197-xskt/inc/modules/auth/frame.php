<?php

defined('ABSPATH') || exit;

function skt_auth_frame(string $mode, string $panels): string
{
    return '<header class="skt-portal-strip">' . skt_auth_brand() . '<p class="skt-portal-slogan">' . esc_html(skt_auth_text('slogan')) . '</p>' . skt_auth_close($mode) . '</header>'
        . '<main class="skt-portal-box" role="dialog" aria-modal="true">' . $panels . '</main>';
}
