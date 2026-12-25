<?php

defined('ABSPATH') || exit;

function utli_auth_frame(string $mode, string $panels): string
{
    return '<div class="utli-vestibule-box" role="dialog" aria-modal="true">' . utli_auth_close($mode)
        . '<div class="utli-vestibule-main">' . $panels . '</div>'
        . '<div class="utli-vestibule-stub">' . utli_auth_brand() . utli_auth_perks() . '</div></div>';
}

function utli_auth_perks(): string
{
    $perks = array(utli_auth_text('perk_comment'), utli_auth_text('perk_avatar'), utli_auth_text('perk_safe'));
    if (utli_member_on('chat') && utlic_chat_rooms()) {
        array_splice($perks, 1, 0, array(utli_auth_text('perk_chat')));
    }
    return '<ul class="utli-vestibule-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
