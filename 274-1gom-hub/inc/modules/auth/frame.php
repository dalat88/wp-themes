<?php

defined('ABSPATH') || exit;

function gohu_auth_frame(string $mode, string $panels): string
{
    return '<div class="gohu-checkpoint-box" role="dialog" aria-modal="true">' . gohu_auth_close($mode)
        . '<aside class="gohu-checkpoint-side">' . gohu_auth_brand() . '<p class="gohu-checkpoint-slogan">' . esc_html(gohu_auth_text('slogan')) . '</p>' . gohu_auth_perks() . '</aside>'
        . '<div class="gohu-checkpoint-main">' . $panels . '</div></div>';
}

function gohu_auth_perks(): string
{
    $perks = array(gohu_auth_text('perk_comment'), gohu_auth_text('perk_avatar'), gohu_auth_text('perk_safe'));
    if (gohu_member_on('chat') && gohuc_chat_rooms()) {
        array_splice($perks, 1, 0, array(gohu_auth_text('perk_chat')));
    }
    return '<ul class="gohu-checkpoint-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
