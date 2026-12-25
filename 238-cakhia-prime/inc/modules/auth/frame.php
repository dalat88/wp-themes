<?php

defined('ABSPATH') || exit;

function ckpr_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(ckpr_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="ckpr-gateway-box" role="dialog" aria-modal="true">' . ckpr_auth_close($mode) . ckpr_auth_brand()
        . '<ol class="ckpr-gateway-steps">' . $steps . '</ol><div class="ckpr-gateway-main">' . $panels . '</div></div>';
}
