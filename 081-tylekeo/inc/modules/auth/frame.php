<?php

defined('ABSPATH') || exit;

function tlk_auth_frame(string $mode, string $panels): string
{
    return '<div class="tlk-checkpoint-box" role="dialog" aria-modal="true">' . tlk_auth_close($mode) . tlk_auth_brand() . $panels . '</div>';
}
