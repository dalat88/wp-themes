<?php

defined('ABSPATH') || exit;

function knkq_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knkq-gateway-box" role="dialog" aria-modal="true"><header class="knkq-gateway-strip">' . knkq_auth_brand() . knkq_auth_close($mode) . '</header>'
        . '<div class="knkq-gateway-main">' . $panels . '</div>'
        . '<footer class="knkq-gateway-slogan">' . esc_html(knkq_auth_text('slogan')) . '</footer></aside>';
}
