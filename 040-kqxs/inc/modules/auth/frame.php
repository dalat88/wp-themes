<?php

defined('ABSPATH') || exit;

function kqx_auth_frame(string $mode, string $panels): string
{
    return '<div class="kqx-doorway-box" role="dialog" aria-modal="true">' . kqx_auth_close($mode)
        . '<aside class="kqx-doorway-side">' . kqx_auth_brand() . '<p class="kqx-doorway-slogan">' . esc_html(kqx_auth_text('slogan')) . '</p>' . kqx_auth_perks() . '</aside>'
        . '<div class="kqx-doorway-main">' . $panels . '</div></div>';
}

function kqx_auth_perks(): string
{
    $perks = array(kqx_auth_text('perk_comment'), kqx_auth_text('perk_avatar'), kqx_auth_text('perk_safe'));
    if (kqx_member_on('chat') && kqxc_chat_rooms()) {
        array_splice($perks, 1, 0, array(kqx_auth_text('perk_chat')));
    }
    return '<ul class="kqx-doorway-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
