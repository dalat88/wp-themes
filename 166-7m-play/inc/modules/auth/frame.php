<?php

defined('ABSPATH') || exit;

function svpl_auth_frame(string $mode, string $panels): string
{
    return '<aside class="m7-signdesk-box" role="dialog" aria-modal="true"><header class="m7-signdesk-strip">' . svpl_auth_brand() . svpl_auth_close($mode) . '</header>'
        . '<div class="m7-signdesk-main">' . $panels . '</div>'
        . '<footer class="m7-signdesk-slogan">' . esc_html(svpl_auth_text('slogan')) . '</footer></aside>';
}
