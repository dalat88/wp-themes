<?php

defined('ABSPATH') || exit;

function knk_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(knk_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="knk-turnstile-box" role="dialog" aria-modal="true">' . knk_auth_close($mode) . knk_auth_brand()
        . '<ol class="knk-turnstile-steps">' . $steps . '</ol><div class="knk-turnstile-main">' . $panels . '</div></div>';
}
