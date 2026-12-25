<?php

defined('ABSPATH') || exit;

function kzhn_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kzhn_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kzhn-passport-box" role="dialog" aria-modal="true">' . kzhn_auth_close($mode) . kzhn_auth_brand()
        . '<ol class="kzhn-passport-steps">' . $steps . '</ol><div class="kzhn-passport-main">' . $panels . '</div></div>';
}
