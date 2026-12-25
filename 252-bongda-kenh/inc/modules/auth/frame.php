<?php

defined('ABSPATH') || exit;

function bzke_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bzke_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bzke-access-box" role="dialog" aria-modal="true">' . bzke_auth_close($mode) . bzke_auth_brand()
        . '<ol class="bzke-access-steps">' . $steps . '</ol><div class="bzke-access-main">' . $panels . '</div></div>';
}
