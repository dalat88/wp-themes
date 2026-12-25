<?php

defined('ABSPATH') || exit;

function kql_auth_frame(string $mode, string $panels): string
{
    return '<aside class="kql-vestibule-box" role="dialog" aria-modal="true"><header class="kql-vestibule-strip">' . kql_auth_brand() . kql_auth_close($mode) . '</header>'
        . '<div class="kql-vestibule-main">' . $panels . '</div>'
        . '<footer class="kql-vestibule-slogan">' . esc_html(kql_auth_text('slogan')) . '</footer></aside>';
}
