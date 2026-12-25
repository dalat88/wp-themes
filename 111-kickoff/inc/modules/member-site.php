<?php
defined('ABSPATH') || exit;

add_filter('kf_member_look', fn ($look) => array_merge($look, array_intersect_key(kf_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kf_logo())));

add_filter('kfc_chat_rooms', function () {
    $rooms = array();
    foreach (KF_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kfc_chat_page', fn () => kf_url('stream'));
add_filter('kf_member_page', fn ($on) => $on || in_array(kf_view(), array('stream', 'account'), true));
add_filter('kfc_avatar_team_url', fn ($url, $id) => KF_Media::url('teams', (int) $id), 10, 2);
add_filter('kfc_account_crumbs', fn () => kf_breadcrumbs(array(array('Tài khoản'))));

function kf_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KF_SPORTS[$sport]) ? $sport : 'football');
}

function kf_controller_account(): array
{
    return array(
        'data' => kfc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kfc_account_url(),
        'noindex' => true,
    );
}
