<?php

defined('ABSPATH') || exit;

function goli_auth_frame(string $mode, string $panels): string
{
    return '<div class="goli-doorway-box" role="dialog" aria-modal="true">' . goli_auth_close($mode)
        . '<aside class="goli-doorway-side">' . goli_auth_brand() . '<p class="goli-doorway-slogan">' . esc_html(goli_auth_text('slogan')) . '</p>' . goli_auth_perks() . '</aside>'
        . '<div class="goli-doorway-main">' . $panels . '</div></div>';
}

function goli_auth_perks(): string
{
    $perks = array(goli_auth_text('perk_comment'), goli_auth_text('perk_avatar'), goli_auth_text('perk_safe'));
    if (goli_member_on('chat') && golic_chat_rooms()) {
        array_splice($perks, 1, 0, array(goli_auth_text('perk_chat')));
    }
    return '<ul class="goli-doorway-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
