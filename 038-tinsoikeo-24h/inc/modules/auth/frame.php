<?php

defined('ABSPATH') || exit;

function tsh_auth_frame(string $mode, string $panels): string
{
    return '<div class="tsh-access-box" role="dialog" aria-modal="true">' . tsh_auth_close($mode)
        . '<aside class="tsh-access-side">' . tsh_auth_brand() . '<p class="tsh-access-slogan">' . esc_html(tsh_auth_text('slogan')) . '</p>' . tsh_auth_perks() . '</aside>'
        . '<div class="tsh-access-main">' . $panels . '</div></div>';
}

function tsh_auth_perks(): string
{
    $perks = array(tsh_auth_text('perk_comment'), tsh_auth_text('perk_avatar'), tsh_auth_text('perk_safe'));
    if (tsh_member_on('chat') && tshc_chat_rooms()) {
        array_splice($perks, 1, 0, array(tsh_auth_text('perk_chat')));
    }
    return '<ul class="tsh-access-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
