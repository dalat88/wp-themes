<?php

defined('ABSPATH') || exit;

function kztg_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kztg_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kztg-vestibule-box" role="dialog" aria-modal="true">' . kztg_auth_close($mode) . kztg_auth_brand()
        . '<ol class="kztg-vestibule-steps">' . $steps . '</ol><div class="kztg-vestibule-main">' . $panels . '</div></div>';
}
