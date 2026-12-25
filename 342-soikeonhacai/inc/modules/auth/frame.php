<?php

defined('ABSPATH') || exit;

function skn_auth_frame(string $mode, string $panels): string
{
    return '<div class="skn-checkpoint-box" role="dialog" aria-modal="true">' . skn_auth_close($mode)
        . '<div class="skn-checkpoint-main">' . $panels . '</div>'
        . '<div class="skn-checkpoint-stub">' . skn_auth_brand() . skn_auth_perks() . '</div></div>';
}

function skn_auth_perks(): string
{
    $perks = array(skn_auth_text('perk_comment'), skn_auth_text('perk_avatar'), skn_auth_text('perk_safe'));
    if (skn_member_on('chat') && sknc_chat_rooms()) {
        array_splice($perks, 1, 0, array(skn_auth_text('perk_chat')));
    }
    return '<ul class="skn-checkpoint-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
