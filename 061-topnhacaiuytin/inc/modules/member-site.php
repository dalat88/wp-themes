<?php
defined('ABSPATH') || exit;

add_filter('tnu_member_look', fn ($look) => array_merge($look, array_intersect_key(tnu_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tnu_logo())));

add_filter('tnuc_chat_rooms', function () {
    $rooms = array();
    foreach (TNU_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tnuc_chat_page', fn () => tnu_url('stream'));
add_filter('tnu_member_page', fn ($on) => $on || in_array(tnu_view(), array('stream', 'account'), true));
add_filter('tnuc_avatar_team_url', fn ($url, $id) => TNU_Media::url('teams', (int) $id), 10, 2);
add_filter('tnuc_account_crumbs', fn () => tnu_breadcrumbs(array(array('Tài khoản'))));

function tnu_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TNU_SPORTS[$sport]) ? $sport : 'football');
}

function tnu_controller_account(): array
{
    return array(
        'data' => tnuc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tnuc_account_url(),
        'noindex' => true,
    );
}
