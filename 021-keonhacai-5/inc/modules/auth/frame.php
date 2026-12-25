<?php

defined('ABSPATH') || exit;

function kna_auth_frame(string $mode, string $panels): string
{
    return '<div class="kna-access-box" role="dialog" aria-modal="true">' . kna_auth_close($mode) . kna_auth_brand() . $panels . '</div>';
}
