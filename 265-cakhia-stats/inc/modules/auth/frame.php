<?php

defined('ABSPATH') || exit;

function ckst_auth_frame(string $mode, string $panels): string
{
    return '<div class="ckst-checkpoint-box" role="dialog" aria-modal="true">' . ckst_auth_close($mode)
        . '<aside class="ckst-checkpoint-side">' . ckst_auth_brand() . '<p class="ckst-checkpoint-slogan">' . esc_html(ckst_auth_text('slogan')) . '</p>' . ckst_auth_perks() . '</aside>'
        . '<div class="ckst-checkpoint-main">' . $panels . '</div></div>';
}

function ckst_auth_perks(): string
{
    $perks = array(ckst_auth_text('perk_comment'), ckst_auth_text('perk_avatar'), ckst_auth_text('perk_safe'));
    if (ckst_member_on('chat') && ckstc_chat_rooms()) {
        array_splice($perks, 1, 0, array(ckst_auth_text('perk_chat')));
    }
    return '<ul class="ckst-checkpoint-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
