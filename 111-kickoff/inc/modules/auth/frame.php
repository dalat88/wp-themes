<?php

defined('ABSPATH') || exit;

function kf_auth_frame(string $mode, string $panels): string
{
    return '<div class="kf-turnstile-box" role="dialog" aria-modal="true">' . kf_auth_close($mode)
        . '<aside class="kf-turnstile-side">' . kf_auth_brand() . '<p class="kf-turnstile-slogan">' . esc_html(kf_auth_text('slogan')) . '</p>' . kf_auth_perks() . '</aside>'
        . '<div class="kf-turnstile-main">' . $panels . '</div></div>';
}

function kf_auth_perks(): string
{
    $perks = array(kf_auth_text('perk_comment'), kf_auth_text('perk_avatar'), kf_auth_text('perk_safe'));
    if (kf_member_on('chat') && kfc_chat_rooms()) {
        array_splice($perks, 1, 0, array(kf_auth_text('perk_chat')));
    }
    return '<ul class="kf-turnstile-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
