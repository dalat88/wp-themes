<?php
defined('ABSPATH') || exit;

add_filter('knts_member_look', fn ($look) => array_merge($look, array_intersect_key(knts_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knts_logo())));

add_filter('kntsc_chat_rooms', function () {
    $rooms = array();
    foreach (KNTS_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kntsc_chat_page', fn () => knts_url('stream'));
add_filter('knts_member_page', fn ($on) => $on || in_array(knts_view(), array('stream', 'account'), true));
add_filter('kntsc_avatar_team_url', fn ($url, $id) => KNTS_Media::url('teams', (int) $id), 10, 2);
add_filter('kntsc_account_crumbs', fn () => knts_breadcrumbs(array(array('Tài khoản'))));

function knts_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNTS_SPORTS[$sport]) ? $sport : 'football');
}

function knts_controller_account(): array
{
    return array(
        'data' => kntsc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kntsc_account_url(),
        'noindex' => true,
    );
}
