<?php
defined('ABSPATH') || exit;

add_filter('lde_member_look', fn ($look) => array_merge($look, array_intersect_key(lde_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => lde_logo())));

add_filter('ldec_chat_rooms', function () {
    $rooms = array();
    foreach (LDE_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('ldec_chat_page', fn () => lde_url('stream'));
add_filter('lde_member_page', fn ($on) => $on || in_array(lde_view(), array('stream', 'account'), true));
add_filter('ldec_avatar_team_url', fn ($url, $id) => LDE_Media::url('teams', (int) $id), 10, 2);
add_filter('ldec_account_crumbs', fn () => lde_breadcrumbs(array(array('Tài khoản'))));

function lde_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(LDE_SPORTS[$sport]) ? $sport : 'football');
}

function lde_controller_account(): array
{
    return array(
        'data' => ldec_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => ldec_account_url(),
        'noindex' => true,
    );
}
