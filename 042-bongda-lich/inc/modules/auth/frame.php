<?php

defined('ABSPATH') || exit;

function bdli_auth_frame(string $mode, string $panels): string
{
    return '<div class="bdli-vestibule-box" role="dialog" aria-modal="true">' . bdli_auth_close($mode)
        . '<div class="bdli-vestibule-main">' . $panels . '</div>'
        . '<div class="bdli-vestibule-stub">' . bdli_auth_brand() . bdli_auth_perks() . '</div></div>';
}

function bdli_auth_perks(): string
{
    $perks = array(bdli_auth_text('perk_comment'), bdli_auth_text('perk_avatar'), bdli_auth_text('perk_safe'));
    if (bdli_member_on('chat') && bdlic_chat_rooms()) {
        array_splice($perks, 1, 0, array(bdli_auth_text('perk_chat')));
    }
    return '<ul class="bdli-vestibule-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
