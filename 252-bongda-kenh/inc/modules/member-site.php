<?php
defined('ABSPATH') || exit;

add_filter('bzke_member_look', fn ($look) => array_merge($look, array_intersect_key(bzke_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bzke_logo())));

add_filter('bzkec_chat_rooms', function () {
    $rooms = array();
    foreach (BZKE_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bzkec_chat_page', fn () => bzke_url('stream'));
add_filter('bzke_member_page', fn ($on) => $on || in_array(bzke_view(), array('stream', 'account'), true));
add_filter('bzkec_avatar_team_url', fn ($url, $id) => BZKE_Media::url('teams', (int) $id), 10, 2);
add_filter('bzkec_account_crumbs', fn () => bzke_breadcrumbs(array(array('Tài khoản'))));

function bzke_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZKE_SPORTS[$sport]) ? $sport : 'football');
}

function bzke_controller_account(): array
{
    return array(
        'data' => bzkec_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bzkec_account_url(),
        'noindex' => true,
    );
}
