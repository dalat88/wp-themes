<?php

defined('ABSPATH') || exit;

function bzba_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bzba_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bzba-idcheck-box" role="dialog" aria-modal="true">' . bzba_auth_close($mode) . bzba_auth_brand()
        . '<ol class="bzba-idcheck-steps">' . $steps . '</ol><div class="bzba-idcheck-main">' . $panels . '</div></div>';
}
