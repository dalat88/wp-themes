<?php
defined('ABSPATH') || exit;

add_filter('bdhn_member_look', fn ($look) => array_merge($look, array_intersect_key(bdhn_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdhn_logo())));

add_filter('bdhnc_chat_rooms', function () {
    $rooms = array();
    foreach (BDHN_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdhnc_chat_page', fn () => bdhn_url('stream'));
add_filter('bdhn_member_page', fn ($on) => $on || in_array(bdhn_view(), array('stream', 'account'), true));
add_filter('bdhnc_avatar_team_url', fn ($url, $id) => BDHN_Media::url('teams', (int) $id), 10, 2);
add_filter('bdhnc_account_crumbs', fn () => bdhn_breadcrumbs(array(array('Tài khoản'))));

function bdhn_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDHN_SPORTS[$sport]) ? $sport : 'football');
}

function bdhn_controller_account(): array
{
    return array(
        'data' => bdhnc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdhnc_account_url(),
        'noindex' => true,
    );
}
