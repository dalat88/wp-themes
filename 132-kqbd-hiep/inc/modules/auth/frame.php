<?php

defined('ABSPATH') || exit;

function kzhi_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(kzhi_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="kzhi-checkpoint-box" role="dialog" aria-modal="true">' . kzhi_auth_close($mode) . kzhi_auth_brand()
        . '<ol class="kzhi-checkpoint-steps">' . $steps . '</ol><div class="kzhi-checkpoint-main">' . $panels . '</div></div>';
}
