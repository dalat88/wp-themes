<?php

defined('ABSPATH') || exit;

function svpu_auth_frame(string $mode, string $panels): string
{
    return '<aside class="m7-doorway-box" role="dialog" aria-modal="true"><header class="m7-doorway-strip">' . svpu_auth_brand() . svpu_auth_close($mode) . '</header>'
        . '<div class="m7-doorway-main">' . $panels . '</div>'
        . '<footer class="m7-doorway-slogan">' . esc_html(svpu_auth_text('slogan')) . '</footer></aside>';
}
