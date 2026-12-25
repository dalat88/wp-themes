<?php

defined('ABSPATH') || exit;

function tyl_auth_frame(string $mode, string $panels): string
{
    return '<aside class="tyl-passport-box" role="dialog" aria-modal="true"><header class="tyl-passport-strip">' . tyl_auth_brand() . tyl_auth_close($mode) . '</header>'
        . '<div class="tyl-passport-main">' . $panels . '</div>'
        . '<footer class="tyl-passport-slogan">' . esc_html(tyl_auth_text('slogan')) . '</footer></aside>';
}
