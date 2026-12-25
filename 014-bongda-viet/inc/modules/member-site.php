<?php
defined('ABSPATH') || exit;

add_filter('bdvn_member_look', fn ($look) => array_merge($look, array_intersect_key(bdvn_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdvn_logo())));

add_filter('bdvnc_chat_rooms', function () {
    $rooms = array();
    foreach (BDVN_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdvnc_chat_page', fn () => bdvn_url('stream'));
add_filter('bdvn_member_page', fn ($on) => $on || in_array(bdvn_view(), array('stream', 'account'), true));
add_filter('bdvnc_avatar_team_url', fn ($url, $id) => BDVN_Media::url('teams', (int) $id), 10, 2);
add_filter('bdvnc_account_crumbs', fn () => bdvn_breadcrumbs(array(array('Tài khoản'))));

function bdvn_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDVN_SPORTS[$sport]) ? $sport : 'football');
}

function bdvn_controller_account(): array
{
    return array(
        'data' => bdvnc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdvnc_account_url(),
        'noindex' => true,
    );
}
