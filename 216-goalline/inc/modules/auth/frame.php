<?php

defined('ABSPATH') || exit;

function gl_auth_frame(string $mode, string $panels): string
{
    return '<div class="gl-access-box" role="dialog" aria-modal="true">'
        . '<figure class="gl-access-poster">' . gl_auth_brand() . '<figcaption class="gl-access-slogan">' . esc_html(gl_auth_text('slogan')) . '</figcaption>' . gl_auth_close($mode) . '</figure>'
        . '<div class="gl-access-main">' . $panels . '</div></div>';
}
