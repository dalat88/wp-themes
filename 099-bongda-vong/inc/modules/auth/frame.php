<?php

defined('ABSPATH') || exit;

function bzvo_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bzvo_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bzvo-lockbox-box" role="dialog" aria-modal="true">' . bzvo_auth_close($mode) . bzvo_auth_brand()
        . '<ol class="bzvo-lockbox-steps">' . $steps . '</ol><div class="bzvo-lockbox-main">' . $panels . '</div></div>';
}
