<?php
defined('ABSPATH') || exit;

add_filter('gomx_member_look', fn ($look) => array_merge($look, array_intersect_key(gomx_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gomx_logo())));

add_filter('gomxc_chat_rooms', function () {
    $rooms = array();
    foreach (GOMX_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('gomxc_chat_page', fn () => gomx_url('stream'));
add_filter('gomx_member_page', fn ($on) => $on || in_array(gomx_view(), array('stream', 'account'), true));
add_filter('gomxc_avatar_team_url', fn ($url, $id) => GOMX_Media::url('teams', (int) $id), 10, 2);
add_filter('gomxc_account_crumbs', fn () => gomx_breadcrumbs(array(array('Tài khoản'))));

function gomx_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOMX_SPORTS[$sport]) ? $sport : 'football');
}

function gomx_controller_account(): array
{
    return array(
        'data' => gomxc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => gomxc_account_url(),
        'noindex' => true,
    );
}
