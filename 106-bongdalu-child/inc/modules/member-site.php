<?php
defined('ABSPATH') || exit;

add_filter('bdl_member_look', fn ($look) => array_merge($look, array_intersect_key(bdl_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdl_logo())));

add_filter('bdlc_chat_rooms', function () {
    $rooms = array();
    foreach (BDL_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdlc_chat_page', fn () => bdl_url('stream'));
add_filter('bdl_member_page', fn ($on) => $on || in_array(bdl_view(), array('stream', 'account'), true));
add_filter('bdlc_avatar_team_url', fn ($url, $id) => BDL_Media::url('teams', (int) $id), 10, 2);
add_filter('bdlc_account_crumbs', fn () => bdl_breadcrumbs(array(array('Tài khoản'))));

function bdl_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDL_SPORTS[$sport]) ? $sport : 'football');
}

function bdl_controller_account(): array
{
    return array(
        'data' => bdlc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdlc_account_url(),
        'noindex' => true,
    );
}
