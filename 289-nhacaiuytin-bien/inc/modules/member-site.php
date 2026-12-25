<?php
defined('ABSPATH') || exit;

add_filter('utbi_member_look', fn ($look) => array_merge($look, array_intersect_key(utbi_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utbi_logo())));

add_filter('utbic_chat_rooms', function () {
    $rooms = array();
    foreach (UTBI_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('utbic_chat_page', fn () => utbi_url('stream'));
add_filter('utbi_member_page', fn ($on) => $on || in_array(utbi_view(), array('stream', 'account'), true));
add_filter('utbic_avatar_team_url', fn ($url, $id) => UTBI_Media::url('teams', (int) $id), 10, 2);
add_filter('utbic_account_crumbs', fn () => utbi_breadcrumbs(array(array('Tài khoản'))));

function utbi_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTBI_SPORTS[$sport]) ? $sport : 'football');
}

function utbi_controller_account(): array
{
    return array(
        'data' => utbic_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => utbic_account_url(),
        'noindex' => true,
    );
}
