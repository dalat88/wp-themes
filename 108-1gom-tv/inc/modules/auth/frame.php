<?php

defined('ABSPATH') || exit;

function gotv_auth_frame(string $mode, string $panels): string
{
    return '<div class="gotv-access-box" role="dialog" aria-modal="true">' . gotv_auth_close($mode)
        . '<aside class="gotv-access-side">' . gotv_auth_brand() . '<p class="gotv-access-slogan">' . esc_html(gotv_auth_text('slogan')) . '</p>' . gotv_auth_perks() . '</aside>'
        . '<div class="gotv-access-main">' . $panels . '</div></div>';
}

function gotv_auth_perks(): string
{
    $perks = array(gotv_auth_text('perk_comment'), gotv_auth_text('perk_avatar'), gotv_auth_text('perk_safe'));
    if (gotv_member_on('chat') && gotvc_chat_rooms()) {
        array_splice($perks, 1, 0, array(gotv_auth_text('perk_chat')));
    }
    return '<ul class="gotv-access-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
