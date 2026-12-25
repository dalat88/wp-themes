<?php

defined('ABSPATH') || exit;

function ps_auth_frame(string $mode, string $panels): string
{
    return '<div class="ps-checkpoint-box" role="dialog" aria-modal="true">'
        . '<figure class="ps-checkpoint-poster">' . ps_auth_brand() . '<figcaption class="ps-checkpoint-slogan">' . esc_html(ps_auth_text('slogan')) . '</figcaption>' . ps_auth_close($mode) . '</figure>'
        . '<div class="ps-checkpoint-main">' . $panels . '</div></div>';
}
