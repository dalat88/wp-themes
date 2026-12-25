<?php

defined('ABSPATH') || exit;

function dvs_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(dvs_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="dvs-lockbox-box" role="dialog" aria-modal="true">' . dvs_auth_close($mode) . dvs_auth_brand()
        . '<ol class="dvs-lockbox-steps">' . $steps . '</ol><div class="dvs-lockbox-main">' . $panels . '</div></div>';
}
