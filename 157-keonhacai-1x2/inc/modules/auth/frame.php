<?php

defined('ABSPATH') || exit;

function knmw_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knmw-access-box" role="dialog" aria-modal="true"><header class="knmw-access-strip">' . knmw_auth_brand() . knmw_auth_close($mode) . '</header>'
        . '<div class="knmw-access-main">' . $panels . '</div>'
        . '<footer class="knmw-access-slogan">' . esc_html(knmw_auth_text('slogan')) . '</footer></aside>';
}
