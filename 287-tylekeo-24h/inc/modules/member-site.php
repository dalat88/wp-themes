<?php
defined('ABSPATH') || exit;

add_filter('tlh_member_look', fn ($look) => array_merge($look, array_intersect_key(tlh_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tlh_logo())));

add_filter('tlhc_chat_rooms', function () {
    $rooms = array();
    foreach (TLH_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tlhc_chat_page', fn () => tlh_url('stream'));
add_filter('tlh_member_page', fn ($on) => $on || in_array(tlh_view(), array('stream', 'account'), true));
add_filter('tlhc_avatar_team_url', fn ($url, $id) => TLH_Media::url('teams', (int) $id), 10, 2);
add_filter('tlhc_account_crumbs', fn () => tlh_breadcrumbs(array(array('Tài khoản'))));

function tlh_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TLH_SPORTS[$sport]) ? $sport : 'football');
}

function tlh_controller_account(): array
{
    return array(
        'data' => tlhc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tlhc_account_url(),
        'noindex' => true,
    );
}
