<?php
defined('ABSPATH') || exit;

add_filter('mcn_member_look', fn ($look) => array_merge($look, array_intersect_key(mcn_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => mcn_logo())));

add_filter('mcnc_chat_rooms', function () {
    $rooms = array();
    foreach (MCN_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('mcnc_chat_page', fn () => mcn_url('stream'));
add_filter('mcn_member_page', fn ($on) => $on || in_array(mcn_view(), array('stream', 'account'), true));
add_filter('mcnc_avatar_team_url', fn ($url, $id) => MCN_Media::url('teams', (int) $id), 10, 2);
add_filter('mcnc_account_crumbs', fn () => mcn_breadcrumbs(array(array('Tài khoản'))));

function mcn_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(MCN_SPORTS[$sport]) ? $sport : 'football');
}

function mcn_controller_account(): array
{
    return array(
        'data' => mcnc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => mcnc_account_url(),
        'noindex' => true,
    );
}
