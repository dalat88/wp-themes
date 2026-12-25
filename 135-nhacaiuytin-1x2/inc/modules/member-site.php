<?php
defined('ABSPATH') || exit;

add_filter('utmw_member_look', fn ($look) => array_merge($look, array_intersect_key(utmw_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utmw_logo())));

add_filter('utmwc_chat_rooms', function () {
    $rooms = array();
    foreach (UTMW_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('utmwc_chat_page', fn () => utmw_url('stream'));
add_filter('utmw_member_page', fn ($on) => $on || in_array(utmw_view(), array('stream', 'account'), true));
add_filter('utmwc_avatar_team_url', fn ($url, $id) => UTMW_Media::url('teams', (int) $id), 10, 2);
add_filter('utmwc_account_crumbs', fn () => utmw_breadcrumbs(array(array('Tài khoản'))));

function utmw_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTMW_SPORTS[$sport]) ? $sport : 'football');
}

function utmw_controller_account(): array
{
    return array(
        'data' => utmwc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => utmwc_account_url(),
        'noindex' => true,
    );
}
