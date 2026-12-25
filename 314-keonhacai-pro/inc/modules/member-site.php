<?php
defined('ABSPATH') || exit;

add_filter('knp_member_look', fn ($look) => array_merge($look, array_intersect_key(knp_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knp_logo())));

add_filter('knpc_chat_rooms', function () {
    $rooms = array();
    foreach (KNP_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knpc_chat_page', fn () => knp_url('stream'));
add_filter('knp_member_page', fn ($on) => $on || in_array(knp_view(), array('stream', 'account'), true));
add_filter('knpc_avatar_team_url', fn ($url, $id) => KNP_Media::url('teams', (int) $id), 10, 2);
add_filter('knpc_account_crumbs', fn () => knp_breadcrumbs(array(array('Tài khoản'))));

function knp_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNP_SPORTS[$sport]) ? $sport : 'football');
}

function knp_controller_account(): array
{
    return array(
        'data' => knpc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knpc_account_url(),
        'noindex' => true,
    );
}
