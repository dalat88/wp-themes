<?php

defined('ABSPATH') || exit;

function tll_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(tll_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="tll-access-box" role="dialog" aria-modal="true">' . tll_auth_close($mode) . tll_auth_brand()
        . '<ol class="tll-access-steps">' . $steps . '</ol><div class="tll-access-main">' . $panels . '</div></div>';
}
