<?php

defined('ABSPATH') || exit;

function utlv_auth_frame(string $mode, string $panels): string
{
    return '<div class="utlv-idcheck-box" role="dialog" aria-modal="true">' . utlv_auth_close($mode)
        . '<div class="utlv-idcheck-main">' . $panels . '</div>'
        . '<div class="utlv-idcheck-stub">' . utlv_auth_brand() . utlv_auth_perks() . '</div></div>';
}

function utlv_auth_perks(): string
{
    $perks = array(utlv_auth_text('perk_comment'), utlv_auth_text('perk_avatar'), utlv_auth_text('perk_safe'));
    if (utlv_member_on('chat') && utlvc_chat_rooms()) {
        array_splice($perks, 1, 0, array(utlv_auth_text('perk_chat')));
    }
    return '<ul class="utlv-idcheck-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
