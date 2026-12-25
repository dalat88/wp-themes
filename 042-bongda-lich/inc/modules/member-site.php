<?php
defined('ABSPATH') || exit;

add_filter('bdli_member_look', fn ($look) => array_merge($look, array_intersect_key(bdli_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdli_logo())));

add_filter('bdlic_chat_rooms', function () {
    $rooms = array();
    foreach (BDLI_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdlic_chat_page', fn () => bdli_url('stream'));
add_filter('bdli_member_page', fn ($on) => $on || in_array(bdli_view(), array('stream', 'account'), true));
add_filter('bdlic_avatar_team_url', fn ($url, $id) => BDLI_Media::url('teams', (int) $id), 10, 2);
add_filter('bdlic_account_crumbs', fn () => bdli_breadcrumbs(array(array('Tài khoản'))));

function bdli_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDLI_SPORTS[$sport]) ? $sport : 'football');
}

function bdli_controller_account(): array
{
    return array(
        'data' => bdlic_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdlic_account_url(),
        'noindex' => true,
    );
}
