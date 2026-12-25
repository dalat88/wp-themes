<?php

defined('ABSPATH') || exit;

function ft_auth_frame(string $mode, string $panels): string
{
    return '<div class="ft-access-box" role="dialog" aria-modal="true">' . ft_auth_close($mode) . ft_auth_brand() . $panels . '</div>';
}
