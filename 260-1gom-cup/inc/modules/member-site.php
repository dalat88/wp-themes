<?php
defined('ABSPATH') || exit;

add_filter('gocu_member_look', fn ($look) => array_merge($look, array_intersect_key(gocu_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gocu_logo())));

add_filter('gocuc_chat_rooms', function () {
    $rooms = array();
    foreach (GOCU_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('gocuc_chat_page', fn () => gocu_url('stream'));
add_filter('gocu_member_page', fn ($on) => $on || in_array(gocu_view(), array('stream', 'account'), true));
add_filter('gocuc_avatar_team_url', fn ($url, $id) => GOCU_Media::url('teams', (int) $id), 10, 2);
add_filter('gocuc_account_crumbs', fn () => gocu_breadcrumbs(array(array('Tài khoản'))));

function gocu_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOCU_SPORTS[$sport]) ? $sport : 'football');
}

function gocu_controller_account(): array
{
    return array(
        'data' => gocuc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => gocuc_account_url(),
        'noindex' => true,
    );
}
