<?php

defined('ABSPATH') || exit;

function utra_auth_frame(string $mode, string $panels): string
{
    return '<div class="utra-checkpoint-box" role="dialog" aria-modal="true">' . utra_auth_close($mode)
        . '<div class="utra-checkpoint-main">' . $panels . '</div>'
        . '<div class="utra-checkpoint-stub">' . utra_auth_brand() . utra_auth_perks() . '</div></div>';
}

function utra_auth_perks(): string
{
    $perks = array(utra_auth_text('perk_comment'), utra_auth_text('perk_avatar'), utra_auth_text('perk_safe'));
    if (utra_member_on('chat') && utrac_chat_rooms()) {
        array_splice($perks, 1, 0, array(utra_auth_text('perk_chat')));
    }
    return '<ul class="utra-checkpoint-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
