<?php
defined('ABSPATH') || exit;

add_filter('bdbh_member_look', fn ($look) => array_merge($look, array_intersect_key(bdbh_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdbh_logo())));

add_filter('bdbhc_chat_rooms', function () {
    $rooms = array();
    foreach (BDBH_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdbhc_chat_page', fn () => bdbh_url('stream'));
add_filter('bdbh_member_page', fn ($on) => $on || in_array(bdbh_view(), array('stream', 'account'), true));
add_filter('bdbhc_avatar_team_url', fn ($url, $id) => BDBH_Media::url('teams', (int) $id), 10, 2);
add_filter('bdbhc_account_crumbs', fn () => bdbh_breadcrumbs(array(array('Tài khoản'))));

function bdbh_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDBH_SPORTS[$sport]) ? $sport : 'football');
}

function bdbh_controller_account(): array
{
    return array(
        'data' => bdbhc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdbhc_account_url(),
        'noindex' => true,
    );
}
