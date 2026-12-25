<?php
defined('ABSPATH') || exit;

add_filter('bzba_member_look', fn ($look) => array_merge($look, array_intersect_key(bzba_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bzba_logo())));

add_filter('bzbac_chat_rooms', function () {
    $rooms = array();
    foreach (BZBA_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bzbac_chat_page', fn () => bzba_url('stream'));
add_filter('bzba_member_page', fn ($on) => $on || in_array(bzba_view(), array('stream', 'account'), true));
add_filter('bzbac_avatar_team_url', fn ($url, $id) => BZBA_Media::url('teams', (int) $id), 10, 2);
add_filter('bzbac_account_crumbs', fn () => bzba_breadcrumbs(array(array('Tài khoản'))));

function bzba_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZBA_SPORTS[$sport]) ? $sport : 'football');
}

function bzba_controller_account(): array
{
    return array(
        'data' => bzbac_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bzbac_account_url(),
        'noindex' => true,
    );
}
