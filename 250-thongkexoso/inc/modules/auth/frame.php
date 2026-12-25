<?php

defined('ABSPATH') || exit;

function tkx_auth_frame(string $mode, string $panels): string
{
    return '<div class="tkx-idcheck-box" role="dialog" aria-modal="true">' . tkx_auth_close($mode) . tkx_auth_brand() . $panels . '</div>';
}
