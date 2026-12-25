<?php

defined('ABSPATH') || exit;

function skb_auth_frame(string $mode, string $panels): string
{
    $steps = implode('', array_map(fn ($key) => '<li>' . esc_html(skb_auth_text($key)) . '</li>', array('step_form', 'step_code', 'step_done')));
    return '<div class="skb-idcheck-box" role="dialog" aria-modal="true">' . skb_auth_close($mode) . skb_auth_brand()
        . '<ol class="skb-idcheck-steps">' . $steps . '</ol><div class="skb-idcheck-main">' . $panels . '</div></div>';
}
