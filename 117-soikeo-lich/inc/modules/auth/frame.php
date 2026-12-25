<?php

defined('ABSPATH') || exit;

function skli_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skli_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skli-idcheck-box" role="dialog" aria-modal="true">' . skli_auth_close($mode) . skli_auth_brand()
        . '<ol class="skli-idcheck-steps">' . $steps . '</ol><div class="skli-idcheck-main">' . $panels . '</div></div>';
}
