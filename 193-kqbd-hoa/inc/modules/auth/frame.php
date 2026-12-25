<?php

defined('ABSPATH') || exit;

function kzho_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kzho_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kzho-passport-box" role="dialog" aria-modal="true">' . kzho_auth_close($mode) . kzho_auth_brand()
        . '<ol class="kzho-passport-steps">' . $steps . '</ol><div class="kzho-passport-main">' . $panels . '</div></div>';
}
