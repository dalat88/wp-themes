<?php
defined('ABSPATH') || exit;

add_filter('kzhn_member_look', fn ($look) => array_merge($look, array_intersect_key(kzhn_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kzhn_logo())));

add_filter('kzhnc_chat_rooms', function () {
    $rooms = array();
    foreach (KZHN_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kzhnc_chat_page', fn () => kzhn_url('stream'));
add_filter('kzhn_member_page', fn ($on) => $on || in_array(kzhn_view(), array('stream', 'account'), true));
add_filter('kzhnc_avatar_team_url', fn ($url, $id) => KZHN_Media::url('teams', (int) $id), 10, 2);
add_filter('kzhnc_account_crumbs', fn () => kzhn_breadcrumbs(array(array('Tài khoản'))));

function kzhn_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZHN_SPORTS[$sport]) ? $sport : 'football');
}

function kzhn_controller_account(): array
{
    return array(
        'data' => kzhnc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kzhnc_account_url(),
        'noindex' => true,
    );
}
