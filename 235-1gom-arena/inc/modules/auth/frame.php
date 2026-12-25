<?php

defined('ABSPATH') || exit;

function goar_auth_frame(string $mode, string $panels): string
{
    return '<div class="goar-lockbox-box" role="dialog" aria-modal="true">' . goar_auth_close($mode)
        . '<aside class="goar-lockbox-side">' . goar_auth_brand() . '<p class="goar-lockbox-slogan">' . esc_html(goar_auth_text('slogan')) . '</p>' . goar_auth_perks() . '</aside>'
        . '<div class="goar-lockbox-main">' . $panels . '</div></div>';
}

function goar_auth_perks(): string
{
    $perks = array(goar_auth_text('perk_comment'), goar_auth_text('perk_avatar'), goar_auth_text('perk_safe'));
    if (goar_member_on('chat') && goarc_chat_rooms()) {
        array_splice($perks, 1, 0, array(goar_auth_text('perk_chat')));
    }
    return '<ul class="goar-lockbox-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
