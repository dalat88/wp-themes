<?php

defined('ABSPATH') || exit;

function kzlu_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kzlu_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kzlu-passport-box" role="dialog" aria-modal="true">' . kzlu_auth_close($mode) . kzlu_auth_brand()
        . '<ol class="kzlu-passport-steps">' . $steps . '</ol><div class="kzlu-passport-main">' . $panels . '</div></div>';
}
