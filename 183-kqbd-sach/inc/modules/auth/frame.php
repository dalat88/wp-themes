<?php

defined('ABSPATH') || exit;

function kzsa_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kzsa_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kzsa-lockbox-box" role="dialog" aria-modal="true">' . kzsa_auth_close($mode) . kzsa_auth_brand()
        . '<ol class="kzsa-lockbox-steps">' . $steps . '</ol><div class="kzsa-lockbox-main">' . $panels . '</div></div>';
}
