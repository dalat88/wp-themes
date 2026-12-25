<?php
defined('ABSPATH') || exit;

add_filter('bdso_member_look', fn ($look) => array_merge($look, array_intersect_key(bdso_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdso_logo())));

add_filter('bdsoc_chat_rooms', function () {
    $rooms = array();
    foreach (BDSO_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdsoc_chat_page', fn () => bdso_url('stream'));
add_filter('bdso_member_page', fn ($on) => $on || in_array(bdso_view(), array('stream', 'account'), true));
add_filter('bdsoc_avatar_team_url', fn ($url, $id) => BDSO_Media::url('teams', (int) $id), 10, 2);
add_filter('bdsoc_account_crumbs', fn () => bdso_breadcrumbs(array(array('Tài khoản'))));

function bdso_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDSO_SPORTS[$sport]) ? $sport : 'football');
}

function bdso_controller_account(): array
{
    return array(
        'data' => bdsoc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdsoc_account_url(),
        'noindex' => true,
    );
}
