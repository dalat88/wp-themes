<?php

defined('ABSPATH') || exit;

function tsk_auth_frame(string $mode, string $panels): string
{
    return '<header class="tsk-access-strip">' . tsk_auth_brand() . '<p class="tsk-access-slogan">' . esc_html(tsk_auth_text('slogan')) . '</p>' . tsk_auth_close($mode) . '</header>'
        . '<main class="tsk-access-box" role="dialog" aria-modal="true">' . $panels . '</main>';
}
