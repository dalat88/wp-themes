<?php

defined('ABSPATH') || exit;

function ncp_auth_frame(string $mode, string $panels): string
{
    return '<aside class="ncp-portal-box" role="dialog" aria-modal="true"><header class="ncp-portal-strip">' . ncp_auth_brand() . ncp_auth_close($mode) . '</header>'
        . '<div class="ncp-portal-main">' . $panels . '</div>'
        . '<footer class="ncp-portal-slogan">' . esc_html(ncp_auth_text('slogan')) . '</footer></aside>';
}
