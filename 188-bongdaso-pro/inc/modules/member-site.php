<?php
defined('ABSPATH') || exit;

add_filter('bdp_member_look', fn ($look) => array_merge($look, array_intersect_key(bdp_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdp_logo())));

add_filter('bdpc_chat_rooms', function () {
    $rooms = array();
    foreach (BDP_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdpc_chat_page', fn () => bdp_url('stream'));
add_filter('bdp_member_page', fn ($on) => $on || in_array(bdp_view(), array('stream', 'account'), true));
add_filter('bdpc_avatar_team_url', fn ($url, $id) => BDP_Media::url('teams', (int) $id), 10, 2);
add_filter('bdpc_account_crumbs', fn () => bdp_breadcrumbs(array(array('Tài khoản'))));

function bdp_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDP_SPORTS[$sport]) ? $sport : 'football');
}

function bdp_controller_account(): array
{
    return array(
        'data' => bdpc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdpc_account_url(),
        'noindex' => true,
    );
}
