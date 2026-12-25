<?php
defined('ABSPATH') || exit;

add_filter('nwg_member_look', fn ($look) => array_merge($look, array_intersect_key(nwg_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => nwg_logo())));

add_filter('nwgc_chat_rooms', function () {
    $rooms = array();
    foreach (NWG_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('nwgc_chat_page', fn () => nwg_url('stream'));
add_filter('nwg_member_page', fn ($on) => $on || in_array(nwg_view(), array('stream', 'account'), true));
add_filter('nwgc_avatar_team_url', fn ($url, $id) => NWG_Media::url('teams', (int) $id), 10, 2);
add_filter('nwgc_account_crumbs', fn () => nwg_breadcrumbs(array(array('Tài khoản'))));

function nwg_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(NWG_SPORTS[$sport]) ? $sport : 'football');
}

function nwg_controller_account(): array
{
    return array(
        'data' => nwgc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => nwgc_account_url(),
        'noindex' => true,
    );
}
