<?php

defined('ABSPATH') || exit;

function bdtv_auth_frame(string $mode, string $panels): string
{
    return '<div class="bdtv-gateway-box" role="dialog" aria-modal="true">' . bdtv_auth_close($mode)
        . '<aside class="bdtv-gateway-side">' . bdtv_auth_brand() . '<p class="bdtv-gateway-slogan">' . esc_html(bdtv_auth_text('slogan')) . '</p>' . bdtv_auth_perks() . '</aside>'
        . '<div class="bdtv-gateway-main">' . $panels . '</div></div>';
}

function bdtv_auth_perks(): string
{
    $perks = array(bdtv_auth_text('perk_comment'), bdtv_auth_text('perk_avatar'), bdtv_auth_text('perk_safe'));
    if (bdtv_member_on('chat') && bdtvc_chat_rooms()) {
        array_splice($perks, 1, 0, array(bdtv_auth_text('perk_chat')));
    }
    return '<ul class="bdtv-gateway-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
