<?php
defined('ABSPATH') || exit;

add_filter('goar_member_look', fn ($look) => array_merge($look, array_intersect_key(goar_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => goar_logo())));

add_filter('goarc_chat_rooms', function () {
    $rooms = array();
    foreach (GOAR_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('goarc_chat_page', fn () => goar_url('stream'));
add_filter('goar_member_page', fn ($on) => $on || in_array(goar_view(), array('stream', 'account'), true));
add_filter('goarc_avatar_team_url', fn ($url, $id) => GOAR_Media::url('teams', (int) $id), 10, 2);
add_filter('goarc_account_crumbs', fn () => goar_breadcrumbs(array(array('Tài khoản'))));

function goar_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOAR_SPORTS[$sport]) ? $sport : 'football');
}

function goar_controller_account(): array
{
    return array(
        'data' => goarc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => goarc_account_url(),
        'noindex' => true,
    );
}
