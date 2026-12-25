<?php

defined('ABSPATH') || exit;

function bdlv_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(bdlv_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="bdlv-idcheck-box" role="dialog" aria-modal="true">' . bdlv_auth_close($mode) . bdlv_auth_brand()
        . '<ol class="bdlv-idcheck-steps">' . $steps . '</ol><div class="bdlv-idcheck-main">' . $panels . '</div></div>';
}
