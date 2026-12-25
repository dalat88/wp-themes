<?php

defined('ABSPATH') || exit;

function nwg_auth_frame(string $mode, string $panels): string
{
    return '<div class="nwg-turnstile-box" role="dialog" aria-modal="true">' . nwg_auth_close($mode) . nwg_auth_brand() . $panels . '</div>';
}
