<?php
defined('ABSPATH') || exit;

add_filter('kzca_member_look', fn ($look) => array_merge($look, array_intersect_key(kzca_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kzca_logo())));

add_filter('kzcac_chat_rooms', function () {
    $rooms = array();
    foreach (KZCA_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kzcac_chat_page', fn () => kzca_url('stream'));
add_filter('kzca_member_page', fn ($on) => $on || in_array(kzca_view(), array('stream', 'account'), true));
add_filter('kzcac_avatar_team_url', fn ($url, $id) => KZCA_Media::url('teams', (int) $id), 10, 2);
add_filter('kzcac_account_crumbs', fn () => kzca_breadcrumbs(array(array('Tài khoản'))));

function kzca_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZCA_SPORTS[$sport]) ? $sport : 'football');
}

function kzca_controller_account(): array
{
    return array(
        'data' => kzcac_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kzcac_account_url(),
        'noindex' => true,
    );
}
