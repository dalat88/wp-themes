<?php

defined('ABSPATH') || exit;

function utou_auth_frame(string $mode, string $panels): string
{
    return '<div class="utou-portal-box" role="dialog" aria-modal="true">' . utou_auth_close($mode)
        . '<div class="utou-portal-main">' . $panels . '</div>'
        . '<div class="utou-portal-stub">' . utou_auth_brand() . utou_auth_perks() . '</div></div>';
}

function utou_auth_perks(): string
{
    $perks = array(utou_auth_text('perk_comment'), utou_auth_text('perk_avatar'), utou_auth_text('perk_safe'));
    if (utou_member_on('chat') && utouc_chat_rooms()) {
        array_splice($perks, 1, 0, array(utou_auth_text('perk_chat')));
    }
    return '<ul class="utou-portal-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
