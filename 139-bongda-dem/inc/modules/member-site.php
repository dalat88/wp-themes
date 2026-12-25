<?php
defined('ABSPATH') || exit;

add_filter('bzde_member_look', fn ($look) => array_merge($look, array_intersect_key(bzde_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bzde_logo())));

add_filter('bzdec_chat_rooms', function () {
    $rooms = array();
    foreach (BZDE_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bzdec_chat_page', fn () => bzde_url('stream'));
add_filter('bzde_member_page', fn ($on) => $on || in_array(bzde_view(), array('stream', 'account'), true));
add_filter('bzdec_avatar_team_url', fn ($url, $id) => BZDE_Media::url('teams', (int) $id), 10, 2);
add_filter('bzdec_account_crumbs', fn () => bzde_breadcrumbs(array(array('Tài khoản'))));

function bzde_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZDE_SPORTS[$sport]) ? $sport : 'football');
}

function bzde_controller_account(): array
{
    return array(
        'data' => bzdec_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bzdec_account_url(),
        'noindex' => true,
    );
}
