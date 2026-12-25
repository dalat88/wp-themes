<?php

defined('ABSPATH') || exit;

function bdvn_auth_frame(string $mode, string $panels): string
{
    return '<div class="bdvn-gate-box" role="dialog" aria-modal="true">'
        . '<figure class="bdvn-gate-poster">' . bdvn_auth_brand() . '<figcaption class="bdvn-gate-slogan">' . esc_html(bdvn_auth_text('slogan')) . '</figcaption>' . bdvn_auth_close($mode) . '</figure>'
        . '<div class="bdvn-gate-main">' . $panels . '</div></div>';
}
