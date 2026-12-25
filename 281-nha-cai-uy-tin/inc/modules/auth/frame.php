<?php

defined('ABSPATH') || exit;

function nct_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(nct_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="nct-access-box" role="dialog" aria-modal="true">' . nct_auth_close($mode) . nct_auth_brand()
        . '<ol class="nct-access-steps">' . $steps . '</ol><div class="nct-access-main">' . $panels . '</div></div>';
}
