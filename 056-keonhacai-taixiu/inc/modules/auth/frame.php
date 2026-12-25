<?php

defined('ABSPATH') || exit;

function knou_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knou-lockbox-box" role="dialog" aria-modal="true"><header class="knou-lockbox-strip">' . knou_auth_brand() . knou_auth_close($mode) . '</header>'
        . '<div class="knou-lockbox-main">' . $panels . '</div>'
        . '<footer class="knou-lockbox-slogan">' . esc_html(knou_auth_text('slogan')) . '</footer></aside>';
}
