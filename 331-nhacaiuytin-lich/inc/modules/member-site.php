<?php
defined('ABSPATH') || exit;

add_filter('utli_member_look', fn ($look) => array_merge($look, array_intersect_key(utli_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utli_logo())));

add_filter('utlic_chat_rooms', function () {
    $rooms = array();
    foreach (UTLI_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('utlic_chat_page', fn () => utli_url('stream'));
add_filter('utli_member_page', fn ($on) => $on || in_array(utli_view(), array('stream', 'account'), true));
add_filter('utlic_avatar_team_url', fn ($url, $id) => UTLI_Media::url('teams', (int) $id), 10, 2);
add_filter('utlic_account_crumbs', fn () => utli_breadcrumbs(array(array('Tài khoản'))));

function utli_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTLI_SPORTS[$sport]) ? $sport : 'football');
}

function utli_controller_account(): array
{
    return array(
        'data' => utlic_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => utlic_account_url(),
        'noindex' => true,
    );
}
