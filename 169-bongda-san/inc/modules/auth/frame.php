<?php

defined('ABSPATH') || exit;

function bzsa_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bzsa_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bzsa-idcheck-box" role="dialog" aria-modal="true">' . bzsa_auth_close($mode) . bzsa_auth_brand()
        . '<ol class="bzsa-idcheck-steps">' . $steps . '</ol><div class="bzsa-idcheck-main">' . $panels . '</div></div>';
}
