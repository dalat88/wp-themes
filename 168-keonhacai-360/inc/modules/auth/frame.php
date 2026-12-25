<?php

defined('ABSPATH') || exit;

function knts_auth_frame(string $mode, string $panels): string
{
    return '<aside class="knts-lockbox-box" role="dialog" aria-modal="true"><header class="knts-lockbox-strip">' . knts_auth_brand() . knts_auth_close($mode) . '</header>'
        . '<div class="knts-lockbox-main">' . $panels . '</div>'
        . '<footer class="knts-lockbox-slogan">' . esc_html(knts_auth_text('slogan')) . '</footer></aside>';
}
