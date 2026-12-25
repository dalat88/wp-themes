<?php

defined('ABSPATH') || exit;

function knlv_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knlv-lockbox-box" role="dialog" aria-modal="true"><header class="knlv-lockbox-strip">' . knlv_auth_brand() . knlv_auth_close($mode) . '</header>'
        . '<div class="knlv-lockbox-main">' . $panels . '</div>'
        . '<footer class="knlv-lockbox-slogan">' . esc_html(knlv_auth_text('slogan')) . '</footer></aside>';
}
