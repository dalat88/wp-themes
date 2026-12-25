<?php

defined('ABSPATH') || exit;

function bzcl_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bzcl_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bzcl-doorway-box" role="dialog" aria-modal="true">' . bzcl_auth_close($mode) . bzcl_auth_brand()
        . '<ol class="bzcl-doorway-steps">' . $steps . '</ol><div class="bzcl-doorway-main">' . $panels . '</div></div>';
}
