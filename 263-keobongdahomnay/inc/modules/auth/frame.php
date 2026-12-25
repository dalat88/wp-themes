<?php

defined('ABSPATH') || exit;

function kbh_auth_frame(string $mode, string $panels): string
{
    return '<div class="kbh-turnstile-box" role="dialog" aria-modal="true">' . kbh_auth_close($mode)
        . '<aside class="kbh-turnstile-side">' . kbh_auth_brand() . '<p class="kbh-turnstile-slogan">' . esc_html(kbh_auth_text('slogan')) . '</p>' . kbh_auth_perks() . '</aside>'
        . '<div class="kbh-turnstile-main">' . $panels . '</div></div>';
}

function kbh_auth_perks(): string
{
    $perks = array(kbh_auth_text('perk_comment'), kbh_auth_text('perk_avatar'), kbh_auth_text('perk_safe'));
    if (kbh_member_on('chat') && kbhc_chat_rooms()) {
        array_splice($perks, 1, 0, array(kbh_auth_text('perk_chat')));
    }
    return '<ul class="kbh-turnstile-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
