<?php

defined('ABSPATH') || exit;

function tln_auth_frame(string $mode, string $panels): string
{
    return '<div class="tln-passport-box" role="dialog" aria-modal="true">' . tln_auth_close($mode)
        . '<aside class="tln-passport-side">' . tln_auth_brand() . '<p class="tln-passport-slogan">' . esc_html(tln_auth_text('slogan')) . '</p>' . tln_auth_perks() . '</aside>'
        . '<div class="tln-passport-main">' . $panels . '</div></div>';
}

function tln_auth_perks(): string
{
    $perks = array(tln_auth_text('perk_comment'), tln_auth_text('perk_avatar'), tln_auth_text('perk_safe'));
    if (tln_member_on('chat') && tlnc_chat_rooms()) {
        array_splice($perks, 1, 0, array(tln_auth_text('perk_chat')));
    }
    return '<ul class="tln-passport-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
