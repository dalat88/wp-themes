<?php

defined('ABSPATH') || exit;

function bdhn_auth_frame(string $mode, string $panels): string
{
    return '<div class="bdhn-gate-box" role="dialog" aria-modal="true">' . bdhn_auth_close($mode)
        . '<div class="bdhn-gate-main">' . $panels . '</div>'
        . '<div class="bdhn-gate-stub">' . bdhn_auth_brand() . bdhn_auth_perks() . '</div></div>';
}

function bdhn_auth_perks(): string
{
    $perks = array(bdhn_auth_text('perk_comment'), bdhn_auth_text('perk_avatar'), bdhn_auth_text('perk_safe'));
    if (bdhn_member_on('chat') && bdhnc_chat_rooms()) {
        array_splice($perks, 1, 0, array(bdhn_auth_text('perk_chat')));
    }
    return '<ul class="bdhn-gate-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
