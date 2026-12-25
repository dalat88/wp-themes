<?php

defined('ABSPATH') || exit;

function tlp_auth_frame(string $mode, string $panels): string
{
    return '<div class="tlp-gate-box" role="dialog" aria-modal="true">' . tlp_auth_close($mode)
        . '<div class="tlp-gate-main">' . $panels . '</div>'
        . '<div class="tlp-gate-stub">' . tlp_auth_brand() . tlp_auth_perks() . '</div></div>';
}

function tlp_auth_perks(): string
{
    $perks = array(tlp_auth_text('perk_comment'), tlp_auth_text('perk_avatar'), tlp_auth_text('perk_safe'));
    if (tlp_member_on('chat') && tlpc_chat_rooms()) {
        array_splice($perks, 1, 0, array(tlp_auth_text('perk_chat')));
    }
    return '<ul class="tlp-gate-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
