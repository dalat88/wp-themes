<?php

defined('ABSPATH') || exit;

function bdso_auth_frame(string $mode, string $panels): string
{
    return '<aside class="bdso-portal-box" role="dialog" aria-modal="true"><header class="bdso-portal-strip">' . bdso_auth_brand() . bdso_auth_close($mode) . '</header>'
        . '<div class="bdso-portal-main">' . $panels . '</div>'
        . '<footer class="bdso-portal-slogan">' . esc_html(bdso_auth_text('slogan')) . '</footer></aside>';
}
