<?php
defined('ABSPATH') || exit;

add_filter('goxs_member_look', fn ($look) => array_merge($look, array_intersect_key(goxs_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => goxs_logo())));

add_filter('goxsc_chat_rooms', function () {
    $rooms = array();
    foreach (GOXS_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('goxsc_chat_page', fn () => goxs_url('stream'));
add_filter('goxs_member_page', fn ($on) => $on || in_array(goxs_view(), array('stream', 'account'), true));
add_filter('goxsc_avatar_team_url', fn ($url, $id) => GOXS_Media::url('teams', (int) $id), 10, 2);
add_filter('goxsc_account_crumbs', fn () => goxs_breadcrumbs(array(array('Tài khoản'))));

function goxs_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOXS_SPORTS[$sport]) ? $sport : 'football');
}

function goxs_controller_account(): array
{
    return array(
        'data' => goxsc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => goxsc_account_url(),
        'noindex' => true,
    );
}
