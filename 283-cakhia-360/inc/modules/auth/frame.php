<?php

defined('ABSPATH') || exit;

function ckts_auth_frame(string $mode, string $panels): string
{
    return '<aside class="ckts-gateway-box" role="dialog" aria-modal="true"><header class="ckts-gateway-strip">' . ckts_auth_brand() . ckts_auth_close($mode) . '</header>'
        . '<div class="ckts-gateway-main">' . $panels . '</div>'
        . '<footer class="ckts-gateway-slogan">' . esc_html(ckts_auth_text('slogan')) . '</footer></aside>';
}
