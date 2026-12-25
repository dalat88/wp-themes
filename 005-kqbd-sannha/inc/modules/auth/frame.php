<?php

defined('ABSPATH') || exit;

function kzcn_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kzcn_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kzcn-doorway-box" role="dialog" aria-modal="true">' . kzcn_auth_close($mode) . kzcn_auth_brand()
        . '<ol class="kzcn-doorway-steps">' . $steps . '</ol><div class="kzcn-doorway-main">' . $panels . '</div></div>';
}
