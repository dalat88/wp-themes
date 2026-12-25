<?php

defined('ABSPATH') || exit;

function kni_auth_frame(string $mode, string $panels): string
{
    return '<div class="kni-checkpoint-box" role="dialog" aria-modal="true">' . kni_auth_close($mode)
        . '<div class="kni-checkpoint-main">' . $panels . '</div>'
        . '<div class="kni-checkpoint-stub">' . kni_auth_brand() . kni_auth_perks() . '</div></div>';
}

function kni_auth_perks(): string
{
    $perks = array(kni_auth_text('perk_comment'), kni_auth_text('perk_avatar'), kni_auth_text('perk_safe'));
    if (kni_member_on('chat') && knic_chat_rooms()) {
        array_splice($perks, 1, 0, array(kni_auth_text('perk_chat')));
    }
    return '<ul class="kni-checkpoint-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
