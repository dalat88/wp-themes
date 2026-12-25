<?php

defined('ABSPATH') || exit;

function smb_auth_frame(string $mode, string $panels): string
{
    return '<div class="smb-signdesk-box" role="dialog" aria-modal="true">' . smb_auth_close($mode)
        . '<div class="smb-signdesk-main">' . $panels . '</div>'
        . '<div class="smb-signdesk-stub">' . smb_auth_brand() . smb_auth_perks() . '</div></div>';
}

function smb_auth_perks(): string
{
    $perks = array(smb_auth_text('perk_comment'), smb_auth_text('perk_avatar'), smb_auth_text('perk_safe'));
    if (smb_member_on('chat') && smbc_chat_rooms()) {
        array_splice($perks, 1, 0, array(smb_auth_text('perk_chat')));
    }
    return '<ul class="smb-signdesk-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
