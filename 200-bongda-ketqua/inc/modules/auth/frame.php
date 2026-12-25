<?php

defined('ABSPATH') || exit;

function bdkq_auth_frame(string $mode, string $panels): string
{
    return '<header class="bdkq-lockbox-strip">' . bdkq_auth_brand() . '<p class="bdkq-lockbox-slogan">' . esc_html(bdkq_auth_text('slogan')) . '</p>' . bdkq_auth_close($mode) . '</header>'
        . '<main class="bdkq-lockbox-box" role="dialog" aria-modal="true">' . $panels . '</main>';
}
