<?php

defined('ABSPATH') || exit;

function bdtn_auth_frame(string $mode, string $panels): string
{
    return '<div class="bdtn-portal-box" role="dialog" aria-modal="true">' . bdtn_auth_close($mode) . bdtn_auth_brand() . $panels . '</div>';
}
