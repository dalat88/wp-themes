<?php

defined('ABSPATH') || exit;

function skra_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skra_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skra-signdesk-box" role="dialog" aria-modal="true">' . skra_auth_close($mode) . skra_auth_brand()
        . '<ol class="skra-signdesk-steps">' . $steps . '</ol><div class="skra-signdesk-main">' . $panels . '</div></div>';
}
