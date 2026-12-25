<?php

defined('ABSPATH') || exit;

function mcn_auth_frame(string $mode, string $panels): string
{
    return '<div class="mcn-passport-box" role="dialog" aria-modal="true">' . mcn_auth_close($mode) . mcn_auth_brand() . $panels . '</div>';
}
