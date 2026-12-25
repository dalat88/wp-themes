<?php

defined('ABSPATH') || exit;

function kzca_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kzca_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kzca-vestibule-box" role="dialog" aria-modal="true">' . kzca_auth_close($mode) . kzca_auth_brand()
        . '<ol class="kzca-vestibule-steps">' . $steps . '</ol><div class="kzca-vestibule-main">' . $panels . '</div></div>';
}
