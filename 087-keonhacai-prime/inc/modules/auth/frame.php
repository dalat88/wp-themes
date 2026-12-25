<?php

defined('ABSPATH') || exit;

function knpr_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knpr-access-box" role="dialog" aria-modal="true"><header class="knpr-access-strip">' . knpr_auth_brand() . knpr_auth_close($mode) . '</header>'
        . '<div class="knpr-access-main">' . $panels . '</div>'
        . '<footer class="knpr-access-slogan">' . esc_html(knpr_auth_text('slogan')) . '</footer></aside>';
}
