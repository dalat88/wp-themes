<?php
defined('ABSPATH') || exit;

add_filter('bzvi_member_look', fn ($look) => array_merge($look, array_intersect_key(bzvi_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bzvi_logo())));

add_filter('bzvic_chat_rooms', function () {
    $rooms = array();
    foreach (BZVI_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bzvic_chat_page', fn () => bzvi_url('stream'));
add_filter('bzvi_member_page', fn ($on) => $on || in_array(bzvi_view(), array('stream', 'account'), true));
add_filter('bzvic_avatar_team_url', fn ($url, $id) => BZVI_Media::url('teams', (int) $id), 10, 2);
add_filter('bzvic_account_crumbs', fn () => bzvi_breadcrumbs(array(array('Tài khoản'))));

function bzvi_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZVI_SPORTS[$sport]) ? $sport : 'football');
}

function bzvi_controller_account(): array
{
    return array(
        'data' => bzvic_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bzvic_account_url(),
        'noindex' => true,
    );
}
