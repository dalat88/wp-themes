<?php

defined('ABSPATH') || exit;

function bzar_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bzar_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bzar-access-box" role="dialog" aria-modal="true">' . bzar_auth_close($mode) . bzar_auth_brand()
        . '<ol class="bzar-access-steps">' . $steps . '</ol><div class="bzar-access-main">' . $panels . '</div></div>';
}
