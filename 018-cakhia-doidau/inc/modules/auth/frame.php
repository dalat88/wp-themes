<?php

defined('ABSPATH') || exit;

function ckdd_auth_frame(string $mode, string $panels): string
{
    return '<div class="ckdd-entry-box" role="dialog" aria-modal="true">' . ckdd_auth_close($mode)
        . '<aside class="ckdd-entry-side">' . ckdd_auth_brand() . '<p class="ckdd-entry-slogan">' . esc_html(ckdd_auth_text('slogan')) . '</p>' . ckdd_auth_perks() . '</aside>'
        . '<div class="ckdd-entry-main">' . $panels . '</div></div>';
}

function ckdd_auth_perks(): string
{
    $perks = array(ckdd_auth_text('perk_comment'), ckdd_auth_text('perk_avatar'), ckdd_auth_text('perk_safe'));
    if (ckdd_member_on('chat') && ckddc_chat_rooms()) {
        array_splice($perks, 1, 0, array(ckdd_auth_text('perk_chat')));
    }
    return '<ul class="ckdd-entry-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
