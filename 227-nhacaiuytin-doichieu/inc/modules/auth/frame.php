<?php

defined('ABSPATH') || exit;

function utdc_auth_frame(string $mode, string $panels): string
{
    return '<div class="utdc-vestibule-box" role="dialog" aria-modal="true">' . utdc_auth_close($mode)
        . '<div class="utdc-vestibule-main">' . $panels . '</div>'
        . '<div class="utdc-vestibule-stub">' . utdc_auth_brand() . utdc_auth_perks() . '</div></div>';
}

function utdc_auth_perks(): string
{
    $perks = array(utdc_auth_text('perk_comment'), utdc_auth_text('perk_avatar'), utdc_auth_text('perk_safe'));
    if (utdc_member_on('chat') && utdcc_chat_rooms()) {
        array_splice($perks, 1, 0, array(utdc_auth_text('perk_chat')));
    }
    return '<ul class="utdc-vestibule-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
