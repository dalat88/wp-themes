<?php

defined('ABSPATH') || exit;

function skmw_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skmw_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skmw-turnstile-box" role="dialog" aria-modal="true">' . skmw_auth_close($mode) . skmw_auth_brand()
        . '<ol class="skmw-turnstile-steps">' . $steps . '</ol><div class="skmw-turnstile-main">' . $panels . '</div></div>';
}
