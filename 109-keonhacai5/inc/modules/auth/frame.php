<?php

defined('ABSPATH') || exit;

function knm_auth_frame(string $mode, string $panels): string
{
    return '<header class="knm-passport-strip">' . knm_auth_brand() . '<p class="knm-passport-slogan">' . esc_html(knm_auth_text('slogan')) . '</p>' . knm_auth_close($mode) . '</header>'
        . '<main class="knm-passport-box" role="dialog" aria-modal="true">' . $panels . '</main>';
}
