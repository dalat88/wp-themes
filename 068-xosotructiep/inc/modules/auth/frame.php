<?php

defined('ABSPATH') || exit;

function xtt_auth_frame(string $mode, string $panels): string
{
    return '<div class="xtt-gate-box" role="dialog" aria-modal="true">'
        . '<figure class="xtt-gate-poster">' . xtt_auth_brand() . '<figcaption class="xtt-gate-slogan">' . esc_html(xtt_auth_text('slogan')) . '</figcaption>' . xtt_auth_close($mode) . '</figure>'
        . '<div class="xtt-gate-main">' . $panels . '</div></div>';
}
