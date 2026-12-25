<?php

defined('ABSPATH') || exit;

function nch_auth_frame(string $mode, string $panels): string
{
    return '<header class="nch-passport-strip">' . nch_auth_brand() . '<p class="nch-passport-slogan">' . esc_html(nch_auth_text('slogan')) . '</p>' . nch_auth_close($mode) . '</header>'
        . '<main class="nch-passport-box" role="dialog" aria-modal="true">' . $panels . '</main>';
}
