<?php

defined('ABSPATH') || exit;

function skpr_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skpr_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skpr-access-box" role="dialog" aria-modal="true">' . skpr_auth_close($mode) . skpr_auth_brand()
        . '<ol class="skpr-access-steps">' . $steps . '</ol><div class="skpr-access-main">' . $panels . '</div></div>';
}
