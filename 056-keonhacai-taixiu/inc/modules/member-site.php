<?php
defined('ABSPATH') || exit;

add_filter('knou_member_look', fn ($look) => array_merge($look, array_intersect_key(knou_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knou_logo())));

add_filter('knouc_chat_rooms', function () {
    $rooms = array();
    foreach (KNOU_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knouc_chat_page', fn () => knou_url('stream'));
add_filter('knou_member_page', fn ($on) => $on || in_array(knou_view(), array('stream', 'account'), true));
add_filter('knouc_avatar_team_url', fn ($url, $id) => KNOU_Media::url('teams', (int) $id), 10, 2);
add_filter('knouc_account_crumbs', fn () => knou_breadcrumbs(array(array('Tài khoản'))));

function knou_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNOU_SPORTS[$sport]) ? $sport : 'football');
}

function knou_controller_account(): array
{
    return array(
        'data' => knouc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knouc_account_url(),
        'noindex' => true,
    );
}
