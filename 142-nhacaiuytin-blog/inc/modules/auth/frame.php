<?php

defined('ABSPATH') || exit;

function ncb_auth_frame(string $mode, string $panels): string
{
    return '<div class="ncb-signdesk-box" role="dialog" aria-modal="true">' . ncb_auth_close($mode)
        . '<aside class="ncb-signdesk-side">' . ncb_auth_brand() . '<p class="ncb-signdesk-slogan">' . esc_html(ncb_auth_text('slogan')) . '</p>' . ncb_auth_perks() . '</aside>'
        . '<div class="ncb-signdesk-main">' . $panels . '</div></div>';
}

function ncb_auth_perks(): string
{
    $perks = array(ncb_auth_text('perk_comment'), ncb_auth_text('perk_avatar'), ncb_auth_text('perk_safe'));
    if (ncb_member_on('chat') && ncbc_chat_rooms()) {
        array_splice($perks, 1, 0, array(ncb_auth_text('perk_chat')));
    }
    return '<ul class="ncb-signdesk-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
