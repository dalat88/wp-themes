<?php
defined('ABSPATH') || exit;

add_filter('knm_member_look', fn ($look) => array_merge($look, array_intersect_key(knm_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knm_logo())));

add_filter('knmc_chat_rooms', function () {
    $rooms = array();
    foreach (KNM_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knmc_chat_page', fn () => knm_url('stream'));
add_filter('knm_member_page', fn ($on) => $on || in_array(knm_view(), array('stream', 'account'), true));
add_filter('knmc_avatar_team_url', fn ($url, $id) => KNM_Media::url('teams', (int) $id), 10, 2);
add_filter('knmc_account_crumbs', fn () => knm_breadcrumbs(array(array('Tài khoản'))));

function knm_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNM_SPORTS[$sport]) ? $sport : 'football');
}

function knm_controller_account(): array
{
    return array(
        'data' => knmc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knmc_account_url(),
        'noindex' => true,
    );
}
