<?php

defined('ABSPATH') || exit;

function skts_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skts_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skts-portal-box" role="dialog" aria-modal="true">' . skts_auth_close($mode) . skts_auth_brand()
        . '<ol class="skts-portal-steps">' . $steps . '</ol><div class="skts-portal-main">' . $panels . '</div></div>';
}
