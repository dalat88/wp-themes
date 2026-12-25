<?php

defined('ABSPATH') || exit;

function svnt_auth_frame(string $mode, string $panels): string
{
    return '<aside class="m7-access-box" role="dialog" aria-modal="true"><header class="m7-access-strip">' . svnt_auth_brand() . svnt_auth_close($mode) . '</header>'
        . '<div class="m7-access-main">' . $panels . '</div>'
        . '<footer class="m7-access-slogan">' . esc_html(svnt_auth_text('slogan')) . '</footer></aside>';
}
