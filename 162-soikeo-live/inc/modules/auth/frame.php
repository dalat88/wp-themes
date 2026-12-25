<?php

defined('ABSPATH') || exit;

function sklv_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(sklv_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="sklv-gateway-box" role="dialog" aria-modal="true">' . sklv_auth_close($mode) . sklv_auth_brand()
        . '<ol class="sklv-gateway-steps">' . $steps . '</ol><div class="sklv-gateway-main">' . $panels . '</div></div>';
}
