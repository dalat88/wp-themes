<?php

defined('ABSPATH') || exit;

function ckli_auth_frame(string $mode, string $panels): string
{
    return '<div class="ckli-portal-box" role="dialog" aria-modal="true">' . ckli_auth_close($mode)
        . '<div class="ckli-portal-main">' . $panels . '</div>'
        . '<div class="ckli-portal-stub">' . ckli_auth_brand() . ckli_auth_perks() . '</div></div>';
}

function ckli_auth_perks(): string
{
    $perks = array(ckli_auth_text('perk_comment'), ckli_auth_text('perk_avatar'), ckli_auth_text('perk_safe'));
    if (ckli_member_on('chat') && cklic_chat_rooms()) {
        array_splice($perks, 1, 0, array(ckli_auth_text('perk_chat')));
    }
    return '<ul class="ckli-portal-perks"><li>' . implode('</li><li>', array_map('esc_html', $perks)) . '</li></ul>';
}
