<?php

defined('ABSPATH') || exit;

function knc_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knc-doorway-box" role="dialog" aria-modal="true"><header class="knc-doorway-strip">' . knc_auth_brand() . knc_auth_close($mode) . '</header>'
        . '<div class="knc-doorway-main">' . $panels . '</div>'
        . '<footer class="knc-doorway-slogan">' . esc_html(knc_auth_text('slogan')) . '</footer></aside>';
}
