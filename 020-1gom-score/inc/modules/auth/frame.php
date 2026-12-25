<?php

defined('ABSPATH') || exit;

function gosc_auth_frame(string $mode, string $panels): string
{
    return '<div class="gosc-access-box" role="dialog" aria-modal="true">' . gosc_auth_close($mode)
        . '<aside class="gosc-access-side">' . gosc_auth_brand() . '<p class="gosc-access-slogan">' . esc_html(gosc_auth_text('slogan')) . '</p>' . gosc_auth_perks() . '</aside>'
        . '<div class="gosc-access-main">' . $panels . '</div></div>';
}

function gosc_auth_perks(): string
{
    $perks = array(gosc_auth_text('perk_comment'), gosc_auth_text('perk_avatar'), gosc_auth_text('perk_safe'));
    if (gosc_member_on('chat') && goscc_chat_rooms()) {
        array_splice($perks, 1, 0, array(gosc_auth_text('perk_chat')));
    }
    return '<ul class="gosc-access-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
