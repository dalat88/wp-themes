<?php
defined('ABSPATH') || exit;

add_filter('skn_member_look', fn ($look) => array_merge($look, array_intersect_key(skn_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skn_logo())));

add_filter('sknc_chat_rooms', function () {
    $rooms = array();
    foreach (SKN_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('sknc_chat_page', fn () => skn_url('stream'));
add_filter('skn_member_page', fn ($on) => $on || in_array(skn_view(), array('stream', 'account'), true));
add_filter('sknc_avatar_team_url', fn ($url, $id) => SKN_Media::url('teams', (int) $id), 10, 2);
add_filter('sknc_account_crumbs', fn () => skn_breadcrumbs(array(array('Tài khoản'))));

function skn_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKN_SPORTS[$sport]) ? $sport : 'football');
}

function skn_controller_account(): array
{
    return array(
        'data' => sknc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => sknc_account_url(),
        'noindex' => true,
    );
}
