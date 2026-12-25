<?php

defined('ABSPATH') || exit;

function kngd_auth_frame(string $mode, string $panels): string
{
    return '<aside class="kngd-vestibule-box" role="dialog" aria-modal="true"><header class="kngd-vestibule-strip">' . kngd_auth_brand() . kngd_auth_close($mode) . '</header>'
        . '<div class="kngd-vestibule-main">' . $panels . '</div>'
        . '<footer class="kngd-vestibule-slogan">' . esc_html(kngd_auth_text('slogan')) . '</footer></aside>';
}
