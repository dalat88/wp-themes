<?php
defined('ABSPATH') || exit;

add_filter('bzar_member_look', fn ($look) => array_merge($look, array_intersect_key(bzar_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bzar_logo())));

add_filter('bzarc_chat_rooms', function () {
    $rooms = array();
    foreach (BZAR_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bzarc_chat_page', fn () => bzar_url('stream'));
add_filter('bzar_member_page', fn ($on) => $on || in_array(bzar_view(), array('stream', 'account'), true));
add_filter('bzarc_avatar_team_url', fn ($url, $id) => BZAR_Media::url('teams', (int) $id), 10, 2);
add_filter('bzarc_account_crumbs', fn () => bzar_breadcrumbs(array(array('Tài khoản'))));

function bzar_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZAR_SPORTS[$sport]) ? $sport : 'football');
}

function bzar_controller_account(): array
{
    return array(
        'data' => bzarc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bzarc_account_url(),
        'noindex' => true,
    );
}
