<?php

defined('ABSPATH') || exit;

function sm_auth_frame(string $mode, string $panels): string
{
    return '<aside class="m7-entry-box" role="dialog" aria-modal="true"><header class="m7-entry-strip">' . sm_auth_brand() . sm_auth_close($mode) . '</header>'
        . '<div class="m7-entry-main">' . $panels . '</div>'
        . '<footer class="m7-entry-slogan">' . esc_html(sm_auth_text('slogan')) . '</footer></aside>';
}
