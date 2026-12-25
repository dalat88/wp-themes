<?php

defined('ABSPATH') || exit;

function skdc_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skdc_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skdc-portal-box" role="dialog" aria-modal="true">' . skdc_auth_close($mode) . skdc_auth_brand()
        . '<ol class="skdc-portal-steps">' . $steps . '</ol><div class="skdc-portal-main">' . $panels . '</div></div>';
}
