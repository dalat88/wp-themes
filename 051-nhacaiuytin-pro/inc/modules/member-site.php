<?php
defined('ABSPATH') || exit;

add_filter('ncp_member_look', fn ($look) => array_merge($look, array_intersect_key(ncp_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => ncp_logo())));

add_filter('ncpc_chat_rooms', function () {
    $rooms = array();
    foreach (NCP_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('ncpc_chat_page', fn () => ncp_url('stream'));
add_filter('ncp_member_page', fn ($on) => $on || in_array(ncp_view(), array('stream', 'account'), true));
add_filter('ncpc_avatar_team_url', fn ($url, $id) => NCP_Media::url('teams', (int) $id), 10, 2);
add_filter('ncpc_account_crumbs', fn () => ncp_breadcrumbs(array(array('Tài khoản'))));

function ncp_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(NCP_SPORTS[$sport]) ? $sport : 'football');
}

function ncp_controller_account(): array
{
    return array(
        'data' => ncpc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => ncpc_account_url(),
        'noindex' => true,
    );
}
