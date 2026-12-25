<?php
defined('ABSPATH') || exit;

add_filter('bznh_member_look', fn ($look) => array_merge($look, array_intersect_key(bznh_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bznh_logo())));

add_filter('bznhc_chat_rooms', function () {
    $rooms = array();
    foreach (BZNH_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bznhc_chat_page', fn () => bznh_url('stream'));
add_filter('bznh_member_page', fn ($on) => $on || in_array(bznh_view(), array('stream', 'account'), true));
add_filter('bznhc_avatar_team_url', fn ($url, $id) => BZNH_Media::url('teams', (int) $id), 10, 2);
add_filter('bznhc_account_crumbs', fn () => bznh_breadcrumbs(array(array('Tài khoản'))));

function bznh_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZNH_SPORTS[$sport]) ? $sport : 'football');
}

function bznh_controller_account(): array
{
    return array(
        'data' => bznhc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bznhc_account_url(),
        'noindex' => true,
    );
}
