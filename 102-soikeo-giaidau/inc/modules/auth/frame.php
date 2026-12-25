<?php

defined('ABSPATH') || exit;

function skgd_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skgd_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skgd-turnstile-box" role="dialog" aria-modal="true">' . skgd_auth_close($mode) . skgd_auth_brand()
        . '<ol class="skgd-turnstile-steps">' . $steps . '</ol><div class="skgd-turnstile-main">' . $panels . '</div></div>';
}
