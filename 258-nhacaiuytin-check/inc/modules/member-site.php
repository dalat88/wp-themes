<?php
defined('ABSPATH') || exit;

add_filter('ncc_member_look', fn ($look) => array_merge($look, array_intersect_key(ncc_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => ncc_logo())));

add_filter('nccc_chat_rooms', function () {
    $rooms = array();
    foreach (NCC_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('nccc_chat_page', fn () => ncc_url('stream'));
add_filter('ncc_member_page', fn ($on) => $on || in_array(ncc_view(), array('stream', 'account'), true));
add_filter('nccc_avatar_team_url', fn ($url, $id) => NCC_Media::url('teams', (int) $id), 10, 2);
add_filter('nccc_account_crumbs', fn () => ncc_breadcrumbs(array(array('Tài khoản'))));

function ncc_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(NCC_SPORTS[$sport]) ? $sport : 'football');
}

function ncc_controller_account(): array
{
    return array(
        'data' => nccc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => nccc_account_url(),
        'noindex' => true,
    );
}
