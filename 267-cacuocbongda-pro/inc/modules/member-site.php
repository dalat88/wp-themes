<?php
defined('ABSPATH') || exit;

add_filter('ccp_member_look', fn ($look) => array_merge($look, array_intersect_key(ccp_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => ccp_logo())));

add_filter('ccpc_chat_rooms', function () {
    $rooms = array();
    foreach (CCP_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('ccpc_chat_page', fn () => ccp_url('stream'));
add_filter('ccp_member_page', fn ($on) => $on || in_array(ccp_view(), array('stream', 'account'), true));
add_filter('ccpc_avatar_team_url', fn ($url, $id) => CCP_Media::url('teams', (int) $id), 10, 2);
add_filter('ccpc_account_crumbs', fn () => ccp_breadcrumbs(array(array('Tài khoản'))));

function ccp_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(CCP_SPORTS[$sport]) ? $sport : 'football');
}

function ccp_controller_account(): array
{
    return array(
        'data' => ccpc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => ccpc_account_url(),
        'noindex' => true,
    );
}
