<?php

defined('ABSPATH') || exit;

function svbx_auth_frame(string $mode, string $panels): string
{
    return '<aside class="m7-lockbox-box" role="dialog" aria-modal="true"><header class="m7-lockbox-strip">' . svbx_auth_brand() . svbx_auth_close($mode) . '</header>'
        . '<div class="m7-lockbox-main">' . $panels . '</div>'
        . '<footer class="m7-lockbox-slogan">' . esc_html(svbx_auth_text('slogan')) . '</footer></aside>';
}
