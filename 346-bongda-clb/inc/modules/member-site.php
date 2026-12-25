<?php
defined('ABSPATH') || exit;

add_filter('bzcl_member_look', fn ($look) => array_merge($look, array_intersect_key(bzcl_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bzcl_logo())));

add_filter('bzclc_chat_rooms', function () {
    $rooms = array();
    foreach (BZCL_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bzclc_chat_page', fn () => bzcl_url('stream'));
add_filter('bzcl_member_page', fn ($on) => $on || in_array(bzcl_view(), array('stream', 'account'), true));
add_filter('bzclc_avatar_team_url', fn ($url, $id) => BZCL_Media::url('teams', (int) $id), 10, 2);
add_filter('bzclc_account_crumbs', fn () => bzcl_breadcrumbs(array(array('Tài khoản'))));

function bzcl_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZCL_SPORTS[$sport]) ? $sport : 'football');
}

function bzcl_controller_account(): array
{
    return array(
        'data' => bzclc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bzclc_account_url(),
        'noindex' => true,
    );
}
