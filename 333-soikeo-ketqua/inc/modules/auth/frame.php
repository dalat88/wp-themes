<?php

defined('ABSPATH') || exit;

function skkq_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skkq_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skkq-gate-box" role="dialog" aria-modal="true">' . skkq_auth_close($mode) . skkq_auth_brand()
        . '<ol class="skkq-gate-steps">' . $steps . '</ol><div class="skkq-gate-main">' . $panels . '</div></div>';
}
