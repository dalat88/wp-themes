<?php

defined('ABSPATH') || exit;

function bzqg_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bzqg_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bzqg-doorway-box" role="dialog" aria-modal="true">' . bzqg_auth_close($mode) . bzqg_auth_brand()
        . '<ol class="bzqg-doorway-steps">' . $steps . '</ol><div class="bzqg-doorway-main">' . $panels . '</div></div>';
}
