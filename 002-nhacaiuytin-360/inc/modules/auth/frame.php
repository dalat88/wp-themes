<?php

defined('ABSPATH') || exit;

function utts_auth_frame(string $mode, string $panels): string
{
    return '<div class="utts-turnstile-box" role="dialog" aria-modal="true">' . utts_auth_close($mode)
        . '<div class="utts-turnstile-main">' . $panels . '</div>'
        . '<div class="utts-turnstile-stub">' . utts_auth_brand() . utts_auth_perks() . '</div></div>';
}

function utts_auth_perks(): string
{
    $perks = array(utts_auth_text('perk_comment'), utts_auth_text('perk_avatar'), utts_auth_text('perk_safe'));
    if (utts_member_on('chat') && uttsc_chat_rooms()) {
        array_splice($perks, 1, 0, array(utts_auth_text('perk_chat')));
    }
    return '<ul class="utts-turnstile-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
