<?php

defined('ABSPATH') || exit;

function utbi_auth_frame(string $mode, string $panels): string
{
    return '<div class="utbi-doorway-box" role="dialog" aria-modal="true">' . utbi_auth_close($mode)
        . '<div class="utbi-doorway-main">' . $panels . '</div>'
        . '<div class="utbi-doorway-stub">' . utbi_auth_brand() . utbi_auth_perks() . '</div></div>';
}

function utbi_auth_perks(): string
{
    $perks = array(utbi_auth_text('perk_comment'), utbi_auth_text('perk_avatar'), utbi_auth_text('perk_safe'));
    if (utbi_member_on('chat') && utbic_chat_rooms()) {
        array_splice($perks, 1, 0, array(utbi_auth_text('perk_chat')));
    }
    return '<ul class="utbi-doorway-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
