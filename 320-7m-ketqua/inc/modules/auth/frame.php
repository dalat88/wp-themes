<?php

defined('ABSPATH') || exit;

function svkq_auth_frame(string $mode, string $panels): string
{
    return '<aside class="m7-checkpoint-box" role="dialog" aria-modal="true"><header class="m7-checkpoint-strip">' . svkq_auth_brand() . svkq_auth_close($mode) . '</header>'
        . '<div class="m7-checkpoint-main">' . $panels . '</div>'
        . '<footer class="m7-checkpoint-slogan">' . esc_html(svkq_auth_text('slogan')) . '</footer></aside>';
}
