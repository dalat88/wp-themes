<?php
defined('ABSPATH') || exit;

add_filter('sklv_member_look', fn ($look) => array_merge($look, array_intersect_key(sklv_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => sklv_logo())));

add_filter('sklvc_chat_rooms', function () {
    $rooms = array();
    foreach (SKLV_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('sklvc_chat_page', fn () => sklv_url('stream'));
add_filter('sklv_member_page', fn ($on) => $on || in_array(sklv_view(), array('stream', 'account'), true));
add_filter('sklvc_avatar_team_url', fn ($url, $id) => SKLV_Media::url('teams', (int) $id), 10, 2);
add_filter('sklvc_account_crumbs', fn () => sklv_breadcrumbs(array(array('Tài khoản'))));

function sklv_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKLV_SPORTS[$sport]) ? $sport : 'football');
}

function sklv_controller_account(): array
{
    return array(
        'data' => sklvc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => sklvc_account_url(),
        'noindex' => true,
    );
}
