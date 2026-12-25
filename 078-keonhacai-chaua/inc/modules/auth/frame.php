<?php

defined('ABSPATH') || exit;

function knah_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knah-gate-box" role="dialog" aria-modal="true"><header class="knah-gate-strip">' . knah_auth_brand() . knah_auth_close($mode) . '</header>'
        . '<div class="knah-gate-main">' . $panels . '</div>'
        . '<footer class="knah-gate-slogan">' . esc_html(knah_auth_text('slogan')) . '</footer></aside>';
}
