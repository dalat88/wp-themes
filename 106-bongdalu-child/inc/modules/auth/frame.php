<?php

defined('ABSPATH') || exit;

function bdl_auth_frame(string $mode, string $panels): string
{
    return '<div class="bdl-lockbox-box" role="dialog" aria-modal="true">'
        . '<figure class="bdl-lockbox-poster">' . bdl_auth_brand() . '<figcaption class="bdl-lockbox-slogan">' . esc_html(bdl_auth_text('slogan')) . '</figcaption>' . bdl_auth_close($mode) . '</figure>'
        . '<div class="bdl-lockbox-main">' . $panels . '</div></div>';
}
