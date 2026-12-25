<?php

defined('ABSPATH') || exit;

function bdbh_auth_frame(string $mode, string $panels): string
{
    return '<div class="bdbh-lockbox-box" role="dialog" aria-modal="true">' . bdbh_auth_close($mode)
        . '<aside class="bdbh-lockbox-side">' . bdbh_auth_brand() . '<p class="bdbh-lockbox-slogan">' . esc_html(bdbh_auth_text('slogan')) . '</p>' . bdbh_auth_perks() . '</aside>'
        . '<div class="bdbh-lockbox-main">' . $panels . '</div></div>';
}

function bdbh_auth_perks(): string
{
    $perks = array(bdbh_auth_text('perk_comment'), bdbh_auth_text('perk_avatar'), bdbh_auth_text('perk_safe'));
    if (bdbh_member_on('chat') && bdbhc_chat_rooms()) {
        array_splice($perks, 1, 0, array(bdbh_auth_text('perk_chat')));
    }
    return '<ul class="bdbh-lockbox-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
