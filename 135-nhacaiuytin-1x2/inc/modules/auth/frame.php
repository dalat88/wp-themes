<?php

defined('ABSPATH') || exit;

function utmw_auth_frame(string $mode, string $panels): string
{
    return '<div class="utmw-portal-box" role="dialog" aria-modal="true">' . utmw_auth_close($mode)
        . '<div class="utmw-portal-main">' . $panels . '</div>'
        . '<div class="utmw-portal-stub">' . utmw_auth_brand() . utmw_auth_perks() . '</div></div>';
}

function utmw_auth_perks(): string
{
    $perks = array(utmw_auth_text('perk_comment'), utmw_auth_text('perk_avatar'), utmw_auth_text('perk_safe'));
    if (utmw_member_on('chat') && utmwc_chat_rooms()) {
        array_splice($perks, 1, 0, array(utmw_auth_text('perk_chat')));
    }
    return '<ul class="utmw-portal-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
