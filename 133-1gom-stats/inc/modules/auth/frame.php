<?php

defined('ABSPATH') || exit;

function gost_auth_frame(string $mode, string $panels): string
{
    return '<div class="gost-turnstile-box" role="dialog" aria-modal="true">' . gost_auth_close($mode)
        . '<aside class="gost-turnstile-side">' . gost_auth_brand() . '<p class="gost-turnstile-slogan">' . esc_html(gost_auth_text('slogan')) . '</p>' . gost_auth_perks() . '</aside>'
        . '<div class="gost-turnstile-main">' . $panels . '</div></div>';
}

function gost_auth_perks(): string
{
    $perks = array(gost_auth_text('perk_comment'), gost_auth_text('perk_avatar'), gost_auth_text('perk_safe'));
    if (gost_member_on('chat') && gostc_chat_rooms()) {
        array_splice($perks, 1, 0, array(gost_auth_text('perk_chat')));
    }
    return '<ul class="gost-turnstile-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
