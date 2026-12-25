<?php
defined('ABSPATH') || exit;

add_filter('utng_member_look', fn ($look) => array_merge($look, array_intersect_key(utng_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utng_logo())));

add_filter('utngc_chat_rooms', function () {
    $rooms = array();
    foreach (UTNG_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('utngc_chat_page', fn () => utng_url('stream'));
add_filter('utng_member_page', fn ($on) => $on || in_array(utng_view(), array('stream', 'account'), true));
add_filter('utngc_avatar_team_url', fn ($url, $id) => UTNG_Media::url('teams', (int) $id), 10, 2);
add_filter('utngc_account_crumbs', fn () => utng_breadcrumbs(array(array('Tài khoản'))));

function utng_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTNG_SPORTS[$sport]) ? $sport : 'football');
}

function utng_controller_account(): array
{
    return array(
        'data' => utngc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => utngc_account_url(),
        'noindex' => true,
    );
}
