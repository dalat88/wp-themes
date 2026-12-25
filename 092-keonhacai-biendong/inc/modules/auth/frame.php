<?php

defined('ABSPATH') || exit;

function knbd_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knbd-signdesk-box" role="dialog" aria-modal="true"><header class="knbd-signdesk-strip">' . knbd_auth_brand() . knbd_auth_close($mode) . '</header>'
        . '<div class="knbd-signdesk-main">' . $panels . '</div>'
        . '<footer class="knbd-signdesk-slogan">' . esc_html(knbd_auth_text('slogan')) . '</footer></aside>';
}
