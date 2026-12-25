<?php
defined('ABSPATH') || exit;

add_filter('kzcn_member_look', fn ($look) => array_merge($look, array_intersect_key(kzcn_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kzcn_logo())));

add_filter('kzcnc_chat_rooms', function () {
    $rooms = array();
    foreach (KZCN_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kzcnc_chat_page', fn () => kzcn_url('stream'));
add_filter('kzcn_member_page', fn ($on) => $on || in_array(kzcn_view(), array('stream', 'account'), true));
add_filter('kzcnc_avatar_team_url', fn ($url, $id) => KZCN_Media::url('teams', (int) $id), 10, 2);
add_filter('kzcnc_account_crumbs', fn () => kzcn_breadcrumbs(array(array('Tài khoản'))));

function kzcn_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZCN_SPORTS[$sport]) ? $sport : 'football');
}

function kzcn_controller_account(): array
{
    return array(
        'data' => kzcnc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kzcnc_account_url(),
        'noindex' => true,
    );
}
