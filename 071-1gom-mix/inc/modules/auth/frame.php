<?php

defined('ABSPATH') || exit;

function gomx_auth_frame(string $mode, string $panels): string
{
    return '<div class="gomx-idcheck-box" role="dialog" aria-modal="true">' . gomx_auth_close($mode)
        . '<aside class="gomx-idcheck-side">' . gomx_auth_brand() . '<p class="gomx-idcheck-slogan">' . esc_html(gomx_auth_text('slogan')) . '</p>' . gomx_auth_perks() . '</aside>'
        . '<div class="gomx-idcheck-main">' . $panels . '</div></div>';
}

function gomx_auth_perks(): string
{
    $perks = array(gomx_auth_text('perk_comment'), gomx_auth_text('perk_avatar'), gomx_auth_text('perk_safe'));
    if (gomx_member_on('chat') && gomxc_chat_rooms()) {
        array_splice($perks, 1, 0, array(gomx_auth_text('perk_chat')));
    }
    return '<ul class="gomx-idcheck-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
