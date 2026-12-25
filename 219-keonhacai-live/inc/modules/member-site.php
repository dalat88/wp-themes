<?php
defined('ABSPATH') || exit;

add_filter('knl_member_look', fn ($look) => array_merge($look, array_intersect_key(knl_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knl_logo())));

add_filter('knlc_chat_rooms', function () {
    $rooms = array();
    foreach (KNL_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knlc_chat_page', fn () => knl_url('stream'));
add_filter('knl_member_page', fn ($on) => $on || in_array(knl_view(), array('stream', 'account'), true));
add_filter('knlc_avatar_team_url', fn ($url, $id) => KNL_Media::url('teams', (int) $id), 10, 2);
add_filter('knlc_account_crumbs', fn () => knl_breadcrumbs(array(array('Tài khoản'))));

function knl_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNL_SPORTS[$sport]) ? $sport : 'football');
}

function knl_controller_account(): array
{
    return array(
        'data' => knlc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knlc_account_url(),
        'noindex' => true,
    );
}
