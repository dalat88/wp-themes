<?php
defined('ABSPATH') || exit;

add_filter('skpr_member_look', fn ($look) => array_merge($look, array_intersect_key(skpr_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skpr_logo())));

add_filter('skprc_chat_rooms', function () {
    $rooms = array();
    foreach (SKPR_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('skprc_chat_page', fn () => skpr_url('stream'));
add_filter('skpr_member_page', fn ($on) => $on || in_array(skpr_view(), array('stream', 'account'), true));
add_filter('skprc_avatar_team_url', fn ($url, $id) => SKPR_Media::url('teams', (int) $id), 10, 2);
add_filter('skprc_account_crumbs', fn () => skpr_breadcrumbs(array(array('Tài khoản'))));

function skpr_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKPR_SPORTS[$sport]) ? $sport : 'football');
}

function skpr_controller_account(): array
{
    return array(
        'data' => skprc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => skprc_account_url(),
        'noindex' => true,
    );
}
