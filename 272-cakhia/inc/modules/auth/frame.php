<?php

defined('ABSPATH') || exit;

function ck_auth_frame(string $mode, string $panels): string
{
    return '<aside class="ck-portal-box" role="dialog" aria-modal="true"><header class="ck-portal-strip">' . ck_auth_brand() . ck_auth_close($mode) . '</header>'
        . '<div class="ck-portal-main">' . $panels . '</div>'
        . '<footer class="ck-portal-slogan">' . esc_html(ck_auth_text('slogan')) . '</footer></aside>';
}
