<?php
defined('ABSPATH') || exit;

add_filter('knbd_member_look', fn ($look) => array_merge($look, array_intersect_key(knbd_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knbd_logo())));

add_filter('knbdc_chat_rooms', function () {
    $rooms = array();
    foreach (KNBD_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knbdc_chat_page', fn () => knbd_url('stream'));
add_filter('knbd_member_page', fn ($on) => $on || in_array(knbd_view(), array('stream', 'account'), true));
add_filter('knbdc_avatar_team_url', fn ($url, $id) => KNBD_Media::url('teams', (int) $id), 10, 2);
add_filter('knbdc_account_crumbs', fn () => knbd_breadcrumbs(array(array('Tài khoản'))));

function knbd_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNBD_SPORTS[$sport]) ? $sport : 'football');
}

function knbd_controller_account(): array
{
    return array(
        'data' => knbdc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knbdc_account_url(),
        'noindex' => true,
    );
}
