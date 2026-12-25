<?php

defined('ABSPATH') || exit;

function ckar_auth_frame(string $mode, string $panels): string
{
    return '<div class="ckar-checkpoint-box" role="dialog" aria-modal="true">'
        . '<figure class="ckar-checkpoint-poster">' . ckar_auth_brand() . '<figcaption class="ckar-checkpoint-slogan">' . esc_html(ckar_auth_text('slogan')) . '</figcaption>' . ckar_auth_close($mode) . '</figure>'
        . '<div class="ckar-checkpoint-main">' . $panels . '</div></div>';
}
