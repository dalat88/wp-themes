<?php

defined('ABSPATH') || exit;

function xlt_auth_frame(string $mode, string $panels): string
{
    return '<aside class="xlt-gate-box" role="dialog" aria-modal="true"><header class="xlt-gate-strip">' . xlt_auth_brand() . xlt_auth_close($mode) . '</header>'
        . '<div class="xlt-gate-main">' . $panels . '</div>'
        . '<footer class="xlt-gate-slogan">' . esc_html(xlt_auth_text('slogan')) . '</footer></aside>';
}
