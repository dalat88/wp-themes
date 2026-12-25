<?php
defined('ABSPATH') || exit;

add_filter('bzsa_member_look', fn ($look) => array_merge($look, array_intersect_key(bzsa_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bzsa_logo())));

add_filter('bzsac_chat_rooms', function () {
    $rooms = array();
    foreach (BZSA_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bzsac_chat_page', fn () => bzsa_url('stream'));
add_filter('bzsa_member_page', fn ($on) => $on || in_array(bzsa_view(), array('stream', 'account'), true));
add_filter('bzsac_avatar_team_url', fn ($url, $id) => BZSA_Media::url('teams', (int) $id), 10, 2);
add_filter('bzsac_account_crumbs', fn () => bzsa_breadcrumbs(array(array('Tài khoản'))));

function bzsa_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZSA_SPORTS[$sport]) ? $sport : 'football');
}

function bzsa_controller_account(): array
{
    return array(
        'data' => bzsac_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bzsac_account_url(),
        'noindex' => true,
    );
}
