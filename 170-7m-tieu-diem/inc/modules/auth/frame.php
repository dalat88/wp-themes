<?php

defined('ABSPATH') || exit;

function svtd_auth_frame(string $mode, string $panels): string
{
    return '<aside class="m7-turnstile-box" role="dialog" aria-modal="true"><header class="m7-turnstile-strip">' . svtd_auth_brand() . svtd_auth_close($mode) . '</header>'
        . '<div class="m7-turnstile-main">' . $panels . '</div>'
        . '<footer class="m7-turnstile-slogan">' . esc_html(svtd_auth_text('slogan')) . '</footer></aside>';
}
