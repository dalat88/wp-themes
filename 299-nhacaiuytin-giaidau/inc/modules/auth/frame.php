<?php

defined('ABSPATH') || exit;

function utgd_auth_frame(string $mode, string $panels): string
{
    return '<div class="utgd-idcheck-box" role="dialog" aria-modal="true">' . utgd_auth_close($mode)
        . '<div class="utgd-idcheck-main">' . $panels . '</div>'
        . '<div class="utgd-idcheck-stub">' . utgd_auth_brand() . utgd_auth_perks() . '</div></div>';
}

function utgd_auth_perks(): string
{
    $perks = array(utgd_auth_text('perk_comment'), utgd_auth_text('perk_avatar'), utgd_auth_text('perk_safe'));
    if (utgd_member_on('chat') && utgdc_chat_rooms()) {
        array_splice($perks, 1, 0, array(utgd_auth_text('perk_chat')));
    }
    return '<ul class="utgd-idcheck-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
