<?php

defined('ABSPATH') || exit;

function ckvd_auth_frame(string $mode, string $panels): string
{
    return '<div class="ckvd-checkpoint-box" role="dialog" aria-modal="true">' . ckvd_auth_close($mode) . ckvd_auth_brand() . $panels . '</div>';
}
