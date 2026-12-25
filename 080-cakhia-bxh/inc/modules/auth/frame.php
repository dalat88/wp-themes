<?php

defined('ABSPATH') || exit;

function ckbx_auth_frame(string $mode, string $panels): string
{
    return '<aside class="ckbx-entry-box" role="dialog" aria-modal="true"><header class="ckbx-entry-strip">' . ckbx_auth_brand() . ckbx_auth_close($mode) . '</header>'
        . '<div class="ckbx-entry-main">' . $panels . '</div>'
        . '<footer class="ckbx-entry-slogan">' . esc_html(ckbx_auth_text('slogan')) . '</footer></aside>';
}
