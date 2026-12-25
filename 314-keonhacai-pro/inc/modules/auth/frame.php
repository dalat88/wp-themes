<?php

defined('ABSPATH') || exit;

function knp_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(knp_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="knp-gate-box" role="dialog" aria-modal="true">' . knp_auth_close($mode) . knp_auth_brand()
        . '<ol class="knp-gate-steps">' . $steps . '</ol><div class="knp-gate-main">' . $panels . '</div></div>';
}
