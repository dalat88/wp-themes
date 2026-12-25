<?php
defined('ABSPATH') || exit;

add_filter('utra_member_look', fn ($look) => array_merge($look, array_intersect_key(utra_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utra_logo())));

add_filter('utrac_chat_rooms', function () {
    $rooms = array();
    foreach (UTRA_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('utrac_chat_page', fn () => utra_url('stream'));
add_filter('utra_member_page', fn ($on) => $on || in_array(utra_view(), array('stream', 'account'), true));
add_filter('utrac_avatar_team_url', fn ($url, $id) => UTRA_Media::url('teams', (int) $id), 10, 2);
add_filter('utrac_account_crumbs', fn () => utra_breadcrumbs(array(array('Tài khoản'))));

function utra_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTRA_SPORTS[$sport]) ? $sport : 'football');
}

function utra_controller_account(): array
{
    return array(
        'data' => utrac_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => utrac_account_url(),
        'noindex' => true,
    );
}
