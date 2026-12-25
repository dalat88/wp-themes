<?php

defined('ABSPATH') || exit;

function blu_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(blu_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="blu-access-box" role="dialog" aria-modal="true">' . blu_auth_close($mode) . blu_auth_brand()
        . '<ol class="blu-access-steps">' . $steps . '</ol><div class="blu-access-main">' . $panels . '</div></div>';
}
