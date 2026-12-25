<?php

defined('ABSPATH') || exit;

function kbo_auth_frame(string $mode, string $panels): string
{
    return '<header class="kbo-access-strip">' . kbo_auth_brand() . '<p class="kbo-access-slogan">' . esc_html(kbo_auth_text('slogan')) . '</p>' . kbo_auth_close($mode) . '</header>'
        . '<main class="kbo-access-box" role="dialog" aria-modal="true">' . $panels . '</main>';
}
