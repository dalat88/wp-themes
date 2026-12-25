<?php
defined('ABSPATH') || exit;

add_filter('kzsa_member_look', fn ($look) => array_merge($look, array_intersect_key(kzsa_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kzsa_logo())));

add_filter('kzsac_chat_rooms', function () {
    $rooms = array();
    foreach (KZSA_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kzsac_chat_page', fn () => kzsa_url('stream'));
add_filter('kzsa_member_page', fn ($on) => $on || in_array(kzsa_view(), array('stream', 'account'), true));
add_filter('kzsac_avatar_team_url', fn ($url, $id) => KZSA_Media::url('teams', (int) $id), 10, 2);
add_filter('kzsac_account_crumbs', fn () => kzsa_breadcrumbs(array(array('Tài khoản'))));

function kzsa_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZSA_SPORTS[$sport]) ? $sport : 'football');
}

function kzsa_controller_account(): array
{
    return array(
        'data' => kzsac_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kzsac_account_url(),
        'noindex' => true,
    );
}
