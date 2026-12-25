<?php

defined('ABSPATH') || exit;

function bds_auth_frame(string $mode, string $panels): string
{
    return '<div class="bds-checkpoint-box" role="dialog" aria-modal="true">' . bds_auth_close($mode)
        . '<div class="bds-checkpoint-main">' . $panels . '</div>'
        . '<div class="bds-checkpoint-stub">' . bds_auth_brand() . bds_auth_perks() . '</div></div>';
}

function bds_auth_perks(): string
{
    $perks = array(bds_auth_text('perk_comment'), bds_auth_text('perk_avatar'), bds_auth_text('perk_safe'));
    if (bds_member_on('chat') && bdsc_chat_rooms()) {
        array_splice($perks, 1, 0, array(bds_auth_text('perk_chat')));
    }
    return '<ul class="bds-checkpoint-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
