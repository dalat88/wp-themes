<?php

defined('ABSPATH') || exit;

function bzvi_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bzvi_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bzvi-access-box" role="dialog" aria-modal="true">' . bzvi_auth_close($mode) . bzvi_auth_brand()
        . '<ol class="bzvi-access-steps">' . $steps . '</ol><div class="bzvi-access-main">' . $panels . '</div></div>';
}
