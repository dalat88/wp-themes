<?php

defined('ABSPATH') || exit;

function xp_auth_frame(string $mode, string $panels): string
{
    return '<div class="xp-signdesk-box" role="dialog" aria-modal="true">'
        . '<figure class="xp-signdesk-poster">' . xp_auth_brand() . '<figcaption class="xp-signdesk-slogan">' . esc_html(xp_auth_text('slogan')) . '</figcaption>' . xp_auth_close($mode) . '</figure>'
        . '<div class="xp-signdesk-main">' . $panels . '</div></div>';
}
