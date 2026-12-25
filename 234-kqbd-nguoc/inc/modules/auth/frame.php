<?php

defined('ABSPATH') || exit;

function kzng_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kzng_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kzng-lockbox-box" role="dialog" aria-modal="true">' . kzng_auth_close($mode) . kzng_auth_brand()
        . '<ol class="kzng-lockbox-steps">' . $steps . '</ol><div class="kzng-lockbox-main">' . $panels . '</div></div>';
}
