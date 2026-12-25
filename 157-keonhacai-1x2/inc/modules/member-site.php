<?php
defined('ABSPATH') || exit;

add_filter('knmw_member_look', fn ($look) => array_merge($look, array_intersect_key(knmw_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knmw_logo())));

add_filter('knmwc_chat_rooms', function () {
    $rooms = array();
    foreach (KNMW_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knmwc_chat_page', fn () => knmw_url('stream'));
add_filter('knmw_member_page', fn ($on) => $on || in_array(knmw_view(), array('stream', 'account'), true));
add_filter('knmwc_avatar_team_url', fn ($url, $id) => KNMW_Media::url('teams', (int) $id), 10, 2);
add_filter('knmwc_account_crumbs', fn () => knmw_breadcrumbs(array(array('Tài khoản'))));

function knmw_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNMW_SPORTS[$sport]) ? $sport : 'football');
}

function knmw_controller_account(): array
{
    return array(
        'data' => knmwc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knmwc_account_url(),
        'noindex' => true,
    );
}
