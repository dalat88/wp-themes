<?php

defined('ABSPATH') || exit;

function bznh_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bznh_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bznh-passport-box" role="dialog" aria-modal="true">' . bznh_auth_close($mode) . bznh_auth_brand()
        . '<ol class="bznh-passport-steps">' . $steps . '</ol><div class="bznh-passport-main">' . $panels . '</div></div>';
}
