<?php

defined('ABSPATH') || exit;

function skvd_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skvd_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skvd-gate-box" role="dialog" aria-modal="true">' . skvd_auth_close($mode) . skvd_auth_brand()
        . '<ol class="skvd-gate-steps">' . $steps . '</ol><div class="skvd-gate-main">' . $panels . '</div></div>';
}
