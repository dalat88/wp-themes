<?php

defined('ABSPATH') || exit;

function xs_auth_frame(string $mode, string $panels): string
{
    return '<div class="xs-idcheck-box" role="dialog" aria-modal="true">' . xs_auth_close($mode) . xs_auth_brand() . $panels . '</div>';
}
