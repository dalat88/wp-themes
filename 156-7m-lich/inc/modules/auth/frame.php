<?php

defined('ABSPATH') || exit;

function svli_auth_frame(string $mode, string $panels): string
{
    return '<aside class="m7-turnstile-box" role="dialog" aria-modal="true"><header class="m7-turnstile-strip">' . svli_auth_brand() . svli_auth_close($mode) . '</header>'
        . '<div class="m7-turnstile-main">' . $panels . '</div>'
        . '<footer class="m7-turnstile-slogan">' . esc_html(svli_auth_text('slogan')) . '</footer></aside>';
}
