<?php

defined('ABSPATH') || exit;

function utng_auth_frame(string $mode, string $panels): string
{
    return '<div class="utng-gateway-box" role="dialog" aria-modal="true">' . utng_auth_close($mode)
        . '<div class="utng-gateway-main">' . $panels . '</div>'
        . '<div class="utng-gateway-stub">' . utng_auth_brand() . utng_auth_perks() . '</div></div>';
}

function utng_auth_perks(): string
{
    $perks = array(utng_auth_text('perk_comment'), utng_auth_text('perk_avatar'), utng_auth_text('perk_safe'));
    if (utng_member_on('chat') && utngc_chat_rooms()) {
        array_splice($perks, 1, 0, array(utng_auth_text('perk_chat')));
    }
    return '<ul class="utng-gateway-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
