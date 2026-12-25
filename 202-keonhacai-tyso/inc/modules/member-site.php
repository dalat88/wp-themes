<?php
defined('ABSPATH') || exit;

add_filter('knlv_member_look', fn ($look) => array_merge($look, array_intersect_key(knlv_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knlv_logo())));

add_filter('knlvc_chat_rooms', function () {
    $rooms = array();
    foreach (KNLV_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knlvc_chat_page', fn () => knlv_url('stream'));
add_filter('knlv_member_page', fn ($on) => $on || in_array(knlv_view(), array('stream', 'account'), true));
add_filter('knlvc_avatar_team_url', fn ($url, $id) => KNLV_Media::url('teams', (int) $id), 10, 2);
add_filter('knlvc_account_crumbs', fn () => knlv_breadcrumbs(array(array('Tài khoản'))));

function knlv_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNLV_SPORTS[$sport]) ? $sport : 'football');
}

function knlv_controller_account(): array
{
    return array(
        'data' => knlvc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knlvc_account_url(),
        'noindex' => true,
    );
}
