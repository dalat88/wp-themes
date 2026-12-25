<?php
defined('ABSPATH') || exit;

add_filter('knah_member_look', fn ($look) => array_merge($look, array_intersect_key(knah_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knah_logo())));

add_filter('knahc_chat_rooms', function () {
    $rooms = array();
    foreach (KNAH_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knahc_chat_page', fn () => knah_url('stream'));
add_filter('knah_member_page', fn ($on) => $on || in_array(knah_view(), array('stream', 'account'), true));
add_filter('knahc_avatar_team_url', fn ($url, $id) => KNAH_Media::url('teams', (int) $id), 10, 2);
add_filter('knahc_account_crumbs', fn () => knah_breadcrumbs(array(array('Tài khoản'))));

function knah_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNAH_SPORTS[$sport]) ? $sport : 'football');
}

function knah_controller_account(): array
{
    return array(
        'data' => knahc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knahc_account_url(),
        'noindex' => true,
    );
}
