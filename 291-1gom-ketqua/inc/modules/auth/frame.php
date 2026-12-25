<?php

defined('ABSPATH') || exit;

function gokq_auth_frame(string $mode, string $panels): string
{
    return '<div class="gokq-turnstile-box" role="dialog" aria-modal="true">' . gokq_auth_close($mode)
        . '<aside class="gokq-turnstile-side">' . gokq_auth_brand() . '<p class="gokq-turnstile-slogan">' . esc_html(gokq_auth_text('slogan')) . '</p>' . gokq_auth_perks() . '</aside>'
        . '<div class="gokq-turnstile-main">' . $panels . '</div></div>';
}

function gokq_auth_perks(): string
{
    $perks = array(gokq_auth_text('perk_comment'), gokq_auth_text('perk_avatar'), gokq_auth_text('perk_safe'));
    if (gokq_member_on('chat') && gokqc_chat_rooms()) {
        array_splice($perks, 1, 0, array(gokq_auth_text('perk_chat')));
    }
    return '<ul class="gokq-turnstile-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
