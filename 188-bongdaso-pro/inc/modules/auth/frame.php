<?php

defined('ABSPATH') || exit;

function bdp_auth_frame(string $mode, string $panels): string
{
    return '<header class="bdp-passport-strip">' . bdp_auth_brand() . '<p class="bdp-passport-slogan">' . esc_html(bdp_auth_text('slogan')) . '</p>' . bdp_auth_close($mode) . '</header>'
        . '<main class="bdp-passport-box" role="dialog" aria-modal="true">' . $panels . '</main>';
}
