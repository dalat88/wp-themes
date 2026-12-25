<?php
defined('ABSPATH') || exit;

add_filter('skmw_member_look', fn ($look) => array_merge($look, array_intersect_key(skmw_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skmw_logo())));

add_filter('skmwc_chat_rooms', function () {
    $rooms = array();
    foreach (SKMW_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('skmwc_chat_page', fn () => skmw_url('stream'));
add_filter('skmw_member_page', fn ($on) => $on || in_array(skmw_view(), array('stream', 'account'), true));
add_filter('skmwc_avatar_team_url', fn ($url, $id) => SKMW_Media::url('teams', (int) $id), 10, 2);
add_filter('skmwc_account_crumbs', fn () => skmw_breadcrumbs(array(array('Tài khoản'))));

function skmw_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKMW_SPORTS[$sport]) ? $sport : 'football');
}

function skmw_controller_account(): array
{
    return array(
        'data' => skmwc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => skmwc_account_url(),
        'noindex' => true,
    );
}
