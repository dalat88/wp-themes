<?php
defined('ABSPATH') || exit;

add_filter('bdhh_member_look', fn ($look) => array_merge($look, array_intersect_key(bdhh_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdhh_logo())));

add_filter('bdhhc_chat_rooms', function () {
    $rooms = array();
    foreach (BDHH_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdhhc_chat_page', fn () => bdhh_url('stream'));
add_filter('bdhh_member_page', fn ($on) => $on || in_array(bdhh_view(), array('stream', 'account'), true));
add_filter('bdhhc_avatar_team_url', fn ($url, $id) => BDHH_Media::url('teams', (int) $id), 10, 2);
add_filter('bdhhc_account_crumbs', fn () => bdhh_breadcrumbs(array(array('Tài khoản'))));

function bdhh_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDHH_SPORTS[$sport]) ? $sport : 'football');
}

function bdhh_controller_account(): array
{
    return array(
        'data' => bdhhc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdhhc_account_url(),
        'noindex' => true,
    );
}
