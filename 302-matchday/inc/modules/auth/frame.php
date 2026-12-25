<?php

defined('ABSPATH') || exit;

function md_auth_frame(string $mode, string $panels): string
{
    return '<div class="md-gateway-box" role="dialog" aria-modal="true">'
        . '<figure class="md-gateway-poster">' . md_auth_brand() . '<figcaption class="md-gateway-slogan">' . esc_html(md_auth_text('slogan')) . '</figcaption>' . md_auth_close($mode) . '</figure>'
        . '<div class="md-gateway-main">' . $panels . '</div></div>';
}
