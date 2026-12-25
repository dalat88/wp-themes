<?php

defined('ABSPATH') || exit;

function ccb_auth_frame(string $mode, string $panels): string
{
    return '<div class="ccb-signdesk-box" role="dialog" aria-modal="true">' . ccb_auth_close($mode)
        . '<aside class="ccb-signdesk-side">' . ccb_auth_brand() . '<p class="ccb-signdesk-slogan">' . esc_html(ccb_auth_text('slogan')) . '</p>' . ccb_auth_perks() . '</aside>'
        . '<div class="ccb-signdesk-main">' . $panels . '</div></div>';
}

function ccb_auth_perks(): string
{
    $perks = array(ccb_auth_text('perk_comment'), ccb_auth_text('perk_avatar'), ccb_auth_text('perk_safe'));
    if (ccb_member_on('chat') && ccbc_chat_rooms()) {
        array_splice($perks, 1, 0, array(ccb_auth_text('perk_chat')));
    }
    return '<ul class="ccb-signdesk-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
