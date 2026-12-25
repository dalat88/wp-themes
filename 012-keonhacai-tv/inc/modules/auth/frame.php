<?php

defined('ABSPATH') || exit;

function knt_auth_frame(string $mode, string $panels): string
{
    return '<div class="knt-gate-box" role="dialog" aria-modal="true">' . knt_auth_close($mode)
        . '<div class="knt-gate-main">' . $panels . '</div>'
        . '<div class="knt-gate-stub">' . knt_auth_brand() . knt_auth_perks() . '</div></div>';
}

function knt_auth_perks(): string
{
    $perks = array(knt_auth_text('perk_comment'), knt_auth_text('perk_avatar'), knt_auth_text('perk_safe'));
    if (knt_member_on('chat') && kntc_chat_rooms()) {
        array_splice($perks, 1, 0, array(knt_auth_text('perk_chat')));
    }
    return '<ul class="knt-gate-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
