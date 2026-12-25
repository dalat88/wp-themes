<?php
defined('ABSPATH') || exit;

add_filter('tlp_member_look', fn ($look) => array_merge($look, array_intersect_key(tlp_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tlp_logo())));

add_filter('tlpc_chat_rooms', function () {
    $rooms = array();
    foreach (TLP_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tlpc_chat_page', fn () => tlp_url('stream'));
add_filter('tlp_member_page', fn ($on) => $on || in_array(tlp_view(), array('stream', 'account'), true));
add_filter('tlpc_avatar_team_url', fn ($url, $id) => TLP_Media::url('teams', (int) $id), 10, 2);
add_filter('tlpc_account_crumbs', fn () => tlp_breadcrumbs(array(array('Tài khoản'))));

function tlp_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TLP_SPORTS[$sport]) ? $sport : 'football');
}

function tlp_controller_account(): array
{
    return array(
        'data' => tlpc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tlpc_account_url(),
        'noindex' => true,
    );
}
