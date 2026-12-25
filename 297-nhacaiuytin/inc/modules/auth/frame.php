<?php

defined('ABSPATH') || exit;

function ncu_auth_frame(string $mode, string $panels): string
{
    return '<div class="ncu-access-box" role="dialog" aria-modal="true">' . ncu_auth_close($mode)
        . '<div class="ncu-access-main">' . $panels . '</div>'
        . '<div class="ncu-access-stub">' . ncu_auth_brand() . ncu_auth_perks() . '</div></div>';
}

function ncu_auth_perks(): string
{
    $perks = array(ncu_auth_text('perk_comment'), ncu_auth_text('perk_avatar'), ncu_auth_text('perk_safe'));
    if (ncu_member_on('chat') && ncuc_chat_rooms()) {
        array_splice($perks, 1, 0, array(ncu_auth_text('perk_chat')));
    }
    return '<ul class="ncu-access-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
