<?php
defined('ABSPATH') || exit;

add_filter('utlv_member_look', fn ($look) => array_merge($look, array_intersect_key(utlv_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utlv_logo())));

add_filter('utlvc_chat_rooms', function () {
    $rooms = array();
    foreach (UTLV_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('utlvc_chat_page', fn () => utlv_url('stream'));
add_filter('utlv_member_page', fn ($on) => $on || in_array(utlv_view(), array('stream', 'account'), true));
add_filter('utlvc_avatar_team_url', fn ($url, $id) => UTLV_Media::url('teams', (int) $id), 10, 2);
add_filter('utlvc_account_crumbs', fn () => utlv_breadcrumbs(array(array('Tài khoản'))));

function utlv_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTLV_SPORTS[$sport]) ? $sport : 'football');
}

function utlv_controller_account(): array
{
    return array(
        'data' => utlvc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => utlvc_account_url(),
        'noindex' => true,
    );
}
