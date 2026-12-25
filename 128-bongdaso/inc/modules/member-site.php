<?php
defined('ABSPATH') || exit;

add_filter('bds_member_look', fn ($look) => array_merge($look, array_intersect_key(bds_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bds_logo())));

add_filter('bdsc_chat_rooms', function () {
    $rooms = array();
    foreach (BDS_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdsc_chat_page', fn () => bds_url('stream'));
add_filter('bds_member_page', fn ($on) => $on || in_array(bds_view(), array('stream', 'account'), true));
add_filter('bdsc_avatar_team_url', fn ($url, $id) => BDS_Media::url('teams', (int) $id), 10, 2);
add_filter('bdsc_account_crumbs', fn () => bds_breadcrumbs(array(array('Tài khoản'))));

function bds_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDS_SPORTS[$sport]) ? $sport : 'football');
}

function bds_controller_account(): array
{
    return array(
        'data' => bdsc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdsc_account_url(),
        'noindex' => true,
    );
}
