<?php
defined('ABSPATH') || exit;

add_filter('bzqg_member_look', fn ($look) => array_merge($look, array_intersect_key(bzqg_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bzqg_logo())));

add_filter('bzqgc_chat_rooms', function () {
    $rooms = array();
    foreach (BZQG_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bzqgc_chat_page', fn () => bzqg_url('stream'));
add_filter('bzqg_member_page', fn ($on) => $on || in_array(bzqg_view(), array('stream', 'account'), true));
add_filter('bzqgc_avatar_team_url', fn ($url, $id) => BZQG_Media::url('teams', (int) $id), 10, 2);
add_filter('bzqgc_account_crumbs', fn () => bzqg_breadcrumbs(array(array('Tài khoản'))));

function bzqg_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZQG_SPORTS[$sport]) ? $sport : 'football');
}

function bzqg_controller_account(): array
{
    return array(
        'data' => bzqgc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bzqgc_account_url(),
        'noindex' => true,
    );
}
