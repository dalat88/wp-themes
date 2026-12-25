<?php

defined('ABSPATH') || exit;

function svts_auth_frame(string $mode, string $panels): string
{
    return '<aside class="m7-passport-box" role="dialog" aria-modal="true"><header class="m7-passport-strip">' . svts_auth_brand() . svts_auth_close($mode) . '</header>'
        . '<div class="m7-passport-main">' . $panels . '</div>'
        . '<footer class="m7-passport-slogan">' . esc_html(svts_auth_text('slogan')) . '</footer></aside>';
}
