<?php

defined('ABSPATH') || exit;

function tlh_auth_frame(string $mode, string $panels): string
{
    return '<div class="tlh-idcheck-box" role="dialog" aria-modal="true">'
        . '<figure class="tlh-idcheck-poster">' . tlh_auth_brand() . '<figcaption class="tlh-idcheck-slogan">' . esc_html(tlh_auth_text('slogan')) . '</figcaption>' . tlh_auth_close($mode) . '</figure>'
        . '<div class="tlh-idcheck-main">' . $panels . '</div></div>';
}
