<?php

defined('ABSPATH') || exit;

function bzde_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bzde_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bzde-access-box" role="dialog" aria-modal="true">' . bzde_auth_close($mode) . bzde_auth_brand()
        . '<ol class="bzde-access-steps">' . $steps . '</ol><div class="bzde-access-main">' . $panels . '</div></div>';
}
