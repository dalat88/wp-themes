<?php

defined('ABSPATH') || exit;

function knl_auth_frame(string $mode, string $panels): string
{
    return '<div class="knl-portal-box" role="dialog" aria-modal="true">'
        . '<figure class="knl-portal-poster">' . knl_auth_brand() . '<figcaption class="knl-portal-slogan">' . esc_html(knl_auth_text('slogan')) . '</figcaption>' . knl_auth_close($mode) . '</figure>'
        . '<div class="knl-portal-main">' . $panels . '</div></div>';
}
