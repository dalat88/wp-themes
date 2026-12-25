<?php
defined('ABSPATH') || exit;

add_filter('kzng_member_look', fn ($look) => array_merge($look, array_intersect_key(kzng_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kzng_logo())));

add_filter('kzngc_chat_rooms', function () {
    $rooms = array();
    foreach (KZNG_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kzngc_chat_page', fn () => kzng_url('stream'));
add_filter('kzng_member_page', fn ($on) => $on || in_array(kzng_view(), array('stream', 'account'), true));
add_filter('kzngc_avatar_team_url', fn ($url, $id) => KZNG_Media::url('teams', (int) $id), 10, 2);
add_filter('kzngc_account_crumbs', fn () => kzng_breadcrumbs(array(array('Tài khoản'))));

function kzng_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZNG_SPORTS[$sport]) ? $sport : 'football');
}

function kzng_controller_account(): array
{
    return array(
        'data' => kzngc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kzngc_account_url(),
        'noindex' => true,
    );
}
