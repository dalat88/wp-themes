<?php

defined('ABSPATH') || exit;

function ckkq_auth_frame(string $mode, string $panels): string
{
    return '<header class="ckkq-turnstile-strip">' . ckkq_auth_brand() . '<p class="ckkq-turnstile-slogan">' . esc_html(ckkq_auth_text('slogan')) . '</p>' . ckkq_auth_close($mode) . '</header>'
        . '<main class="ckkq-turnstile-box" role="dialog" aria-modal="true">' . $panels . '</main>';
}
