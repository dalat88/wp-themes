<?php

defined('ABSPATH') || exit;

function goxs_auth_frame(string $mode, string $panels): string
{
    return '<div class="goxs-gate-box" role="dialog" aria-modal="true">' . goxs_auth_close($mode)
        . '<aside class="goxs-gate-side">' . goxs_auth_brand() . '<p class="goxs-gate-slogan">' . esc_html(goxs_auth_text('slogan')) . '</p>' . goxs_auth_perks() . '</aside>'
        . '<div class="goxs-gate-main">' . $panels . '</div></div>';
}

function goxs_auth_perks(): string
{
    $perks = array(goxs_auth_text('perk_comment'), goxs_auth_text('perk_avatar'), goxs_auth_text('perk_safe'));
    if (goxs_member_on('chat') && goxsc_chat_rooms()) {
        array_splice($perks, 1, 0, array(goxs_auth_text('perk_chat')));
    }
    return '<ul class="goxs-gate-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
