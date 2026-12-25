<?php

defined('ABSPATH') || exit;

function kzna_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kzna_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kzna-idcheck-box" role="dialog" aria-modal="true">' . kzna_auth_close($mode) . kzna_auth_brand()
        . '<ol class="kzna-idcheck-steps">' . $steps . '</ol><div class="kzna-idcheck-main">' . $panels . '</div></div>';
}
