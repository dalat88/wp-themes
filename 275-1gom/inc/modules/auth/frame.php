<?php

defined('ABSPATH') || exit;

function gom_auth_frame(string $mode, string $panels): string
{
    return '<div class="gom-vestibule-box" role="dialog" aria-modal="true">' . gom_auth_close($mode)
        . '<aside class="gom-vestibule-side">' . gom_auth_brand() . '<p class="gom-vestibule-slogan">' . esc_html(gom_auth_text('slogan')) . '</p>' . gom_auth_perks() . '</aside>'
        . '<div class="gom-vestibule-main">' . $panels . '</div></div>';
}

function gom_auth_perks(): string
{
    $perks = array(gom_auth_text('perk_comment'), gom_auth_text('perk_avatar'), gom_auth_text('perk_safe'));
    if (gom_member_on('chat') && gomc_chat_rooms()) {
        array_splice($perks, 1, 0, array(gom_auth_text('perk_chat')));
    }
    return '<ul class="gom-vestibule-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
