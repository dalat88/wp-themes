<?php

defined('ABSPATH') || exit;

function knli_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knli-doorway-box" role="dialog" aria-modal="true"><header class="knli-doorway-strip">' . knli_auth_brand() . knli_auth_close($mode) . '</header>'
        . '<div class="knli-doorway-main">' . $panels . '</div>'
        . '<footer class="knli-doorway-slogan">' . esc_html(knli_auth_text('slogan')) . '</footer></aside>';
}
