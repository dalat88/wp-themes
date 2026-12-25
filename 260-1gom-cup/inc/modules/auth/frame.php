<?php

defined('ABSPATH') || exit;

function gocu_auth_frame(string $mode, string $panels): string
{
    return '<div class="gocu-doorway-box" role="dialog" aria-modal="true">' . gocu_auth_close($mode)
        . '<aside class="gocu-doorway-side">' . gocu_auth_brand() . '<p class="gocu-doorway-slogan">' . esc_html(gocu_auth_text('slogan')) . '</p>' . gocu_auth_perks() . '</aside>'
        . '<div class="gocu-doorway-main">' . $panels . '</div></div>';
}

function gocu_auth_perks(): string
{
    $perks = array(gocu_auth_text('perk_comment'), gocu_auth_text('perk_avatar'), gocu_auth_text('perk_safe'));
    if (gocu_member_on('chat') && gocuc_chat_rooms()) {
        array_splice($perks, 1, 0, array(gocu_auth_text('perk_chat')));
    }
    return '<ul class="gocu-doorway-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
