<?php

defined('ABSPATH') || exit;

function smn_auth_frame(string $mode, string $panels): string
{
    return '<aside class="smn-idcheck-box" role="dialog" aria-modal="true"><header class="smn-idcheck-strip">' . smn_auth_brand() . smn_auth_close($mode) . '</header>'
        . '<div class="smn-idcheck-main">' . $panels . '</div>'
        . '<footer class="smn-idcheck-slogan">' . esc_html(smn_auth_text('slogan')) . '</footer></aside>';
}
