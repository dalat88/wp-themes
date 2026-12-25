<?php
defined('ABSPATH') || exit;

add_filter('bdtv_member_look', fn ($look) => array_merge($look, array_intersect_key(bdtv_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdtv_logo())));

add_filter('bdtvc_chat_rooms', function () {
    $rooms = array();
    foreach (BDTV_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdtvc_chat_page', fn () => bdtv_url('stream'));
add_filter('bdtv_member_page', fn ($on) => $on || in_array(bdtv_view(), array('stream', 'account'), true));
add_filter('bdtvc_avatar_team_url', fn ($url, $id) => BDTV_Media::url('teams', (int) $id), 10, 2);
add_filter('bdtvc_account_crumbs', fn () => bdtv_breadcrumbs(array(array('Tài khoản'))));

function bdtv_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDTV_SPORTS[$sport]) ? $sport : 'football');
}

function bdtv_controller_account(): array
{
    return array(
        'data' => bdtvc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdtvc_account_url(),
        'noindex' => true,
    );
}
