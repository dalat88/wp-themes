<?php

defined('ABSPATH') || exit;

function lde_auth_frame(string $mode, string $panels): string
{
    return '<div class="lde-lockbox-box" role="dialog" aria-modal="true">' . lde_auth_close($mode) . lde_auth_brand() . $panels . '</div>';
}
